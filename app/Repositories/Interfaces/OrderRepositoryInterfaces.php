<?php

namespace App\Repositories\Interfaces;

interface OrderRepositoryInterfaces
{
    public function createData(array $data);
    
    public function getDataByPaginate(array $array,int $_page_number);
    
    public function getData(array $array);
    
    public function getDataByID(int $id);
    
    public function getDataByOrderNO(string $order_no);
    
    public function getRevenueByLast31Days();
    
    public function getRevenueByLast12Months();
    
    public function getDetailDataByOID(int $o_id);
    
    public function getDetailDataBySum(array $array);
    
    public function getInstallmentDataByOID(int $o_id);
    
    public function getPurchaseDataByOID(int $o_id);
    
    public function getDirectData();
    
    public function getDirectDataByID(int $id);
    
    public function getDirectDataByOrderNo(string $order_no);
    
    /**
     * 搜尋Direct指定狀態
     */
    public function getDirectDataByStatus(string $status);
    
    /**
     * 搜尋Direct指定哈希
     */
    public function getDirectDataByChainTxhash(string $chain,string $txID,string $status);
    
    /**
     * 搜尋Direct指定鏈
     */
    public function getDirectDataByChain(string $chain,string $status);
    
    public function saveData(array $data);
    
    public function saveDetailData(array $data);
    
    public function saveDirectData(array $data);
    
    public function savePurchaseData(array $data);
    
    public function saveInstallmentData(array $data);
    
    public function updateData(array $data);
    
    public function updateDirectData(array $data);
    
    public function updatePurchaseData(array $data);
    
    public function updateOrderDetailData(array $data);
    
    public function updateOrderInstallmentData(array $data);
}