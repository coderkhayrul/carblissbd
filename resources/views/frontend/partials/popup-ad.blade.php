@if ($popupAd && ($popupAd->title || $popupAd->description || $popupAd->image || ($popupAd->is_video && $popupAd->url)))
    @php
        $adUrl = preg_match('~^https?://~i', $popupAd->url ?? '') ? $popupAd->url : null;
        $embedUrl = null;
        if ($popupAd->is_video && $adUrl) {
            $host = strtolower(parse_url($adUrl, PHP_URL_HOST) ?? '');
            $path = parse_url($adUrl, PHP_URL_PATH) ?? '';
            parse_str(parse_url($adUrl, PHP_URL_QUERY) ?? '', $query);
            $videoId = null;
            if (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com'], true)) {
                $videoId = $query['v'] ?? (preg_match('~^/(?:embed|shorts)/([A-Za-z0-9_-]{11})~', $path, $match) ? $match[1] : null);
            } elseif ($host === 'youtu.be') {
                $videoId = trim($path, '/');
            }
            if (is_string($videoId) && preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId)) {
                $embedUrl = 'https://www.youtube-nocookie.com/embed/' . $videoId;
            }
        }
    @endphp
    <style>
        #popup-ad-modal { z-index: 1080; }
        .popup-ad-backdrop { z-index: 1070; --bs-backdrop-opacity: .55; }
        #popup-ad-modal .modal-dialog { max-width: 560px; margin: 16px auto; height: calc(100% - 32px); min-height: 0; width: calc(100% - 32px); }
        #popup-ad-modal .modal-content { border: 0; border-radius: 16px; overflow: hidden; }
        #popup-ad-modal .modal-body { padding: 0; }
        #popup-ad-modal .popup-ad-image { display: block; width: 100%; height: auto; object-fit: contain; }
        #popup-ad-modal .popup-ad-close { width: 44px; height: 44px; flex-shrink: 0; padding: 0; border: 0; border-radius: 50%; background: #f3f4f6; color: #111; font: 26px/1 Arial, sans-serif; }
        #popup-ad-modal .popup-ad-close:focus-visible { outline: 3px solid #f15a29; outline-offset: 2px; }
        #popup-ad-modal .popup-ad-text { padding: 20px 24px 24px; }
        #popup-ad-modal video { display: block; max-height: 70dvh; background: #000; }
    </style>
    <div class="modal fade" id="popup-ad-modal" tabindex="-1" aria-labelledby="popup-ad-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header py-2 px-3 gap-3">
                    <h2 id="popup-ad-title" class="modal-title fs-6 fw-bold text-break">{{ $popupAd->title ?: 'Special Offer' }}</h2>
                    <button type="button" class="popup-ad-close ms-auto" data-bs-dismiss="modal" aria-label="Close advertisement"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    @if ($popupAd->is_video && $adUrl)
                        @if ($embedUrl)
                            <div class="ratio ratio-16x9">
                                <iframe data-video-src="{{ $embedUrl }}" title="{{ $popupAd->title ?: 'Advertisement video' }}" allow="fullscreen; picture-in-picture" allowfullscreen></iframe>
                            </div>
                        @else
                            <video controls playsinline preload="none" class="w-100 rounded" @if ($popupAd->image) poster="{{ asset($popupAd->image) }}" @endif>
                                <source src="{{ $adUrl }}">
                                Your browser does not support this video.
                            </video>
                            <a href="{{ $adUrl }}" target="_blank" rel="noopener noreferrer" class="d-inline-block m-3">Open video</a>
                        @endif
                    @elseif ($popupAd->image)
                        @if ($adUrl)<a href="{{ $adUrl }}" target="_blank" rel="noopener noreferrer">@endif
                        <img src="{{ asset($popupAd->image) }}" alt="{{ $popupAd->title ?: 'Special offer' }}" class="popup-ad-image">
                        @if ($adUrl)</a>@endif
                    @endif
                    @if (!$popupAd->image && !$popupAd->is_video)
                        <div class="popup-ad-text">
                            @if ($popupAd->description)
                                <p class="mb-0" style="white-space: pre-line; overflow-wrap: anywhere;">{{ $popupAd->description }}</p>
                            @endif
                            @if ($adUrl)
                                <a href="{{ $adUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary w-100 mt-3">View Offer</a>
                            @endif
                        </div>
                    @endif
                </div>
                <div class="modal-footer justify-content-center p-2">
                    <button type="button" class="btn btn-outline-secondary" data-popup-dismiss-today>Don't show again today</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        window.addEventListener('load', function () {
            const element = document.getElementById('popup-ad-modal');
            if (!window.bootstrap?.Modal || !element) return;

            const preferenceKey = 'store-popup-ad-hidden-date';
            const dateFormatter = new Intl.DateTimeFormat('en-CA', {
                timeZone: 'Asia/Dhaka', year: 'numeric', month: '2-digit', day: '2-digit',
            });
            const today = () => encodeURIComponent(dateFormatter.format(new Date()));
            function hiddenToday() {
                try {
                    if (localStorage.getItem(preferenceKey) === today()) return true;
                } catch {
                    // Use the cookie when browser storage is unavailable.
                }
                return document.cookie.split(';').some(cookie => cookie.trim() === preferenceKey + '=' + today());
            }

            const modal = bootstrap.Modal.getOrCreateInstance(element);
            const frame = element.querySelector('iframe');
            let previousFocus;

            element.querySelector('[data-popup-dismiss-today]').addEventListener('click', function () {
                const date = today();
                try {
                    localStorage.setItem(preferenceKey, date);
                } catch {
                    document.cookie = preferenceKey + '=' + date + '; Max-Age=86400; Path=/; SameSite=Lax';
                }
                modal.hide();
            });

            element.addEventListener('shown.bs.modal', function () {
                if (frame) frame.src = frame.dataset.videoSrc;
                element.querySelector('.popup-ad-close').focus();
            });
            element.addEventListener('hidden.bs.modal', function () {
                if (frame) frame.removeAttribute('src');
                element.querySelectorAll('video').forEach(video => video.pause());
                previousFocus?.focus({ preventScroll: true });
            });

            window.setTimeout(function () {
                if (document.hidden || hiddenToday()) return;
                if (document.documentElement.classList.contains('store-page-loading')) return;
                if (document.querySelector('.modal.show, #drawer-overlay:not(.d-none), #user-modal:not(.d-none)')) return;
                if (document.activeElement?.matches('input, textarea, select, [contenteditable="true"]')) return;

                previousFocus = document.activeElement;
                modal.show();
                document.querySelector('.modal-backdrop:last-of-type')?.classList.add('popup-ad-backdrop');
            }, 1200);
        }, { once: true });
    </script>
@endif
