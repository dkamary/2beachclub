<?php

namespace Tests\Feature;

use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class FestivePagesTest extends TestCase
{
    use DatabaseTransactions;

    public function pages(): array
    {
        return [
            ['christmas', '/christmas-dinner-brunch'],
            ['new-year', '/new-year-dinner-brunch'],
            ['brunch', '/festivebrunch'],
        ];
    }

    /** @dataProvider pages */
    public function testPageHasSeoTagsAndReservationButtons(string $slug, string $path)
    {
        $canonical = 'https://2beachclub.mu' . $path;
        $response = $this->get($path . '?utm_source=meta&fbclid=abc');

        $response->assertStatus(200);
        $response->assertSee('<link rel="canonical" href="' . $canonical . '" />', false);
        $response->assertSee('<meta property="og:url" content="' . $canonical . '" />', false);
        $response->assertSee('<meta name="description"', false);

        $html = $response->getContent();
        $this->assertSame(1, substr_count($html, '<h1'));
        $this->assertSame(2, substr_count($html, 'class="festive-btn js-reserve"'));

        foreach (config("festive.$slug.events") as $event) {
            $response->assertSee('href="' . e($event['url']) . '" target="_blank" rel="noopener"', false);
        }
    }

    /** @dataProvider pages */
    public function testConfiguredDatesMatchEatAppUrls(string $slug)
    {
        foreach (config("festive.$slug.events") as $event) {
            parse_str(parse_url($event['url'], PHP_URL_QUERY), $query);
            $this->assertSame($event['date'], $query['date']);
            $this->assertNotEmpty($query['event_id']);
        }
    }

    /** @dataProvider pages */
    public function testJsonLdMatchesThePage(string $slug, string $path)
    {
        Carbon::setTestNow('2026-12-03 12:00:00');
        $schema = $this->jsonLd($this->get($path . '?utm_source=meta')->getContent());
        $events = config("festive.$slug.events");

        $this->assertCount(count($events), $schema);

        foreach ($events as $i => $event) {
            $this->assertSame('Event', $schema[$i]['@type']);
            $this->assertSame($event['name'], $schema[$i]['name']);
            $this->assertSame("{$event['date']}T{$event['start']}:00+04:00", $schema[$i]['startDate']);
            $this->assertSame("https://2beachclub.mu$path#{$event['key']}", $schema[$i]['url']);

            foreach ($schema[$i]['offers'] as $j => $offer) {
                $this->assertStringContainsString('Rs ' . number_format($offer['price']) . ' ', $event['prices'][$j]);
                $this->assertSame($event['url'], $offer['url']);
            }
        }
    }

    /** The brunch page groups the brunches of the Christmas and New Year pages. */
    public function testBrunchPageGroupsBothBrunches()
    {
        $this->assertSame(config('festive.christmas.events.1'), config('festive.brunch.events.0'));
        $this->assertSame(config('festive.new-year.events.1'), config('festive.brunch.events.1'));

        $response = $this->get('/festivebrunch');
        $html = $response->getContent();

        $this->assertSame(1, substr_count($html, 'class="festive-event"'));
        $response->assertSee('id="christmas_day_brunch"', false);
        $response->assertSee('id="new_years_day_brunch"', false);
        $response->assertSee('href="' . route('christmas_dinner_brunch') . '"', false);
        $response->assertSee('href="' . route('new_year_dinner_brunch') . '"', false);
        $response->assertSee('href="' . route('menu_festive_brunch') . '"', false);
    }

    public function testHomeLinksToTheThreeFestivePages()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('id="festive-season"', false);
        $this->assertSame(3, substr_count($response->getContent(), 'class="festive-card-link"'));

        foreach (['christmas_dinner_brunch', 'new_year_dinner_brunch', 'festive_brunch'] as $route) {
            $response->assertSee('href="' . route($route) . '" class="festive-card-link"', false);
        }
    }

    public function testPastEventsAreLeftOutOfJsonLd()
    {
        Carbon::setTestNow('2026-12-25 12:00:00');
        $schema = $this->jsonLd($this->get('/christmas-dinner-brunch')->getContent());

        $this->assertSame(['Christmas Day Brunch'], array_column($schema, 'name'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function jsonLd(string $html): array
    {
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $matches);

        return array_map(function ($json) {
            return json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        }, $matches[1]);
    }

    /** In-app browsers (Facebook, Instagram) must not exceed the tracking columns. */
    public function testLongUserAgentAndReferrerDoNotBreakThePage()
    {
        $this->get('/christmas-dinner-brunch', [
            'User-Agent' => str_repeat('a', 600),
            'Referer' => 'https://l.facebook.com/?' . str_repeat('b', 900),
        ])->assertStatus(200);
    }
}
