<?php

namespace App\Repositories;

use App\Repositories\Interfaces\OrderRepositoryInterfaces;
use App\Models\{Mod_Order,Mod_OrderDetail,Mod_OrderInstallment,Mod_OrderDirect,Mod_OrderPurchase};
use DB, Log;
use Carbon\Carbon;

class OrderRepository implements OrderRepositoryInterfaces
{
    /**
     * 建構
     */
    public function __construct(
        public Mod_Order $order,
        public Mod_OrderDetail $orderDetail,
        public Mod_OrderInstallment $orderInstallment,
        public Mod_OrderDirect $orderDirect,
        public Mod_OrderPurchase $orderPurchase,
    ) {}

    public function createData(array $data)
    {
        // DB::table('blockTransData')->insert($data);
    }
    
    public function getDataByPaginate(array $array,int $_page_number)
    {
        $result =  $this->order->getDataByPaginate($array,$_page_number);
        
        return $result;
    }
    
    public function getData(array $array)
    {
        $result =  $this->order->getData($array);
        
        return $result;
    }
    
    public function getDataByID(int $id)
    {
        return $this->order->getDataByID($id);
    }
    
    public function getDataByOrderNO(string $order_no)
    {
        return $this->order->getDataByOrderNO($order_no);
    }
    
    public function getRevenueByLast31Days()
    {
        $startDate = Carbon::today()->subDays(30);
        $endDate = Carbon::today();
        
        $ary_revenue = $this->order->getRevenueByLast31Days($startDate,$endDate);
        
        $result = collect();
        $period = new \DatePeriod($startDate, new \DateInterval('P1D'), $endDate->addDay());
        
        foreach ($period as $date) {
            $dateStr = $date->format('Y-m-d');
            $revenue = $ary_revenue->has($dateStr) ? $ary_revenue[$dateStr]->revenue : 0;
        
            $result->push([
                'date' => $dateStr,
                'revenue' => $revenue,
            ]);
        }
        
        return $result;
    }
    
    public function getRevenueByLast12Months()
    {
        // 取得起始與結束月份
        $endMonth = Carbon::now()->startOfMonth();
        $startMonth = $endMonth->copy()->subMonths(11);

        $ary_revenue = $this->order->getRevenueByLast12Months($startMonth,$endMonth);
        
        $result = collect();
        
        for ($i = 0; $i < 12; $i++) {
            $month = $startMonth->copy()->addMonths($i)->format('Y-m');
        
            $revenue = $ary_revenue->has($month) ? $ary_revenue[$month]->revenue : 0;
        
            $result->push([
                'month' => $month,
                'revenue' => $revenue,
            ]);
        }
        
        return $result;
    }
    
    public function getDetailDataByOID(int $o_id)
    {
        return $this->orderDetail->getDataByOID($o_id);
    }
    
    public function getDetailDataBySum(array $array)
    {
        return $this->orderDetail->getDataBySum($array);
    }
    
    public function getInstallmentDataByOID(int $o_id)
    {
        return $this->orderInstallment->getDataByOID($o_id);
    }
    
    public function getPurchaseDataByOID(int $o_id)
    {
        return $this->orderPurchase->getDataByOID($o_id);
    }
    
    public function getDirectData()
    {
        return $this->orderDirect->getData();
    }
    
    public function getDirectDataByID(int $id)
    {
        return $this->orderDirect->getDataByID($id);
    }
    
    public function getDirectDataByOrderNo(string $order_no)
    {
        return $this->orderDirect->getDataByOrderNo($order_no);
    }
    
    /**
     * 搜尋Direct指定狀態
     */
    public function getDirectDataByStatus(string $status)
    {
        return $this->orderDirect->getDirectDataByStatus($status);
    }
    
    /**
     * 搜尋Direct指定哈希
     */
    public function getDirectDataByChainTxhash(string $chain,string $txID,string $status)
    {
        return $this->orderDirect->getDataByChainTxhash($chain,$txID,$status);
    }
    
    /**
     * 搜尋Direct指定鏈
     */
    public function getDirectDataByChain(string $chain,string $status)
    {
        return $this->orderDirect->getDirectDataByChain($chain,$status);
    }
    
    public function saveData(array $data)
    {
        return $this->order->saveData($data);
    }
    
    public function saveDetailData(array $data)
    {
        return $this->orderDetail->saveData($data);
    }
    
    public function saveDirectData(array $data)
    {
        return $this->orderDirect->saveData($data);
    }
    
    public function savePurchaseData(array $data)
    {
        return $this->orderPurchase->saveData($data);
    }
    
    public function saveInstallmentData(array $data)
    {
        return $this->orderInstallment->saveData($data);
    }
    
    public function updateData(array $data)
    {
        return $this->order->updateData($data);
    }
    
    public function updateDirectData(array $data)
    {
        return $this->orderDirect->updateData($data);
    }
    
    public function updatePurchaseData(array $data)
    {
        return $this->orderPurchase->updateData($data);
    }
    
    public function updateOrderDetailData(array $data)
    {
        $this->orderDetail->updateData($data);
    }
    
    public function updateOrderInstallmentData(array $data)
    {
        $this->orderInstallment->updateData($data);
    }
}