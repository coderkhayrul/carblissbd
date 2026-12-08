<?php
namespace App\Services;

use App\Models\SMSApiSetting;
use App\Support\BangladeshPhone;
use Illuminate\Support\Facades\Http;

class SmsGatewayService
{
    public const BULKSMSBD_ENDPOINT = 'https://bulksmsbd.net/api/smsapi';

    public function usesBulkSmsBd(SMSApiSetting $settings): bool
    {
        return in_array(strtolower((string) parse_url($settings->base_url ?? '', PHP_URL_HOST)), ['bulksmsbd.net', 'www.bulksmsbd.net'], true);
    }

    public function balance(SMSApiSetting $settings): array
    {
        $response = Http::asForm()->acceptJson()->connectTimeout(5)->timeout(15)->withoutRedirecting()
            ->post('https://bulksmsbd.net/api/getBalanceApi', ['api_key' => $settings->api_key]);
        $balance = $response->json('balance') ?? $response->json('data.balance');
        $error = $this->bulkError($response);
        $valid = $response->successful() && !$error && is_numeric($balance);
        return [
            'balance' => $valid ? (string) $balance : null,
            'error' => $valid ? null : ($error ?? 'BulkSMSBD did not return a valid balance.'),
        ];
    }

    private function bulkError(\Illuminate\Http\Client\Response $response): ?string
    {
        $rawCode = $response->json('response_code') ?? $response->json('code');
        $code = is_numeric($rawCode) ? (int) $rawCode : null;
        $reason = match ($code) {
            1001 => 'Invalid recipient number.',
            1002, 1013, 1014, 1015 => 'Check that the Sender ID is approved and assigned to this API key.',
            1003 => 'Required SMS fields are missing or invalid.',
            1006 => 'SMS balance validity has expired or is unavailable.',
            1007 => 'Insufficient SMS balance.',
            1011 => 'API key or account was not recognized.',
            1012 => 'This masking Sender ID requires a Bangla message.',
            1031 => 'BulkSMSBD account is not verified.',
            1032 => 'The server IP is not whitelisted in BulkSMSBD.',
            default => null,
        };
        if ($reason) return "BulkSMSBD code {$code}. {$reason}";
        if (!$response->successful()) {
            return $response->status() === 403
                ? 'BulkSMSBD returned HTTP 403. Check the API key, account permissions and the server IP whitelist.'
                : 'BulkSMSBD returned HTTP ' . $response->status() . '.';
        }
        return $code !== null && !in_array($code, [200, 202], true) ? "BulkSMSBD rejected the request (code {$code})." : null;
    }

    public function send(SMSApiSetting $settings, string $phone, string $message): array
    {
        if (!$settings->enabled || !$settings->base_url || !$settings->api_key || !$settings->sender_id) {
            throw new \RuntimeException('SMS provider configuration is incomplete or disabled.');
        }
        $phone = BangladeshPhone::normalize($phone);
        if (!BangladeshPhone::valid($phone)) throw new \RuntimeException('Invalid customer mobile number.');
        if ($this->usesBulkSmsBd($settings)) {
            $response = Http::asForm()->acceptJson()->connectTimeout(5)->timeout(15)->withoutRedirecting()
                ->post(self::BULKSMSBD_ENDPOINT, [
                    'api_key' => $settings->api_key,
                    'senderid' => $settings->sender_id,
                    'number' => ltrim($phone, '+'),
                    'message' => $message,
                    'type' => preg_match('/[^\x00-\x7F]/', $message) ? 'unicode' : 'text',
                ]);
            $code = $response->json('response_code') ?? $response->json('code');
            $error = $this->bulkError($response);
            return [
                'accepted' => $response->successful() && !$error && (string) $code === '202',
                'http_status' => $response->status(),
                'error' => $error ?? ((string) $code !== '202' ? 'BulkSMSBD did not confirm SMS submission.' : null),
            ];
        }
        $phone = match ($settings->phone_format) {
            'local' => substr($phone, 3), 'digits' => ltrim($phone, '+'), default => $phone,
        };
        $values = ['{phone}' => $phone, '{message}' => $message, '{api_key}' => $settings->api_key, '{api_secret}' => $settings->api_secret ?? '', '{sender_id}' => $settings->sender_id];
        $parameters = $settings->request_parameters ? json_decode($settings->request_parameters, true, 512, JSON_THROW_ON_ERROR) : config('sms.parameters');
        $headers = $settings->request_headers ? json_decode($settings->request_headers, true, 512, JSON_THROW_ON_ERROR) : [];
        array_walk_recursive($parameters, function (&$value) use ($values) { if (is_string($value)) $value = strtr($value, $values); });
        array_walk_recursive($headers, function (&$value) use ($values) { if (is_string($value)) $value = strtr($value, $values); });
        $client = Http::connectTimeout(5)->timeout(15)->withoutRedirecting()->withHeaders($headers);
        if ($settings->request_format === 'form') $client = $client->asForm();
        $response = $settings->request_method === 'GET' ? $client->get($settings->base_url, $parameters) : $client->post($settings->base_url, $parameters);
        $accepted = $response->successful();
        if ($settings->success_path) {
            $actual = data_get($response->json(), $settings->success_path);
            $actual = is_bool($actual) ? ($actual ? 'true' : 'false') : $actual;
            $accepted = $accepted && is_scalar($actual) && (string) $actual === (string) $settings->success_value;
        }
        return ['accepted' => $accepted, 'http_status' => $response->status()];
    }
}
