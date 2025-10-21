<?php

require_once("./Medoo.php");

use Medoo\Medoo;


// echo "<pre>";print_r($_POST);

/*
    [addr1] => 0x2d9b84f9faba24097d513ce166c0a93e802b8072
    [amount] => 10
    [addr2] => abcdefg
*/


$database = new Medoo([
    'database_type' => 'mysql',
    'database_name' => 'eth',
    'server' => 'localhost',
    'username' => 'eth',
    'password' => 's4z2YZyzMEPdSsSi'
]);



/***
    "id" => 1
    "name" =>
    "paykey" =>
    "addr1" =>
    "addr2" =>
    "addr3" =>
    "amount" =>
    "fee" =>
    "fee_eth" =>
    "create_time" =>
    "check_time" =>
    "type" =>
    "type_str" =>
"logs" =>
***/



// $data = $database->select('orders', [
//     'user_name',
//     'email'
// ], [
//     'user_id' => 50
// ]);

/*
$num = $database->count("account", [
	"gender" => "female"
]);
*/
/*
, [
	"post.user_id" => 100,
	"ORDER" => ["post.post_id" => "DESC"],
	"LIMIT" => 50
]
*/
$datas = $database->select("orders", "*" , [ "ORDER" => ["id" => "DESC"] ,"LIMIT" => 1]);
$num = $datas[0]['id']+1;
// $num = $database->count("orders");
// echo $num;

$aData = array();
$aData['name'] = "order_" . $num;
$aData['paykey'] =  date("YmdHis"). "_" . $num;
$aData['nonce'] =  $num;
$aData['addr1'] =  $_POST['addr1']; //自己
$aData['amount'] =  $_POST['amount'];
$aData['addr2'] =  $_POST['addr2']; //轉出
$aData['fee'] =  "5";
$aData['create_time'] =  date("Y-m-d H:i:s");
$aData['type'] =  "2";// 交易中
$aData['type_str'] =  "訂單申請中";// 交易中

//signature


// echo "<pre>";print_r( $datas );



// ====== database 儲存資料 =======
$database->insert("orders",$aData);
$account_id = $database->id();
$aData['id']  = $account_id;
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




