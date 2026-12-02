<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;

class StockService
{
    private $client;
    private $baseUrl = 'https://brapi.dev/api/quote/';

    public function __construct()
    {
        $this->client = new Client();
    }

    public function getStockPrice($symbol)
    {
        try {
            $response = $this->client->get($this->baseUrl . $symbol);
            $data = json_decode($response->getBody(), true);

            if (isset($data['results']) && count($data['results']) > 0) {
                $stock = $data['results'][0];
                return [
                    'success' => true,
                    'symbol' => $stock['symbol'],
                    'longName' => $stock['longName'],
                    'regularMarketPrice' => $stock['regularMarketPrice']
                ];
            }

            return ['success' => false, 'message' => 'Ação não encontrada'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Erro ao consultar API'];
        }
    }
}