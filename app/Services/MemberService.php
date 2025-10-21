<?php

namespace App\Services;

use App\Repositories\{OrderRepository,MemberRepository,ProductRepository,LanguagesRepository,ReturnRepository};
use Log;
use Storage;
use Auth;

final class MemberService
{
    /**
     * 建構
     */
    public function __construct(
        public OrderRepository $orderRepository,
        public MemberRepository $memberRepository,
        public ProductRepository $productRepository,
        public LanguagesRepository $languagesRepository,
        public ReturnRepository $returnRepository
    ) {
        $this->base_url = url('/');
    }
    
    public function getDataByPaginate(array $array)
    {
        $result = $this->memberRepository->getDataByPaginate($array);
        
        if(!$result){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'list' => $result,
        ];
    }
    
    public function getData(int $m_id)
    {
        $result = $this->memberRepository->getDataByID($m_id);
        
        if(!$result){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'Info' => $result,
        ];
    }
    
    public function getInfo(int $id)
    {
        $MainLang = $this->languagesRepository->getDataByMain();

        if(!$MainLang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $search = [];
        $search['lang_id'] = $MainLang['id'];
        $search['m_id'] = $id;
        
        $list = $this->orderRepository->getDataByPaginate($search,30);
        
        foreach($list as $value)
        {
            $value->create_at = date('Y-m-d H:i:s',strtotime($value->created_at));
        }
        
        $memberWallet = $this->memberRepository->getMemberWalletByMID($id);
        
        if(!$memberWallet){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $result = $this->memberRepository->getDataByID($id);
        
        if(!$result){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $result['create_at'] = date('Y-m-d H:i:s',strtotime($result['created_at']));
        
        $returnData = $this->returnRepository->getDataByMID($id);
        
        if(!$returnData){
            
            $returnData = [];
        }
        
        foreach($returnData as $value)
        {
            $value->create_at = date('Y-m-d H:i:s',strtotime($value->created_at));
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'Info' => $result,
            'list' => $list,
            'ary_wallet' => $memberWallet,
            'returnData' => $returnData
        ];
    }
    
    public function login(array $array)
    {
        $memberData = $this->memberRepository->getDataByEmail($array['email']);
        $ary_member = [];
        $ary_wallet = [];
        
        // 查無資料則進行註冊動作
        if(!$memberData){
            $ary_member['name']     = $array['name'];
            // $ary_member['birth']    = $array['birthday'];
            $ary_member['birth']    = NULL;
            $ary_member['email']    = $array['email'];
            $ary_member['phone']    = $array['mobile'];
            $ary_member['addr']     = $array['address'];
            $ary_member['is_black'] = 0;
            
            $saveMember = $this->memberRepository->saveData($ary_member);
            
            if($saveMember == 'bad'){
                return [
                    'status' => false,
                    'message' => '註冊失敗'
                ];
            }
            
            $member_id = $saveMember;
            
            // 若無紀錄則紀錄新錢包
            $ary_wallet['m_id']     = $member_id;
            $ary_wallet['chain']    = $array['chain'];
            $ary_wallet['wallet']   = $array['addr'];
                
            $saveWallet = $this->memberRepository->saveWalletData($ary_wallet);
                
            if($saveWallet == 'bad'){
                return [
                    'status' => false,
                    'message' => '註冊失敗'
                ];
            }
            
        }else{
            
            $member_id = $memberData['id'];
            
            $ary_member['id']       = $member_id;
            $ary_member['name']     = $array['name'];
            // $ary_member['birth']    = $array['birthday'];
            $ary_member['birth']    = NULL;
            $ary_member['email']    = $array['email'];
            $ary_member['phone']    = $array['mobile'];
            $ary_member['addr']     = $array['address'];
            $ary_member['is_black'] = 0;
            
            $updateMember = $this->memberRepository->updateData($ary_member);
            
            if($updateMember == 'bad'){
                return [
                    'status' => false,
                    'message' => '註冊失敗'
                ];
            }
            
            //確認錢包有無紀錄
            $memberWallet = $this->memberRepository->getMemberWalletByChain($memberData['id'],$array['chain']);
            
            if($memberWallet){
                
                // 若有紀錄則比對是否同地址 若非同一地址則顯示錯誤
                if($array['addr'] != $memberWallet['wallet'])
                {
                    return [
                        'status' => false,
                        'message' => '請求失敗，查無地址'
                    ];
                }
                
            }else{
                
                // 若無紀錄則紀錄新錢包
                $ary_wallet['m_id']     = $member_id;
                $ary_wallet['chain']    = $array['chain'];
                $ary_wallet['wallet']   = $array['addr'];
                
                $saveWallet = $this->memberRepository->saveWalletData($ary_wallet);
                
                if($saveWallet == 'bad'){
                    return [
                        'status' => false,
                        'message' => '註冊失敗'
                    ];
                }
            }
        }
        
        Auth::guard('user')->loginUsingId($member_id);
        $AuthData = Auth::guard('user')->user();
        
        return [
            'status' => true,
            'message' => '請求成功',
            'user' => $AuthData['name']
        ];
    }
    
    public function updateData(array $array)
    {
        $result = $this->memberRepository->updateData($array); 
        
        if($result == 'bad'){
            
            return [
                'status' => false,
                'message' => '更新失敗',
            ];
        }
        
        return [
            'status' => true,
            'message' => '更新成功',
            'data' => $array
        ];
    }
    
}