{{-- v2/festive : shared template of the festive landing pages (config/festive.php) --}}

@extends('_layouts.base')

@section('main')
    <x-layout.v2 :hero-header="true" :title="e($page['h1'])" :bg-image="asset($page['hero'])" :icon="false" :body-classes="['festive-page']">

        <div class="container">

            <p class="festive-intro">{{ $page['intro'] }}</p>

            {{-- Reservations --}}
            <section class="row g-3 g-md-4" aria-label="Reservations">
                @foreach ($page['events'] as $event)
                    @php($date = \Carbon\Carbon::parse($event['date']))
                    <div class="col-12 col-md-6">
                        <div class="festive-card" style="--festive-color: {{ $event['color'] }};">
                            <div class="festive-date"><b>{{ $date->format('d') }}</b><span>{{ $date->format('M') }}</span></div>
                            <p>
                                <strong>{{ $event['time'] }}</strong>
                                {{ implode(' · ', $event['prices']) }}
                            </p>
                            <a href="{{ $event['url'] }}" target="_blank" rel="noopener" class="festive-btn js-reserve"
                                data-event-key="{{ $event['key'] }}" data-event-date="{{ $event['date'] }}">
                                {{ $date->format('d M') }} · {{ $event['name'] }}
                            </a>
                        </div>
                    </div>
                @endforeach
            </section>

            {{-- Details: one block split by day when the page groups its events --}}
            @isset($page['details'])
                @php($details = $page['details'])
                <section class="festive-event">
                    <picture>
                        <source media="(min-width: 768px)" srcset="{{ asset($details['image_wide']) }}">
                        <img src="{{ asset($details['image']) }}" alt="{{ $details['alt'] }}" loading="lazy">
                    </picture>
                    <div class="festive-event__text">
                        <h2 class="special-heading">{{ $details['name'] }}</h2>
                        <p>{{ $details['text'] }}</p>
                        <div class="festive-days">
                            @foreach ($page['events'] as $event)
                                <div id="{{ $event['key'] }}">
                                    <h3>{{ $event['day'] }} · {{ \Carbon\Carbon::parse($event['date'])->format('j F') }}</h3>
                                    <ul>
                                        @foreach ($event['highlights'] as $highlight)
                                            <li>{{ $highlight }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                        <a href="{{ route($details['menu']) }}" target="_blank" rel="noopener" class="festive-link"
                            aria-label="View the full menu: {{ $details['name'] }}">View the full menu</a>
                    </div>
                </section>
            @else
                @foreach ($page['events'] as $event)
                    <section class="festive-event" id="{{ $event['key'] }}">
                        <picture>
                            <source media="(min-width: 768px)" srcset="{{ asset($event['image_wide']) }}">
                            <img src="{{ asset($event['image']) }}" alt="{{ $event['alt'] }}" loading="lazy">
                        </picture>
                        <div class="festive-event__text">
                            <h2 class="special-heading">{{ $event['name'] }}</h2>
                            <p>{{ $event['text'] }}</p>
                            <ul>
                                @foreach ($event['highlights'] as $highlight)
                                    <li>{{ $highlight }}</li>
                                @endforeach
                            </ul>
                            <a href="{{ route($event['menu']) }}" target="_blank" rel="noopener" class="festive-link"
                                aria-label="View the full menu: {{ $event['name'] }}">View the full menu</a>
                        </div>
                    </section>
                @endforeach
            @endisset

            <p class="festive-note">Prices in Mauritian rupees, 15% VAT included. An optional 5% service charge is added to the bill.</p>

        </div>

        <aside class="festive-other">
            {{ $page['other']['question'] }}<br>
            @foreach ($page['other']['links'] as $route => $label)
                <a href="{{ route($route) }}" class="festive-link">{{ $label }}</a>
            @endforeach
        </aside>

    </x-layout.v2>
@endsection

@push('head')
    @foreach ($schema as $event)
        <script type="application/ld+json">{!! json_encode($event, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endforeach
    <link rel="preload" as="image" href="{{ asset($page['hero_mobile']) }}" media="(max-width: 767.98px)" fetchpriority="high">
    <link rel="preload" as="image" href="{{ asset($page['hero']) }}" media="(min-width: 768px)" fetchpriority="high">
    <style id="festive-styles">
        @media (max-width: 767.98px) {
            .festive-page .hero-section.hero-section-2 { background-image: url({{ asset($page['hero_mobile']) }}) !important; }
        }
        .festive-page .hero-section.hero-section-2 { height: 270px; background-position: center; }
        .festive-page .hero-section.hero-section-2::before { content: ""; position: absolute; inset: 0; background: linear-gradient(transparent 45%, rgba(0, 0, 0, .6)); }
        .festive-page .hero-section.hero-section-2 h1 { left: 0; right: 0; bottom: 18px; margin: 0; padding: 0 16px; transform: none; font-size: 32px; font-weight: 400; line-height: 1.1; text-wrap: balance; }
        .festive-page .header-nav.header-nav-2 { padding-bottom: 8px; }
        .festive-page .festive-intro { max-width: 56ch; margin: 16px auto; text-align: center; text-wrap: balance; line-height: 1.6; }
        .festive-card { height: 100%; padding: 14px; border: 1px solid #dfe7ea; display: grid; grid-template-columns: auto 1fr; gap: 10px 16px; align-items: center; }
        .festive-date { font-family: var(--font_header); color: var(--festive-color); text-align: center; line-height: 1; }
        .festive-date b { display: block; font-size: 44px; font-weight: 400; }
        .festive-date span { font-size: 20px; }
        .festive-page .festive-card p { margin: 0; line-height: 1.4; }
        .festive-card strong { display: block; }
        .festive-btn { grid-column: 1 / -1; display: flex; align-items: center; justify-content: center; min-height: 50px; padding: 8px 14px; border-radius: 30px; background: #3F9CAA; color: #fff; font-weight: 600; text-align: center; text-decoration: none; text-transform: uppercase; }
        .festive-btn:hover { background: #2f7f8a; color: #fff; }
        .festive-btn:focus-visible, .festive-link:focus-visible { outline: 3px solid #003F57; outline-offset: 3px; }
        .festive-event { margin: 48px 0; }
        .festive-event img { display: block; width: 100%; aspect-ratio: 4 / 3; object-fit: cover; }
        .festive-event__text { background: #fff; padding: 24px 8px 0; }
        .festive-page .festive-event h2 { margin-bottom: 1rem; font-size: 32px; font-weight: 400; line-height: 1.1; }
        .festive-event ul { margin: 12px 0; padding-left: 20px; line-height: 1.6; }
        .festive-link { display: inline-block; padding: 10px 0; color: #2f7f8a; font-weight: 600; }
        .festive-page .festive-note { margin-bottom: 32px; font-size: 14px; line-height: 1.6; color: #56646c; text-align: center; }
        .festive-other { padding: 28px 16px; background: #eef5f4; text-align: center; line-height: 1.6; }
        .festive-other .festive-link { margin: 0 14px; }
        .festive-days { display: grid; gap: 8px 32px; margin-top: 16px; }
        .festive-page .festive-days h3 { margin: 0; font-family: var(--font_header); font-size: 22px; font-weight: 400; line-height: 1.2; color: #2f6b52; }

        @media (min-width: 768px) {
            .festive-page .hero-section.hero-section-2 { height: 60vh; min-height: 380px; background-position: center {{ $page['hero_position'] }}; }
            .festive-page .hero-section.hero-section-2 h1 { bottom: 28px; font-size: 48px; }
            .festive-page .festive-intro { margin: 28px auto; font-size: 18px; }
            .festive-card { padding: 24px; }
            .festive-event { margin: 72px 0; }
            .festive-event img { aspect-ratio: 2 / 1; }
            .festive-event__text { position: relative; width: 66.67%; margin: -9% 12px 0 auto; padding: 24px; }
            .festive-days { grid-template-columns: 1fr 1fr; }
        }

    </style>
@endpush

@push('foot')
    <script id="festive-scripts">
        (function () {
            // Reservation clicks (GA4 + Meta Pixel), never blocks the link
            document.querySelectorAll('.js-reserve').forEach(function (link) {
                link.addEventListener('click', function () {
                    const params = { reservation: link.dataset.eventKey, reservation_date: link.dataset.eventDate };
                    try {
                        if (typeof gtag === 'function') gtag('event', 'reserve_click', Object.assign({ transport_type: 'beacon' }, params));
                        if (typeof fbq === 'function') fbq('trackCustom', 'ReserveClick', params);
                    } catch (e) {
                        console.warn(e);
                    }
                });
            });

            // The hero is shorter here: turn the burger blue as soon as it leaves the photo
            const hero = document.querySelector('.hero-section-2');
            const spy = window.menuScrollSpy;
            if (hero && typeof spy === 'function') {
                window.menuScrollSpy = function () {
                    spy({ breakpoint: Math.max(0, hero.offsetHeight - 70) / window.innerHeight });
                };
            }
        })();
    </script>
@endpush
