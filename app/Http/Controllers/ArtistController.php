<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artist;

class ArtistController extends Controller
{
    public function index()
    {
        $artists = Artist::all();

        foreach ($artists as $artist) {
            if ($artist->nickname == 'Namtan') {
                $artist->image = asset('images/namtan.jpg');
            } elseif ($artist->nickname == 'Film') {
                $artist->image = asset('images/film.jpg');
            }
        }
        return view('artists.index', compact('artists'));
    }
    public function show($id)
    {
        $artist = Artist::findOrFail($id);

        if ($artist->nickname == 'Namtan') {
            $artist->image = asset('images/namtan.jpg');
        } elseif ($artist->nickname == 'Film') {
            $artist->image = asset('images/film.jpg');
        }

        $schedules = [];
        if ($artist->nickname == 'Namtan')
        {
            $schedules = [
                [
                    'date' => '2025-12-20',
                    'month' => 'December',
                    'day' => '20',
                    'event' => 'GMMTV Starlympic 2025',
                    'location' => 'Impact Arena, Muang Thong Thani, Thailand',
                    'time' => '2:00 PM',
                    'type' => 'event'
                ]
                ];
        } elseif ($artist->nickname == 'Film')
        {
            $schedules = [
                [
                    'date' => '2025-12-20',
                    'month' => 'December',
                    'day' => '20',
                    'event' => 'GMMTV Starlympic 2025',
                    'location' => 'Impact Arena, Muang Thong Thani, Thailand',
                    'time' => '2:00 PM',
                    'type' => 'event'
                ]
                ];
        }

        return view('artists.show', compact('artist', 'schedules'));
    }
}
