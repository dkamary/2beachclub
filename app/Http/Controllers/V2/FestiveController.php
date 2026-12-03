<?php

namespace App\Http\Controllers\V2;

use App\Http\Controllers\Controller;
use App\Managers\TrackingManager;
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
            'other' => config('festive.' . $page['other']['page']),
        ]);
    }
}
