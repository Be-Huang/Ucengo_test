<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use Log;

class SendSms implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    
    protected $data;
    
     /**
     * 任務在多久的時間內允許執行的最大秒數
     *
     * @var int
     */
    public $timeout = 900;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($Data)
    {
        $this->data = $Data;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        
        $ch = curl_init();
        
        $ServiceURL = 'http://139.59.115.174:8018/api/KotSMS/SMS?projectId=QAZ230916WPK001&services=6&template=FlyPaySMS';
        
        $HashIV = '52jnkgtpf1uksj0zfky';
        
        $arParameters = [];
        $arParameters['MerchantID'] = 'G5Q6UQV5I2051ECCXNSLE4CUTEW';
        $arParameters['phone'] = (string)$this->data['phone'];
        $arParameters['projectId'] = 'QAZ230916WPK001';
        $arParameters['services'] = (string)6;
        $arParameters['template'] = 'FlyPaySMS';
        $arParameters['content'] = "【FlyPay】您的驗證碼為：". (string)$this->data['code'] ."，請於5分鐘內輸入進行驗證，逾期失效，驗證碼務必保密!";
        
        $CheckValue = $this->generate($arParameters,$HashIV);
        
        $arParameters['checkValue'] = $CheckValue;
        
        unset($arParameters['projectId']);
        unset($arParameters['services']);
        unset($arParameters['template']);

        if (FALSE === $ch) {
            throw new Exception('curl failed to initialize');
        }
        
        curl_setopt($ch, CURLOPT_URL, $ServiceURL);
        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, TRUE);
        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($arParameters));
        $rs = curl_exec($ch);
        
        if (FALSE === $rs) {
            //throw new Exception(curl_error($ch), curl_errno($ch));
            echo 'Curl error: ' . curl_error($ch);
        }

        curl_close($ch);

        return $rs;
    }
    
    /**
     * Get the tags that should be assigned to the job.
     *
     * @return array
     */
    public function generate($arParameters = array(),$HashIV = ''){

        ksort($arParameters);

        $sMacValue = '' ;
        
        if(isset($arParameters))
        {   
            unset($arParameters['checkValue']);
            
            // 組合字串
            $sMacValue = 'HashIV=' . $HashIV ;  
            foreach($arParameters as $key => $value)
            {
                $sMacValue .= '&' . $key . '=' . $value ;
            }
            // Log::info(print_r($sMacValue,1));
            // 轉成小寫
            $sMacValue = strtolower($sMacValue);        

            $sMacValue = hash('sha256', $sMacValue);
            
            
        }
        
        return $sMacValue ;
    }


}
