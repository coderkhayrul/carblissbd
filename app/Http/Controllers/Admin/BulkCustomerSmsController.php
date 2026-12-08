<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendBulkCustomerSms;
use App\Models\Customer;
use App\Models\SMSApiSetting;
use App\Support\BangladeshPhone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BulkCustomerSmsController extends Controller
{
    public function index()
    {
        $recipients = Customer::query()->orderBy('name')->orderBy('id')->get(['id', 'name', 'mobile'])
            ->map(function (Customer $customer) {
                $customer->mobile = BangladeshPhone::normalize($customer->mobile ?? '');
                return $customer;
            })->filter(fn(Customer $customer) => BangladeshPhone::valid($customer->mobile))
            ->unique('mobile');

        return view('admin.customers.bulk-sms', [
            'recipients' => $recipients,
            'token' => (string) Str::uuid(),
            'recentSms' => DB::table('customer_sms_messages')->where('sent_by', request()->user()->id)
                ->latest('id')->limit(20)->get(['phone', 'status', 'http_status', 'error', 'created_at']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'recipients' => ['required', 'json'],
            'message' => ['required', 'string', 'max:1000'],
            'token' => ['required', 'uuid'],
            'confirmed' => ['accepted'],
        ]);
        $ids = json_decode($data['recipients'], true);
        if (
            !is_array($ids) || !array_is_list($ids) || !$ids ||
            array_filter($ids, fn($id) => !is_int($id) || $id < 1)
        ) {
            throw ValidationException::withMessages(['recipients' => 'Select at least one valid recipient.']);
        }

        $settings = SMSApiSetting::orderBy('id')->first();
        if (!$settings?->enabled || !$settings->base_url || !$settings->api_key || !$settings->sender_id) {
            throw ValidationException::withMessages(['gateway' => 'Enable and configure SMS Gateway in SMS API Setting.']);
        }

        $userId = $request->user()->id;
        $count = 0;
        $seen = [];
        DB::transaction(function () use ($ids, $data, $userId, &$count, &$seen) {
            foreach (array_chunk(array_unique($ids), 500) as $chunk) {
                foreach (Customer::whereKey($chunk)->get(['id', 'mobile']) as $customer) {
                    $phone = BangladeshPhone::normalize($customer->mobile ?? '');
                    if (!BangladeshPhone::valid($phone) || isset($seen[$phone])) {
                        continue;
                    }
                    $seen[$phone] = true;
                    $token = (string) \Ramsey\Uuid\Uuid::uuid5($data['token'], $userId . ':' . $phone);
                    SendBulkCustomerSms::dispatch($customer->id, $userId, $phone, $data['message'], $token)
                        ->onConnection('database')->beforeCommit();
                    $count++;
                }
            }
        });
        if (!$count) {
            throw ValidationException::withMessages(['recipients' => 'No selected customers have a valid mobile number.']);
        }

        return redirect()->route('admin.customers.bulk-sms')->with('bulk_sms_status', "{$count} recipient(s) queued. A running database queue worker submits the messages to the SMS gateway.");
    }
}
