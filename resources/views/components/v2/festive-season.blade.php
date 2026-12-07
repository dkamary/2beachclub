{{-- Festive season: links to the festive landing pages (config/festive.php, key `home`) --}}

@php
    $class = array_merge(['container'], $class ?? []);
    $festive = config('festive.home');
@endphp

<div @class($class)>

    <x-widget.section
        :id="$id ?? null"
        :lazyload="true"
        :bg-image="asset($festive['image'])"
        :bg-image-mini="asset($festive['image_mini'])"
        :bg-image-alt="$festive['alt']"
        :bg-class="['w-100']"

        :text-class="['bg-white']"
        text-placement="right"
        text-size="2/3"
    >

        <div class="row">
            <div class="col-12">
                <h2 class="special-heading fw-bold text-left mb-4">Christmas & New Year at 2Beach Club</h2>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <p>
                    This festive season, celebrate by the sea at 2Beach Club, Pereybere.
                    On 24 December, Christmas Eve dinner opens with a cocktail at 6 pm, followed by a buffet of festive flavours and seafood.
                    On 25 December, Christmas Day brunch is served from 11 am to 4 pm.
                </p>
                <p>
                    On 31 December, see the year out with a cocktail at 6.30 pm, a buffet and a DJ from 10 pm.
                    Then start the new year with brunch on 1 January, from 11 am to 4 pm, with pool and beach access.
                </p>
            </div>
        </div>

    </x-widget.section>

    <div class="festive-cards">
        @foreach ($festive['cards'] as $card)
            <a href="{{ route($card['route']) }}" class="festive-card-link">
                <img src="{{ asset($card['image']) }}" alt="" loading="lazy" style="object-position: {{ $card['position'] }};">
                <div>
                    <h3>{{ $card['title'] }}</h3>
                    <p>{{ $card['line'] }}</p>
                    <span>Discover</span>
                </div>
            </a>
        @endforeach
    </div>

</div>

@once

    @push('head')
        <style id="festive-season--styles">
            #{{ $id }} {
                margin-bottom: unset;
                margin-top: 30% !important;
            }

            .festive-cards { display: flex; gap: 12px; margin-top: 24px; overflow-x: auto; scroll-snap-type: x mandatory; padding-bottom: 6px; }
            .festive-card-link { position: relative; flex: 0 0 78%; aspect-ratio: 5 / 7; overflow: hidden; scroll-snap-align: start; color: #fff; text-decoration: none; background: #123; }
            .festive-card-link img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform .6s ease; }
            .festive-card-link::after { content: ""; position: absolute; inset: 0; background: linear-gradient(transparent 50%, rgba(0, 0, 0, .7)); }
            .festive-card-link div { position: absolute; left: 0; right: 0; bottom: 0; z-index: 1; padding: 20px; }
            .festive-card-link h3 { margin: 0 0 4px; font-family: var(--font_header); font-size: 30px; font-weight: 400; line-height: 1.1; color: #fff; }
            .festive-card-link p { margin: 0 0 14px; font-size: 15px; line-height: 1.4; }
            .festive-card-link span { display: inline-flex; align-items: center; min-height: 44px; padding: 8px 20px; border-radius: 30px; background: #3F9CAA; font-size: 14px; font-weight: 600; text-transform: uppercase; }
            .festive-card-link:hover { color: #fff; }
            .festive-card-link:hover img { transform: scale(1.04); }
            .festive-card-link:hover span { background: #2f7f8a; }
            .festive-card-link:focus-visible { outline: 3px solid #003F57; outline-offset: 3px; }

            @media screen and (min-width: 576px) {
                #{{ $id }} {
                    margin-top: 8% !important;
                }
            }

            @media screen and (min-width: 768px) {
                .festive-cards { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; overflow: visible; padding-bottom: 0; }
            }

            @media (prefers-reduced-motion: reduce) {
                .festive-card-link img { transition: none; }
            }
        </style>
    @endpush

@endonce
