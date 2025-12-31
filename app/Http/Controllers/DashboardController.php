<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artist;

class DashboardController extends Controller
{
    public function index()
    {

        // Data Banner (Series)
        $featuredSeries = [ // <--- JANGAN LUPA KURUNG SIKU BUKA INI
            [
                'title' => 'Girl Rules',
                'description' => 'Peraturannya adalah jangan mencintai siapapun',
                'image' => '/build/assets/img/poster-gr.jpg',
                'platform' => 'Iqiyi',
                'schedule' => 'Coming Soon',
                'status' => 'Coming Soon',
                'cast' => 'Namtan Tipnaree, Film Rachanun, Milk Pansa, Love Pattranite, View Benyapa, Mim Rathanawadee'
            ],
            [
                'title' => 'Whale Store XOXO',
                'description' => 'Kisah cinta manis antara pemilik toko serba ada dan pelanggan tetapnya',
                'image' => '/build/assets/img/poster-whale.jpg',
                'platform' => 'Netflix',
                'schedule' => 'Fridays, 20:30 GMT+7',
                'status' => 'Ongoing',
                'cast' => 'Milk Pansa, Love Pattranite, June Wanwimol, Mewnich Nannaphas'
            ],
            [
                'title' => 'Us The Series',
                'description' => 'Menceritakan kisah cinta antara Pam yang merupakan seorang mahasiswi kedokteran gigi yang ingin membalas dendam pada keluarga Dokrak, seorang gadis yang masih mencari jati dirinya.',
                'image' => '/build/assets/img/poster-us.jpg',
                'platform' => 'Viu, GMM25, Youtube',
                'schedule' => 'Completed',
                'status' => 'Completed',
                'cast' => 'Emi Thasorn, Bonnie Pattraphus'
            ]
        ];

            $upcomingSchedules = [
                [
                    'event' => 'Infinity Medical Clinic',
                    'artist' => 'Emi Thasorn',
                    'location' => 'Robinson Kanchanaburi',
                    'date' => '2025-12-21',
                    'time' => '05:00 PM'
                ],
                [
                    'event' => 'Dove Scrub x Phuwin',
                    'artist' => 'Phuwin Tangsakyuen',
                    'location' => 'Live at Tiktok: BEAUTRIUM',
                    'date' => '2025-12-19',
                    'time' => '06:00 PM'
                ],
                [
                    'event' => 'GMMTV Starlympic 2025',
                    'artist' => 'All Artist GMMTV',
                    'location' => 'Impact Arena, Muang Thong Thani, Thailand',
                    'date' => '2025-12-20',
                    'time' => '2:00 PM'
                ]
                ];

                $artists = Artist::all();

        // Data Dummy untuk Section Clients
        $clients = [
            ['name' => 'Client 1', 'image' => 'logo1.png'],
            ['name' => 'Client 2', 'image' => 'logo2.png'],
            ['name' => 'Client 3', 'image' => 'logo3.png'],
            ['name' => 'Client 4', 'image' => 'logo4.png'],
            ['name' => 'Client 5', 'image' => 'logo5.png'],
            ['name' => 'Client 6', 'image' => 'logo6.png'],
        ];

        // Data Dummy untuk Section Features (Manage)
        $features = [
            [
                'title' => 'Membership Organ',
                'description' => 'Our membership management software provides full automation of membership renewals and payments',
                'icon' => 'icon1.png'
            ],
            [
                'title' => 'National Associations',
                'description' => 'Our membership management software provides full automation of membership renewals and payments',
                'icon' => 'icon2.png'
            ],
            [
                'title' => 'Clubs And Groups',
                'description' => 'Our membership management software provides full automation of membership renewals and payments',
                'icon' => 'icon3.png'
            ],
        ];

        // Data Dummy untuk Statistik
        $totalMembers = 2245341;
        $totalClubs = 46328;
        $totalEvents = 828867;
        $totalPayments = 1926436;

        return view('dashboard', compact(
            'artists',
            'featuredSeries',
            'upcomingSchedules',
            'clients',
            'features',
            'totalMembers',
            'totalClubs',
            'totalEvents',
            'totalPayments'
        ));
    }
}
