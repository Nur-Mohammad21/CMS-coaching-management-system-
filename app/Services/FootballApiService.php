<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class FootballApiService
{
    protected $baseUrl;
    protected $apiKey;

    public function __construct()
    {
        $this->baseUrl = "https://apiv3.apifootball.com/";
        $this->apiKey = env('APIFOOTBALL_API_FOOTBALL_KEY'); // Store API Key in .env
    }

    // Fetch live matches
    public function getLiveMatches()
    {
        return $this->makeRequest('get_events', ['match_live' => 1]);
    }

    // Fetch today's matches
    public function getTodaysMatches()
    {
        $today = date('Y-m-d');
        return $this->makeRequest('get_events', ['from' => $today, 'to' => $today]);
    }

    protected function makeRequest($action, $params = [])
    {
        $params['action'] = $action;
        $params['APIkey'] = $this->apiKey;

        
        $response = Http::get($this->baseUrl, $params);
        
        // dd($response);
        return $response->json();
    }
}
