<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Log;
// use App\Services\TransactionService;
use App\Repositories\{OrderRepository};
use App\Jobs\Ethereum\TransactionStatusJob as Eth_TransactionJob;
use App\Jobs\Tron\TransactionStatusJob as Tron_TransactionJob;

class CheckTransactionStatus extends Command
{
    // private $transaction_service;
    private $order_repository;
    
    public function __construct(OrderRepository $order_repository)
    {
        parent::__construct();

        // 初始化私有属性
        // $this->transaction_service = $transaction_service;
        $this->order_repository = $order_repository;
    }

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-transaction-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check Transaction Status';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        
        $ary_Ethereum = [];
        $ary_Tron = [];
        
        $key_eth = 0;
        $key_tron = 0;
        
        // 获取待处理的交易数据
        $transactionData = $this->order_repository->getDirectDataByStatus("Pending");
            
        // 如果有数据，则将其推送到队列中
        if ($transactionData) {
                
            foreach($transactionData as $val){
                    
                if($val['chain'] == 'Ethereum'){
                   $ary_Ethereum[$key_eth] = $val;
                   
                   $key_eth++;
                }else if($val['chain'] == 'Tron'){
                    $ary_Tron[$key_tron] = $val;
                   
                    $key_tron++;
                }
            }
            
            if(count($ary_Ethereum)>0){
                // 调度 TransactionStatusJob 并传递必要的数据
                $job = new Eth_TransactionJob($ary_Ethereum, $this->order_repository);
                            
                // 将任务推送到队列中
                Queue::push($job);
            }
            
            if(count($ary_Tron)>0){
                // print_r(date('Y-m-d H:i:s'));
                // 调度 TransactionStatusJob 并传递必要的数据
                $job = new Tron_TransactionJob($ary_Tron, $this->order_repository);
                        
                // 将任务推送到队列中
                Queue::push($job);
            }
                
        } else {
            $this->info('No transactions to check.');
        }
        
    }
}
