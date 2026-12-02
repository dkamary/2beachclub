<?php

namespace App\Http\Controllers\V2;

use App\Http\Controllers\Controller;
use App\Managers\TrackingManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        TrackingManager::pageView(route('menu_index'));

        return view('menu');
    }

    public function menu_download(): View
    {
        TrackingManager::pageView(route('menu_download'));

        return view('menu-download');
    }

    public function menu(){
        $filePath = public_path('downloads/2024-03-18-2BC-menus_Marideal.pdf');

        if (file_exists($filePath)) {
            TrackingManager::download(route('download_menu'));

            // return response()->download($filePath);
            return Response::file($filePath, [
                'Content-Type' => mime_content_type($filePath),
                'Content-Disposition' => 'inline; filename="' . basename($filePath) . '"',
            ]);
        } else {

            return response(sprintf('File `%s` not found', $filePath), 404);
        }
    }

    public function mari_deal(){
        $filepath = public_path('downloads/2024-03-18-2BC-menus-Mari-deal-Web.pdf');

        if (file_exists($filepath)) {
            TrackingManager::download(route('menu_marideal'));

            // return response()->download($filepath);
            return Response::file($filepath, [
                'Content-Type' => mime_content_type($filepath),
                'Content-Disposition' => 'inline; filename="' . basename($filepath) . '"',
            ]);
        } else {

            return response(sprintf('File `%s` not found', $filepath), 404);
        }
    }

    public function easter_brunch(){
        $filepath = public_path('downloads/2024-03-19-Easter-Menu-2BC.pdf');

        if (file_exists($filepath)) {
            TrackingManager::download(route('menu_easter'));

            // return response()->download($filepath);
            return Response::file($filepath, [
                'Content-Type' => mime_content_type($filepath),
                'Content-Disposition' => 'inline; filename="' . basename($filepath) . '"',
            ]);
        } else {

            return response(sprintf('File `%s` not found', $filepath), 404);
        }
    }

    public function sunday_brunch(){
        $filepath = public_path(config('2beachclub.menu.sunday'));

        if (file_exists($filepath)) {
            TrackingManager::download(route('menu_sunday'));

            // return response()->download($filepath);
            return Response::file($filepath, [
                'Content-Type' => mime_content_type($filepath),
                'Content-Disposition' => 'inline; filename="' . basename($filepath) . '"',
            ]);
        } else {

            return response(sprintf('File `%s` not found', $filepath), 404);
        }
    }

    public function sundowner(){
        $filepath = public_path(config('2beachclub.menu.sundowner'));

        if (file_exists($filepath)) {
            TrackingManager::download(route('menu_sunset'));

            // return response()->download($filepath);
            return Response::file($filepath, [
                'Content-Type' => mime_content_type($filepath),
                'Content-Disposition' => 'inline; filename="' . basename($filepath) . '"',
            ]);
        } else {

            return response(sprintf('File `%s` not found', $filepath), 404);
        }
    }

    public function kids(){
        $filepath = public_path(config('2beachclub.menu.kids-menu'));

        if (file_exists($filepath)) {
            TrackingManager::download(route('menu_kids'));

            // return response()->download($filepath);
            return Response::file($filepath, [
                'Content-Type' => mime_content_type($filepath),
                'Content-Disposition' => 'inline; filename="' . basename($filepath) . '"',
            ]);
        } else {

            return response(sprintf('File `%s` not found', $filepath), 404);
        }
    }

    public function all_day_en(){
        $filepath = public_path(config('2beachclub.menu.all-day-en'));

        if (file_exists($filepath)) {
            TrackingManager::download(route('menu_all_day_en'));

            // return response()->download($filepath);
            return Response::file($filepath, [
                'Content-Type' => mime_content_type($filepath),
                'Content-Disposition' => 'inline; filename="' . basename($filepath) . '"',
            ]);
        } else {

            return response(sprintf('File `%s` not found', $filepath), 404);
        }
    }

    public function all_day_fr(){
        $filepath = public_path(config('2beachclub.menu.all-day-fr'));

        if (file_exists($filepath)) {
            TrackingManager::download(route('menu_all_day_fr'));

            // return response()->download($filepath);
            return Response::file($filepath, [
                'Content-Type' => mime_content_type($filepath),
                'Content-Disposition' => 'inline; filename="' . basename($filepath) . '"',
            ]);
        } else {

            return response(sprintf('File `%s` not found', $filepath), 404);
        }
    }

    public function sushi(){
        $filepath = public_path(config('2beachclub.menu.sushi'));

        if (file_exists($filepath)) {
            TrackingManager::download(route('menu_sushi'));

            // return response()->download($filepath);
            return Response::file($filepath, [
                'Content-Type' => mime_content_type($filepath),
                'Content-Disposition' => 'inline; filename="' . basename($filepath) . '"',
            ]);
        } else {

            return response(sprintf('File `%s` not found', $filepath), 404);
        }
    }

    public function cocktails(){
        $filepath = public_path(config('2beachclub.menu.cocktail'));

        if (file_exists($filepath)) {
            TrackingManager::download(route('menu_cocktails'));

            // return response()->download($filepath);
            return Response::file($filepath, [
                'Content-Type' => mime_content_type($filepath),
                'Content-Disposition' => 'inline; filename="' . basename($filepath) . '"',
            ]);
        } else {

            return response(sprintf('File `%s` not found', $filepath), 404);
        }
    }

    public function drinks(){
        $filepath = public_path(config('2beachclub.menu.drink'));

        if (file_exists($filepath)) {
            TrackingManager::download(route('menu_drinks'));

            // return response()->download($filepath);
            return Response::file($filepath, [
                'Content-Type' => mime_content_type($filepath),
                'Content-Disposition' => 'inline; filename="' . basename($filepath) . '"',
            ]);
        } else {

            return response(sprintf('File `%s` not found', $filepath), 404);
        }
    }

    public function brunch_for_cause(){
        $filepath = public_path('downloads/Brunch-For-A-Cause-Exclusive-Invite.pdf');

        if (file_exists($filepath)) {
            TrackingManager::download(route('menu_brunch_for_a_cause'));

            // return response()->download($filepath);
            return Response::file($filepath, [
                'Content-Type' => mime_content_type($filepath),
                'Content-Disposition' => 'inline; filename="' . basename($filepath) . '"',
            ]);
        } else {

            return response(sprintf('File `%s` not found', $filepath), 404);
        }
    }

    public function aurora(){
        $filepath = public_path(config('2beachclub.menu.aurora'));

        if (file_exists($filepath)) {
            TrackingManager::download(route('menu_aurora'));

            // return response()->download($filepath);
            return Response::file($filepath, [
                'Content-Type' => mime_content_type($filepath),
                'Content-Disposition' => 'inline; filename="' . basename($filepath) . '"',
            ]);
        } else {

            return response(sprintf('File `%s` not found', $filepath), 404);
        }
    }

    public function saturday(){
        $filepath = public_path(config('2beachclub.menu.saturday'));

        if (file_exists($filepath)) {
            TrackingManager::download(route('menu_saturday'));

            // return response()->download($filepath);
            return Response::file($filepath, [
                'Content-Type' => mime_content_type($filepath),
                'Content-Disposition' => 'inline; filename="' . basename($filepath) . '"',
            ]);
        } else {

            return response(sprintf('File `%s` not found', $filepath), 404);
        }
    }

    public function sunday(){
        $filepath = public_path(config('2beachclub.menu.sunday-fiesta'));

        if (file_exists($filepath)) {
            TrackingManager::download(route('menu_sunday_fiesta'));

            // return response()->download($filepath);
            return Response::file($filepath, [
                'Content-Type' => mime_content_type($filepath),
                'Content-Disposition' => 'inline; filename="' . basename($filepath) . '"',
            ]);
        } else {

            return response(sprintf('File `%s` not found', $filepath), 404);
        }
    }

    public function tropical(){
        $filepath = public_path(config('2beachclub.menu.tropical-winter'));

        if (file_exists($filepath)) {
            TrackingManager::download(route('menu_tropical_winter'));

            // return response()->download($filepath);
            return Response::file($filepath, [
                'Content-Type' => mime_content_type($filepath),
                'Content-Disposition' => 'inline; filename="' . basename($filepath) . '"',
            ]);
        } else {

            return response(sprintf('File `%s` not found', $filepath), 404);
        }
    }

    public function coffee(){
        $filepath = public_path(config('2beachclub.menu.coffee'));

        if (file_exists($filepath)) {
            TrackingManager::download(route('menu_coffee'));

            // return response()->download($filepath);
            return Response::file($filepath, [
                'Content-Type' => mime_content_type($filepath),
                'Content-Disposition' => 'inline; filename="' . basename($filepath) . '"',
            ]);
        } else {

            return response(sprintf('File `%s` not found', $filepath), 404);
        }
    }

    public function wine(){
        $filepath = public_path(config('2beachclub.menu.wine'));

        if (file_exists($filepath)) {
            TrackingManager::download(route('menu_wine'));

            // return response()->download($filepath);
            return Response::file($filepath, [
                'Content-Type' => mime_content_type($filepath),
                'Content-Disposition' => 'inline; filename="' . basename($filepath) . '"',
            ]);
        } else {

            return response(sprintf('File `%s` not found', $filepath), 404);
        }
    }

    public function christmas_buffet(){
        $filepath = public_path(config('2beachclub.menu.christmas-buffet'));

        if (file_exists($filepath)) {
            TrackingManager::download(route('menu_christmas_buffet'));

            // return response()->download($filepath);
            return Response::file($filepath, [
                'Content-Type' => mime_content_type($filepath),
                'Content-Disposition' => 'inline; filename="' . basename($filepath) . '"',
            ]);
        } else {

            return response(sprintf('File `%s` not found', $filepath), 404);
        }
    }

    public function festive_brunch(){
        $filepath = public_path(config('2beachclub.menu.festive-brunch'));

        if (file_exists($filepath)) {
            TrackingManager::download(route('menu_festive_brunch'));

            // return response()->download($filepath);
            return Response::file($filepath, [
                'Content-Type' => mime_content_type($filepath),
                'Content-Disposition' => 'inline; filename="' . basename($filepath) . '"',
            ]);
        } else {

            return response(sprintf('File `%s` not found', $filepath), 404);
        }
    }

    public function new_years_eve_gala(){
        $filepath = public_path(config('2beachclub.menu.new-years-eve-gala'));

        if (file_exists($filepath)) {
            TrackingManager::download(route('menu_new_years_eve_gala'));

            // return response()->download($filepath);
            return Response::file($filepath, [
                'Content-Type' => mime_content_type($filepath),
                'Content-Disposition' => 'inline; filename="' . basename($filepath) . '"',
            ]);
        } else {

            return response(sprintf('File `%s` not found', $filepath), 404);
        }
    }

}
