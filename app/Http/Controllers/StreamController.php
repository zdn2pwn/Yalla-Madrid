<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class StreamController extends Controller
{
    public function index()
    {
        $rapidMatches = [];
        $scorebatMatches = [];

        // Fetch from XRapid-Streaming-API-Football
        try {
            $rapidResponse = Http::withHeaders([
                'X-RapidAPI-Key' => env('XRAPID_STREAMING_API_FOOTBALL'),
                'X-RapidAPI-Host' => 'football-live-streaming-api.p.rapidapi.com',
            ])->get('https://football-live-streaming-api.p.rapidapi.com/matches');

            if ($rapidResponse->successful()) {
                $rapidData = $rapidResponse->json();
                $rapidMatches = $rapidData['matches'] ?? [];
            } else {
                Log::error('XRapid API Error: '.$rapidResponse->body());
            }
        } catch (\Exception $e) {
            Log::error('XRapid API Exception: '.$e->getMessage());
        }

        // Fetch from ScoreBat
        try {
            $token = env('SCORE_BAT_API_KEY');
            $scorebatResponse = Http::get("https://www.scorebat.com/video-api/v3/free-feed/?token={$token}");

            if ($scorebatResponse->successful()) {
                $scorebatData = $scorebatResponse->json();
                $scorebatMatches = $scorebatData['response'] ?? [];
            } else {
                Log::error('ScoreBat API Error: '.$scorebatResponse->body());
            }
        } catch (\Exception $e) {
            Log::error('ScoreBat API Exception: '.$e->getMessage());
        }

        return view('streaming.index', compact('rapidMatches', 'scorebatMatches'));
    }
}
