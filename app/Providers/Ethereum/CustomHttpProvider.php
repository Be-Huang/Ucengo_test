<?php

namespace App\Providers\Ethereum;

use Web3\Providers\HttpProvider;
use Web3\RequestManagers\HttpRequestManager;
use GuzzleHttp\Client;

class CustomHttpProvider extends HttpProvider
{
    protected $apiKey;
    protected $client;

    /**
     * CustomHttpProvider constructor.
     * @param string $host
     * @param string $apiKey
     */
    public function __construct($host, $apiKey)
    {
        // 創建 HttpRequestManager 對象
        $requestManager = new HttpRequestManager($host, 10); // 第二個參數是超時時間，可以根據需要調整

        // 調用父類的構造函數
        parent::__construct($requestManager);
        $this->apiKey = $apiKey;

        // 創建 Guzzle 客戶端
        $this->client = new Client([
            'base_uri' => $host,
            'headers' => [
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ],
        ]);
    }

    /**
     * 覆寫請求方法，確保每次請求都帶上 API key
     * @param string $method
     * @param array $params
     * @param int $id
     * @return mixed
     */
    public function request($method, $params = [], $id = 1)
    {
        $response = $this->client->post('', [
            'json' => [
                'method' => $method,
                'params' => $params,
                'id' => $id,
                'jsonrpc' => '2.0',
            ],
        ]);

        if ($response->getStatusCode() !== 200) {
            throw new \Exception("Invalid response received: " . $response->getBody());
        }

        return json_decode($response->getBody()->getContents(), true);
    }
}
