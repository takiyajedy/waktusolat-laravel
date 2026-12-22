<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class WaktuSolatController extends Controller
{
    /**
     * Display the landing page
     */
    public function index()
    {
        return view('waktu-solat');
    }

    /**
     * Get prayer times for specific zone and date
     */
    public function getPrayerTimes(Request $request)
    {
        $zone = $request->input('zone', 'KDH01');
        $year = $request->input('year', date('Y'));
        $month = $request->input('month', date('m'));

        try {
            $response = Http::get("https://api.waktusolat.app/v2/solat/{$zone}", [
                'year' => $year,
                'month' => $month
            ]);

            if ($response->successful()) {
                return response()->json($response->json());
            }

            return response()->json(['error' => 'Failed to fetch data'], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get all zones
     */
    public function getZones()
    {
        try {
            $client = new \GuzzleHttp\Client();
            $response = $client->request('GET', 'https://api.waktusolat.app/zones');

            return response($response->getBody(), 200)
                ->header('Content-Type', 'application/json');
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fromGps(Request $request)
    {
        $lat = $request->lat;
        $long = $request->long;

        if (!$lat || !$long) {
            return response()->json(['error' => 'Lokasi tidak sah'], 400);
        }

        $response = Http::get(
            "https://api.waktusolat.app/v2/solat/gps/$lat/$long"
        );

        if ($response->failed()) {
            return response()->json(['error' => 'Gagal dapatkan waktu solat'], 500);
        }

        return $response->json();
    }

    /**
     * Increment visitor count and return total
     */
    public function trackVisitor()
    {
        // Cache::increment() pada database store tidak mencipta key yang belum
        // wujud dan akan pulangkan false selama-lamanya. Semai dahulu dengan
        // add() -- ia atomik, jadi hanya request pertama yang berjaya menyemai.
        Cache::add('visitor_count', 0);

        $count = Cache::increment('visitor_count');

        if ($count === false) {
            $count = (int) Cache::get('visitor_count', 0);
        }

        return response()->json(['count' => (int) $count]);
    }

    /**
     * Get current visitor count
     */
    public function getVisitorCount()
    {
        $count = (int) Cache::get('visitor_count', 0);

        return response()->json(['count' => $count]);
    }
}