<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class SportmonksService
{
    protected $apiKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->apiKey = ('PzqCqaqjt77QdudFaCTXIdHlAXFF5nis2i87y0MJC8VVlZiFApTVPcTmr8hz');
        $this->baseUrl = 'https://api.sportmonks.com/v3/football/';
    }

    public function fetchData($endpoint, $params = [])
    {
        $params['api_token'] = $this->apiKey;

        $response = Http::get($this->baseUrl . $endpoint, $params);

        return $response->json();
    }
}
