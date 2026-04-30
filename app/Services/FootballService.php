<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class FootballService
{
    protected $baseUrl;
    protected $apiKey;

    public function __construct()
    {
        $this->baseUrl = env('FOOTBALL_API_URL', 'https://api.football-data.org/v4');
        $this->apiKey = env('FOOTBALL_API_KEY');
    }

    public function getCompetitions($leagueCode)
    {
        // $response = Http::withHeaders([
        //     'X-Auth-Token' => $this->apiKey,
        // ])->get("$this->baseUrl/competitions");

        $response = Http::withHeaders([
            'X-Auth-Token' => $this->apiKey,
        ])->get("$this->baseUrl/competitions/$leagueCode/matches",);
        return $response->json();
    }

    public function getMatches()
    {
        $response = Http::withHeaders([
            'X-Auth-Token' => $this->apiKey,
        ])->get("$this->baseUrl/matches");

        return $response->json();
    }


    public function getMatchesTest()
    {
        $response = Http::withHeaders([
            'X-Auth-Token' => $this->apiKey,
        ])->get("https://api.sportmonks.com/v3/football/livescores");

        return $response->json();
    }




    public function getMatchesTestRapidApiFootball(){
                  
        
    }

}
