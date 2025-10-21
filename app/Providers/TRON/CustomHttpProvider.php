<?php

namespace App\Providers\TRON;

use IEXBase\TronAPI\Provider\HttpProvider;

class CustomHttpProvider extends HttpProvider
{
    protected $apiKey;

    public function __construct($host, $apiKey)
    {
        parent::__construct($host);
        $this->apiKey = $apiKey;
    }

    public function request($url, array $payload = [], string $method = 'get'): array
    {
        // 在每個請求中添加 API key 到 Header 中
        $headers = [
            'TRON-PRO-API-KEY' => $this->apiKey,
            'Content-Type' => 'application/json',
        ];

        // 將原本的請求調用傳遞給父類的 request 方法
        return parent::request($url, $payload, $method, $headers);
    }
}
