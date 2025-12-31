<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        $allSchedules = [
            [
                'date' => '2025-12-21',
                'day_num' => '21',
                'month' => 'December',
                'day_name' => 'Sunday',
                'artist' => 'Emi Thasorn',
                'event' => 'Infinity Medical Clinic',
                'location' => 'Robinson Kanchanaburi',
                'time' => '05:00 PM',
                'image' => 'images/emi.jpg',
            ],
            [
                'date' => '2025-12-19',
                'day_num' => '19',
                'month' => 'December',
                'day_name' => 'Friday',
                'artist' => 'Phuwin Tangsakyuen',
                'event' => 'Dove Scrub x Phuwin',
                'location' => 'Live at Tiktok: BEAUTRIUM',
                'time' => '06:00 PM',
                'image' => 'images/phuwin.jpg',
            ],
            [
                'date' => '2025-12-20',
                'day_num' => '20',
                'month' => 'December',
                'day_name' => 'Saturday',
                'artist' => 'All Artist GMMTV',
                'event' => 'GMMTV Starlympic 2025',
                'location' => 'Impact Arena, Muang Thong Thani, Thailand',
                'time' => '2:00 PM',
                'image' => 'images/gmmtv.jpg',
            ]
        ];
        return view('schedule.index', compact('allSchedules'));
    }
}
