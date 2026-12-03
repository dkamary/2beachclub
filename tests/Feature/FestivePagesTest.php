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
    public function testJsonLdMatchesThePage(string $slug)
    {
        Carbon::setTestNow('2026-12-03 12:00:00');
        $path = '/' . $slug . '-dinner-brunch';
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
