<?php

namespace App\Jobs\Tron;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use IEXBase\TronAPI\Provider\HttpProvider;
use IEXBase\TronAPI\Tron;
use IEXBase\TronAPI\Exception\TronException;

use GuzzleHttp\Client;

use App\Repositories\{OrderRepository};
use App\Providers\TRON\CustomHttpProvider;

class TransactionStatusJob implements ShouldQueue
{
    use Queueable;
    protected $data;
    protected $orderRepository;

    /**
     * Create a new job instance.
     */
    public function __construct(array $data, OrderRepository $orderRepository)
    {
        
        $this->data = $data;
        $this->orderRepository = $orderRepository;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $TransData = $this->data;
        
        foreach ($TransData as $value) {
        
            $status = 'PENDING';
            
            $TRON_NODE_URL = config('app.tron_node_url');
            $TRON_NODE_PORT_URL = config('app.tron_node_port_url');
            $TRON_NODE_APIKEY = config('app.tron_node_apikey');
                
            $fullNode = new CustomHttpProvider($TRON_NODE_URL,$TRON_NODE_APIKEY);
            $solidityNode = new CustomHttpProvider($TRON_NODE_PORT_URL,$TRON_NODE_APIKEY);
            $eventServer = new CustomHttpProvider($TRON_NODE_URL,$TRON_NODE_APIKEY);
                    
            try {
                $tron = new Tron($fullNode, $solidityNode, $eventServer);
            } catch (TronException $e) {
                Log::info(print_r("TRON 搜尋TXID交易失敗: " . $e->getMessage(), 1));
                
            }
            
            try {
                
                $detail = $tron->getTransaction($value['txID']);
                // Log::info(print_r($detail,1));
                
                if(is_array($detail)){
                        
                    if (array_key_exists(0, $detail['ret']) && array_key_exists('contractRet', $detail['ret'][0])) {
                        $status = $detail['ret'][0]['contractRet'];
                            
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
                                    Log::error("TRON update TransData txID:{$value['txID']} error: " . $e->getMessage());
                                }
                            }
                        }
                            
                    }else{
                        Log::info(print_r("TRON 搜尋TXID交易狀態失敗", 1));
                            
                    }
                }
            }catch (TronException $e) {
                Log::info(print_r("TRON 搜尋TXID交易狀態失敗，原因：".$e->getMessage(), 1));
                    
            }
            
            sleep(1);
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
                Log::error("Tron changeOrderStatus id:{$Data['o_id']} error: " . $e->getMessage());
            }
        }
    }
}
