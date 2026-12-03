<?php

namespace Tests\Feature;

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

    /** In-app browsers (Facebook, Instagram) must not exceed the tracking columns. */
    public function testLongUserAgentAndReferrerDoNotBreakThePage()
    {
        $this->get('/christmas-dinner-brunch', [
            'User-Agent' => str_repeat('a', 600),
            'Referer' => 'https://l.facebook.com/?' . str_repeat('b', 900),
        ])->assertStatus(200);
    }
}
