<?php

namespace App\Http\Controllers\V2;

use App\Http\Controllers\Controller;
use App\Managers\TrackingManager;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FestiveController extends Controller
{
    public function christmas(Request $request): View
    {
        return $this->page($request, 'christmas');
    }

    public function new_year(Request $request): View
    {
        return $this->page($request, 'new-year');
    }

    public function brunch(Request $request): View
    {
        return $this->page($request, 'brunch');
    }

    private function page(Request $request, string $slug): View
    {
        $page = config('festive.' . $slug);

        // Ad traffic: in-app browsers (Facebook, Instagram) send long user agents
        // and referrers, cut to the size of the tracking columns.
        TrackingManager::pageView(
            route($page['route']),
            mb_substr((string) $request->headers->get('referer'), 0, 512) ?: null,
            null,
            mb_substr((string) $request->userAgent(), 0, 255) ?: null
        );

        return view('v2/festive', [
            'page' => $page,
            'schema' => $this->schema($page),
        ]);
    }

    /** schema.org Event data. Events whose date has passed are left out. */
    private function schema(array $page): array
    {
        $canonical = config('meta.page.' . $page['route'] . '.canonical');
        $today = Carbon::now('Indian/Mauritius')->toDateString();
        $schema = [];

        foreach ($page['events'] as $event) {
            if ($event['date'] < $today) {
                continue;
            }

            $offers = [];
            foreach ($event['offers'] as $name => $price) {
                $offers[] = [
                    '@type' => 'Offer',
                    'name' => $name,
                    'price' => $price,
                    'priceCurrency' => 'MUR',
                    'url' => $event['url'],
                ];
            }

            $schema[] = array_filter([
                '@context' => 'https://schema.org',
                '@type' => 'Event',
                'name' => $event['name'],
                'description' => $event['text'],
                'startDate' => $event['date'] . 'T' . $event['start'] . ':00+04:00',
                'endDate' => isset($event['end']) ? $event['date'] . 'T' . $event['end'] . ':00+04:00' : null,
                'eventStatus' => 'https://schema.org/EventScheduled',
                'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
                'url' => $canonical . '#' . $event['key'],
                'image' => [asset($event['image']), asset($event['image_wide'])],
                'location' => [
                    '@type' => 'Place',
                    'name' => '2Beach Club',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => "Impasse, Pointe D'azur",
                        'addressLocality' => 'Pereybere',
                        'addressCountry' => 'MU',
                    ],
                ],
                'organizer' => [
                    '@type' => 'Organization',
                    'name' => '2Beach Club',
                    'url' => 'https://2beachclub.mu',
                ],
                'offers' => $offers,
            ]);
        }

        return $schema;
    }
}
