<?php

namespace App\Services;

use App\Repositories\{AnnouncementRepository,BannerRepository,CategoryRepository,CarouselRepository,FeaturedRepository,ProductRepository,LanguagesRepository};
use Log;
use Storage;
use Session;

final class IndexService
{
    /**
     * 建構
     */
    public function __construct(
        public AnnouncementRepository $announcementRepository,
        public BannerRepository $bannerRepository,
        public CategoryRepository $categoryRepository,
        public CarouselRepository $carouselRepository,
        public FeaturedRepository $featuredRepository,
        public ProductRepository $productRepository,
        public LanguagesRepository $languagesRepository
    ) {
        $this->base_url = url('/');
    }
    
    public function getData()
    {
        $MainLang = $this->languagesRepository->getDataByMain();
        
        if(!$MainLang){
            return [
                'status' => false,
                'message' => '請求失敗'
            ];
        }
        
        $search['lang_id'] = Session::get('user_lang');
        
        $CategoryList = $this->categoryRepository->_getData($search);
        $CategoryShow = $this->categoryRepository->_getDataByShow($search);
        $CarouselList = $this->carouselRepository->_getData($search);
        $FeatruedList = $this->featuredRepository->_getData($search); 
        $BannerInfo = $this->bannerRepository->getDataByFirst();
        $Announcement = $this->announcementRepository->_getData();
        
        $cate_key = 0;
        $ary_category = [];
        $CategoryInfo = [];
        $CategoryTitle = [];
        $FeatruedInfo = [];
        
        foreach ($CarouselList as $k => $value) {
            $CarouselList[$k]['src'] = $this->base_url.'/showCarousel?carousel='.$value['customize_id'];
        }
        
        // foreach ($CategoryList as $k => $value) {
            
        //     $ary_name = $this->categoryRepository->_getNameByLangId($search['lang_id'],$value['id']);
            
        //     if(!$ary_name){
                
        //         $ary_name = $this->categoryRepository->_getNameByLangId($MainLang['id'],$value['id']);
        //     }
            
        //     $CategoryList[$k]['name'] = $ary_name['name']; 
            
        //     $search['c_id'] = $value['id'];
        //     $search['identity'] = 'admin';
        //     $CategoryDetail = $this->categoryRepository->_getDetailData($search);
            
        //     if(!$CategoryDetail){
        //         $CategoryList[$k]['detail'] = new \stdClass();
        //     }
            
        //     foreach($CategoryDetail as $key => $item) { 
                
        //         $CategoryList[$k]['detail'][$key] = $item;
        //     }
        // }
        
        foreach ($CategoryShow as $k => $value) {
            
            $ary_name = $this->categoryRepository->_getNameByLangId($search['lang_id'],$value['id']);
            
            if(!$ary_name){
                
                $ary_name = $this->categoryRepository->_getNameByLangId($MainLang['id'],$value['id']);
            }
            
            $categoryData = $this->productRepository->getDataByCategoryID($value['id']);
            
            if($categoryData){
                
                foreach ($categoryData as $_k => $item) {
                    
                    $ary_Productname = $this->productRepository->_getNameByPID($item['id'],$search['lang_id']);
            
                    if(!$ary_Productname){
                        
                        $ary_Productname = $this->productRepository->_getNameByPID($item['id'],$MainLang['id']);
                    }
                    
                    $categoryData[$_k]['category_name'] = $ary_name['name'];
                    $categoryData[$_k]['products_name'] = $ary_Productname['name'];
                }
                
                $CategoryInfo[$cate_key] = $categoryData;
                
                foreach ($CategoryInfo[$cate_key] as $key => $item) {
                
                    $ary_period = $this->productRepository->getPeriodLastDataByPID($item['id']);
                    
                    if($ary_period){
                        
                        $jsonData = json_decode($ary_period['jsonData']);
                        $periodData = json_decode($jsonData[0]);//抓第一個組合的金額
                        
                        $CategoryInfo[$cate_key][$key]['period'] = $ary_period['period'];
                        $CategoryInfo[$cate_key][$key]['period_price'] = $periodData->monthly_pay;
                    
                    }else{
                        //僅直購
                        $CategoryInfo[$cate_key][$key]['period'] = -99;
                        $CategoryInfo[$cate_key][$key]['period_price'] = 0;
                    }
                    
                    $ary_image = json_decode($item['image']);
                    
                
                    foreach($ary_image as $keys => $val){
                        
                        if($val->main == 1){
                            $CategoryInfo[$cate_key][$key]['src'] = $this->base_url.'/show?product='.$item['product_no'].'&key='.$keys;
                        }
                    }
                }
                $CategoryTitle[$cate_key] = $categoryData[0]['category_name'];
                $cate_key ++ ;
            }
        }
        
        foreach ($FeatruedList as $k => $value) {
            
            $ary_name = $this->featuredRepository->_getFeaturedNameByLangId($search['lang_id'],$value['id']);
            
            if(!$ary_name){
                
                $ary_name = $this->featuredRepository->_getFeaturedNameByLangId($MainLang['id'],$value['id']);
            }
            
            $FeatruedList[$k]['name'] = $ary_name['name']; 
            
            $FeatruedInfo[$k] = $this->featuredRepository->_getFeaturedDetailByFID($value['id']);
            
            foreach ($FeatruedInfo[$k] as $key => $item) {
                
                $ary_Productname = $this->productRepository->_getNameByPID($item['p_id'],$search['lang_id']);
            
                if(!$ary_Productname){
                        
                    $ary_Productname = $this->productRepository->_getNameByPID($item['p_id'],$MainLang['id']);
                }
                    
                $FeatruedInfo[$k][$key]['name'] = $ary_Productname['name'];
                
                $ary_period = $this->productRepository->getPeriodLastDataByPID($item['p_id']);
                
                if($ary_period){
                    
                    $jsonData = json_decode($ary_period['jsonData']);
                    $periodData = json_decode($jsonData[0]);//抓第一個組合的金額
                    
                    $FeatruedInfo[$k][$key]['period'] = $ary_period['period'];
                    $FeatruedInfo[$k][$key]['period_price'] = $periodData->monthly_pay;
                
                }else{
                    //僅直購
                    $FeatruedInfo[$k][$key]['period'] = -99;
                    $FeatruedInfo[$k][$key]['period_price'] = 0;
                }
                
                $ary_image = json_decode($item['image']);
                
                foreach($ary_image as $keys => $val){
                    
                    if($val->main == 1){
                        $FeatruedInfo[$k][$key]['src'] = $this->base_url.'/show?product='.$item['product_no'].'&key='.$keys;
                    }
                }
            }
        }
        
        if($BannerInfo){
            
            $BannerInfo['src'] = $this->base_url.'/showBanner?banner='.$BannerInfo['id'];
        }
        
        return [
            'status' => true,
            'message' => '請求成功',
            'CarouselList' => $CarouselList ,
            'CategoryList' => $CategoryList ,
            'CategoryTitle' => $CategoryTitle ,
            'CategoryInfo' => $CategoryInfo ,
            'FeatruedList' => $FeatruedList ,
            'FeatruedInfo' => $FeatruedInfo ,
            'BannerInfo' => $BannerInfo,
            'Announcement' => $Announcement
        ];
    }

}