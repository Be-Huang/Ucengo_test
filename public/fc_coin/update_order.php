<?php

require_once("./Medoo.php");

use Medoo\Medoo;


// echo "<pre>";print_r($_POST);exit();



// $database = new Medoo([
//     'database_type' => 'mysql',
//     'database_name' => 'eth',
//     'server' => 'localhost',
//     'username' => 'eth',
//     'password' => 's4z2YZyzMEPdSsSi'
// ]);

$database = new Medoo([
    'database_type' => 'mysql',
    'database_name' => 'meta',
    'server' => '178.128.88.251:3306',
    'username' => 'meta',
    'password' => 'P8REdZHPdRNSjXZs'
]);






// $datas = $database->select("orders", "*");
$count = $database->count("orders");
// echo $count;
// exit();


/*
    [addr1] => 0x2d9b84f9faba24097d513ce166c0a93e802b8072
    [amount] => 10
    [addr2] => 0x9658aabda822e40AB0566c62Dfa366F4aAF77c1D
    [fee] => 5
    [nonce] => 0
    [signature] => 0x55e3043b45deebc13a33dd4b24154adbcbc02e9cb9de743740abac1c629e229e020a45a57fe51f918dbe5599fa14ab0b5177927161d3672c8c8d4282665620b71c
    [hash] => 0x1fbab6c4dd6af671cd324da06adb9186af05d9a8636c23e0323290f5244310fc
)
*/



$aData = array();
$aData['id'] = $_POST['id'];
$aData['hash'] = $_POST['hash'];
$aData['signature'] = $_POST['signature'];
$aData['type'] =  "3";// 交易中
$aData['type_str'] =  "交易中";// 交易中



//signature





$data = $database->update("orders", $aData
, [
	"id" => (int)$aData['id']
]);



//

/// 原本停止區域
$datas = $database->select("orders", "*",	[ "id" => (int)$aData['id'] ])[0];

// echo "<pre>";print_r( $datas );
/*
    [id] => 74
    [name] => order_74
    [paykey] => 20181126173435_74
    [hash] => 0x398c18574a4c620c7f537761acc1a9be39f1cd259a049796b60bab8fd02afa28
    [nonce] => 74
    [signature] => 0x39362ee2f712bfe585293b5dfb11f10926effa4b1020cc4874cf720fd4204f0322492b60189b9b2aa81195097958e0027c0b8c9c15c430195c5b756d0f2076be1b
    [addr1] => 0xa94bde460244733696df3aee39f796a1b7b0def8
    [addr2] => 0x07e273646Ce31119d52424dAE1eE800241ADdbCA
    [addr3] =>
    [amount] => 100
    [fee] => 5
    [fee_eth] =>
    [create_time] => 2018-11-26 17:34:35
    [check_time] =>
    [type] => 3
    [type_str] => 交易中
    [logs] =>
*/

// exit();



/*****
合约地址
var tokenAddr  = "0x389a458ea03a9fd39e036cba6a86366627774b4c";

// 代付帳號
var nowWAddr = "a94bdE460244733696dF3aEE39f796A1B7b0dEF8";//0
var nowWPrivatekey ="1bfa4068123469854c46d701bd72cf8699deba9451ade39ef3bf32981b210684";//0

var signature ="0x0cc5ae8781897b1aac90ac2253d4d90ff5a00dbbbdd00ac73d30349b0213a7b307cbba73e78ee9ac9c43f60a357bea79903857ed51e8075af9d977d0bc2c5d8c1b";
var receiver ="0x07e273646Ce31119d52424dAE1eE800241ADdbCA";//addr2
var amount =200;
var fee =5;
var database_nonce =78;
*******/

//========= 建立訂單 post
$url = "http://139.180.145.237:3000/api/sendTX";

$params = json_encode(
    array(
    // 'tokenAddr' => "0x7b141909fa5a6479425364e5f5cbf39257eeab9e",//TOKEN

    'tokenAddr' => "0xbfaFbFEd999933CA9F0a15f4c8519c3E564cDB03",//fc2 token

    // 'nowWAddr' => '99dE1a3c2C572017DdaAF7Fc104De4eDFE1f7083',//代付者
    // 'nowWPrivatekey' =>  'daaa5957dab87202d3d74a4012e4bebcbf662a701a2b9e37e6e5c51e48a0f42d',// 代付者密鑰

    'nowWAddr' => 'beDDc074473eFCE7e478aa6a693f566D78A9900f',//代付者 0xbeDDc074473eFCE7e478aa6a693f566D78A9900f
    'nowWPrivatekey' =>  'F9E76E927FFC8DBEB8D4DA3BD9BF6CCC131CA88E77EB7732FFAD1018E4C79283',// 代付者密鑰


    //交易資訊
    'signature' =>$datas['signature'],
    "receiver" => $datas['addr2'],
    "amount" => $datas['amount'],
    "fee" => $datas['fee'],
    "nonce" => $datas['nonce'],

    )
);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Content-Type: application/json',
    'Content-Length: ' . strlen($params)
));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_BINARYTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
curl_setopt($ch, CURLOPT_POSTFIELDS, $params);

$res = curl_exec($ch);


// echo "<pre>";print_r($res);




$aData = array();
$aData['id'] = $_POST['id'];


$jsonD = json_decode( $res ,true );
if( $jsonD['type'] == "1" ){
    //OK
    $aData['type'] =  "1";// 交易中
    $aData['type_str'] =  "交易完成";// 交易中
    $aData['data'] =  $jsonD;// 交易中

}else{
    //bad
    $aData['type'] =  "4";// 交易中
    $aData['type_str'] =  "交易失敗";// 交易中

}



$data = $database->update("orders", $aData
, [
	"id" => (int)$aData['id']
]);


 echo json_encode( $aData );

exit();

$database->insert("orders", [
    "name" => "test",
    "paykey" => "xxxxx",
    "addr1" => "xxxxx",
    "addr2" => "xxxxx",
    "addr3" => "",
    "amount" => "xxxxx",
    "fee" => "xxxxx",
    "fee_eth" => "xxxxx",
    "create_time" => "xxxxx",
    "check_time" => "xxxxx",
    "type" => "xxxxx",
    "type_str" => "xxxxx"
]);




