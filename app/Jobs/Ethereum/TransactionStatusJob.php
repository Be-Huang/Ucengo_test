<?php

namespace App\Jobs\Ethereum;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\View;
use App\Repositories\{OrderRepository};
use Web3\Web3;
use Web3\Contract;
use Web3\Providers\HttpProvider;
use Web3\RequestManagers\HttpRequestManager;
use Web3\Utils;
use React\Promise\Promise;
use ReflectionClass;
use Log;
use DB;

class TransactionStatusJob implements ShouldQueue
{
    use Queueable, SerializesModels;
    
    protected array $data;
    protected $orderRepository;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(array $data, OrderRepository $orderRepository)
    {
        
        $this->data = $data;
        $this->orderRepository = $orderRepository;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function handle()
    {
        
        $ETHEREUM_NODE_URL = config('app.ethereum_node_url');
        $ETHEREUM_API_KEY = config('app.ethereum_node_apikey');
        
        $ETHEREUM_NODE_URL = $ETHEREUM_NODE_URL . '/v3/'.$ETHEREUM_API_KEY;
            
        $web3 = new Web3(new HttpProvider(new HttpRequestManager($ETHEREUM_NODE_URL, 10)));
        
        foreach ($this->data as $value) {
            
            $status = 'PENDING';
            $hash = $value['txID'];
            
            $promise = new Promise(function ($resolve, $reject) use ($web3, $hash) {
                $web3->eth->getTransactionReceipt($hash, function ($err, $receipt) use ($resolve, $reject) {
                    if ($err !== null) {
                        $reject(new \RuntimeException('Error getting transaction receipt: ' . $err->getMessage()));
                        return;
                    }
                    $resolve($receipt);
                });
            });
            
            // 處理 Promise 結果
            $promise->then(function ($receipt) use ($hash) {
                // 處理成功的結果
                if ($receipt === null) {
                    Log::error("Ethereum Transaction not found or still pending. Ethereum txID: {$hash}");
                    return;
                }
                // 解析交易收據
                if ($receipt->status == '0x1') {
                    $status = 'SUCCESS';
                } elseif ($receipt->status == '0x0') {
                    $status = 'FAILED';
                }
                
                if($status != 'PENDING'){
                    
                    $Data = $this->orderRepository->getDirectDataByID($value['id']);
                    
                    if($Data){
                    
                        try {
                            DB::beginTransaction();
                            $ary = [];
                            $ary['id'] = $value['id'];
                            $ary['status'] = ucwords(strtolower($status));
                                    
                            $this->orderRepository->updateDirectData($ary);
                            DB::commit();
                            
                            $this->changeOrderStatus($value['id']);
                            
                        } catch (\Exception $e) {
                            DB::rollBack();
                            Log::error("Ethereum update TransData txID:{$hash} error: " . $e->getMessage());
                        }
                    }
                }
            })->otherwise(function ($error) {
                
                Log::error('Error update TransData Error: ' . $error->getMessage());
                
                return false;
            });
        }
    }
    
    private function changeOrderStatus($id)
    {
        
        $Data = $this->orderRepository->getDirectDataByID($id);
                    
        if($Data){
                    
            try {
                DB::beginTransaction();
                $ary = [];
                $ary['id'] = $Data['o_id'];
                $ary['status'] = 1;
                                    
                $this->orderRepository->updateOrderData($ary);
                DB::commit();
                            
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error("Ethereum changeOrderStatus id:{$Data['o_id']} error: " . $e->getMessage());
            }
        }
    }
}