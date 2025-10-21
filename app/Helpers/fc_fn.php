<?php

/***
if(!function_exists('date_sort')){
    function date_sort($all_list){
        function cmp_ay( $ar1, $ar2 )
        {
            $la = strtotime($ar1['date']);
            $lb = strtotime($ar2['date']);
            //echo "$la:$lb <br />";
            
            
            if ($la<$lb)
                return -1;
            else if ($la>$lb)
                  return 1;
                  
            /*if ($ar1['type']<$ar2['type'])
                return -1;
            else if ($ar1['type']>$ar2['type'])
                // return 1;
            return 0;
        }
        
        return usort($all_list, 'cmp_ay');
    }
}
***/

if(!function_exists('toBase')){
    function toBase($num, $b=62) {
      $base='0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
      $r = $num  % $b ;
      $res = $base[$r];
      $q = floor($num/$b);
      while ($q) {
        $r = $q % $b;
        $q =floor($q/$b);
        $res = $base[$r].$res;
      }
      return $res;
    }
}

if(!function_exists('to10')){
    function to10( $num, $b=62) {
      $base='0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
      $limit = strlen($num);
      $res=strpos($base,$num[0]);
      for($i=1;$i<$limit;$i++) {
        $res = $b * $res + strpos($base,$num[$i]);
      }
      return $res;
    }
    
}

if(!function_exists('base64ToImage')){
    function base64ToImage($base64){
        $data = $base64;

        list($type, $data) = explode(';', $data);
        list(, $data)      = explode(',', $data);
        $data = base64_decode($data);
        
        return $data;
    }
}

if(!function_exists('base64ToImage2')){
    function base64ToImage2($image){
        // $image = $input['pay_image'];
        
        @list($type, $file_data) = explode(';', $image);
        @list(, $file_data) = explode(',', $file_data); 
        $origin_image = base64_decode($file_data);
        
        return $origin_image;
    }
}

if(!function_exists('JobListFn')){
    function JobListFn(){
        $jobs = [
            "公家機關",
            "律師、法務、代書、地政士事務所",
            "金融、財務、會計、稅務業",
            "醫療專業、護理業",
            "行銷、企劃、專案業",
            "不動產投資、買賣、租賃及經紀業",
            "服務業",
            "業務銷售",
            "國際貿易",
            "餐飲業",
            "旅遊、休閒業",
            "產品研發、製造業",
            "批發及零售業",
            "資訊軟體工程業",
            "運輸物流業",
            "交通運輸業",
            "營建業",
            "設計業",
            "傳播藝術業",
            "文字、傳媒工作業",
            "學術相關研究、教育業",
            "軍警消、保全業",
            "人力資源、人力外勞仲介",
            "博弈業",
            "數位貨幣業",
            "政治、宗教、慈善等財團或社團組織",
            "軍火設備相關業",
            "農林漁牧業",
            "學生",
            "家管、退休",
            "自由業",
            "其他"
        ];
    }
}