<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;

class ArsenalController extends Controller
{
    public function index()
    {
        // JADWAL PERTANDINGAN
        $responseMatches = Http::withHeaders([
            'X-Auth-Token' => env('FOOTBALL_API_KEY')
        ])->get('https://api.football-data.org/v4/teams/57/matches?status=SCHEDULED');

        // KLASEMEN LIGA
        $responseStandings = Http::withHeaders([
            'X-Auth-Token' => env('FOOTBALL_API_KEY')
        ])->get('https://api.football-data.org/v4/competitions/PL/standings');

        $matches = $responseMatches->successful() ? $responseMatches->json()['matches'] : [];
        $standings = $responseStandings->successful() ? $responseStandings->json()['standings'][0]['table'] : [];

        return view('index', compact('matches', 'standings'));
    }

    public function showSquad()
    {
        // 1. Panggil API untuk mendapatkan data detail tim Arsenal (ID: 57)
        $response = Http::withHeaders([
            'X-Auth-Token' => env('FOOTBALL_API_KEY')
        ])->get('https://api.football-data.org/v4/teams/57');

        // 2. Ambil array 'squad' jika request sukses
        $squadData = $response->successful() ? $response->json()['squad'] : [];

        // 3. Ubah array menjadi Laravel Collection
        $squad = collect($squadData);

        // 4. FILTER PINTAR: Mencari kata kunci di dalam string posisi
        $goalkeepers = $squad->filter(function ($player) {
            $pos = $player['position'] ?? '';
            return str_contains($pos, 'Goalkeeper');
        });

        $defenders = $squad->filter(function ($player) {
            $pos = $player['position'] ?? '';
            // Masukkan jika mengandung kata 'Back' (Centre-Back, Left-Back) atau 'Defence'
            return str_contains($pos, 'Back') || str_contains($pos, 'Defence');
        });

        $midfielders = $squad->filter(function ($player) {
            $pos = $player['position'] ?? '';
            // Masukkan jika mengandung kata 'Midfield' (Defensive Midfield, Central Midfield)
            return str_contains($pos, 'Midfield');
        });

        $forwards = $squad->filter(function ($player) {
            $pos = $player['position'] ?? '';
            // Masukkan jika mengandung kata Winger, Forward, Striker, atau Offence
            return str_contains($pos, 'Forward') || str_contains($pos, 'Winger') || str_contains($pos, 'Striker') || str_contains($pos, 'Offence');
        });

        // 5. Kirim ke View
        return view('teams.index', compact('goalkeepers', 'defenders', 'midfielders', 'forwards'));
    }
}