<?php

require_once("./Medoo.php");

use Medoo\Medoo;

$database = new Medoo([
    'database_type' => 'mysql',
    'database_name' => 'eth',
    'server' => 'localhost',
    'username' => 'eth',
    'password' => 's4z2YZyzMEPdSsSi'
]);

$datas = $database->select("orders", "*" , [ "ORDER" => ["id" => "DESC"] ]);


// $datas = $database->select("orders", "*" , [ "ORDER" => ["id" => "DESC"] ,"LIMIT" => 1]);


// $sql = $database->last();
// echo $sql ;
// echo "<pre>";print_r( $datas[0]['id']+1 );


/*
btn_delegatedTransfer
[id] => 23
            [name] => order_0
            [paykey] => 20181114183011_0
            [hash] => 0x1fbab6c4dd6af671cd324da06adb9186af05d9a8636c23e0323290f5244310fc
            [nonce] => 0
            [signature] => 0x55e3043b45deebc13a33dd4b24154adbcbc02e9cb9de743740abac1c629e229e020a45a57fe51f918dbe5599fa14ab0b5177927161d3672c8c8d4282665620b71c
            [addr1] => 0x2d9b84f9faba24097d513ce166c0a93e802b8072
            [addr2] => 0x9658aabda822e40AB0566c62Dfa366F4aAF77c1D
            [addr3] =>
            [amount] => 10
            [fee] => 5
            [fee_eth] =>
            [create_time] => 2018-11-14 18:30:11
            [check_time] =>
            [type] => 2
            [type_str] => 交易中
            [logs] =>
*/



?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DEMO List</title>
    <!-- Bootstrap -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>

    <div class="container" style="width: 80%;">

      <div class="row">
        <div class="col-lg-12">
          <h1 class="text-center">後臺-訂單管理</h1>

          <hr/>

           <button type="submit" id='donate' class="btn btn-primary" style="    display: none;"></button>
            <p id="accountAddress" class="text-center"></p>
            <p id="accountBalance" class="text-center"></p>
            <p id="accounTethers" class="text-center"></p>

            <hr/>


          <p id="info"></p>
          <hr/>
          <div id="content">


            <table class="table">
              <thead>
                <tr>
                  <th scope="col">#</th>
                  <th scope="col">單號</th>
                  <!--<th scope="col">號碼</th>-->
                  <th scope="col">金額</th>
                  <th scope="col">服務費</th>
                  <!--<th scope="col">服務費</th>-->
                  <th scope="col">時間</th>
                  <!--<th scope="col">狀態</th>-->

                  <th scope="col">狀態</th>
                  <th scope="col">功能</th>
                </tr>
              </thead>
              <tbody>
                <!-- tr>
                  <th scope="row">1</th>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>

                  <td>
                      <button>付款</button>
                      <button>失敗</button>
                  </td>
                </tr -->
<?php
/*
[id] => 23
 name] => order_0
 paykey] => 20181114183011_0
 hash] => 0x1fbab6c4dd6af671cd324da06adb9186af05d9a8636c23e0323290f5244310fc
 nonce] => 0
 signature] => 0x55e3043b45deebc
 addr1] => 0x2d9b84f9faba24097d513ce166c0a93e802b8072
 addr2] => 0x9658aabda822e40AB0566c62Dfa366F4aAF77c1D
 addr3] =>
 amount] => 10
 fee] => 5
 fee_eth] =>
 create_time] => 2018-11-14 18:30:11
 check_time] =>
 type] => 2
 type_str] => 交易中
 logs] =>
*/
    $index = 1;
    foreach($datas as $_data ){
        echo "<tr>";
        echo '<th scope="row">'.$index.'</th>';

        echo '<td>'.$_data['name'].'</td>';
        echo '<td>'.$_data['amount'].'</td>';
        echo '<td>'.$_data['fee'].'</td>';
        echo '<td>'.$_data['create_time'].'</td>';

        if( $_data['type'] == 1 ){
            $_data['type_str'] = "<font color=blue>" . $_data['type_str'] . "</font>";
        }else{
            $_data['type_str'] = "<font color=red>" . $_data['type_str'] . "</font>";
        }

        echo '<td>'.$_data['type_str'].'</td>';


        echo '<td>';

        if( $_data['type'] == 1 or  $_data['type'] == 4 ){

        }else{
            echo ' <button class="btn_delegatedTransfer" act=\''.json_encode($_data).'\'" >';
            echo '付款</button>';
            echo ' <button class="btn_estimateGas" act=\''.json_encode($_data).'\'" >';
            echo 'gas估算</button>';
        }



        echo '</td>';
        echo "</tr>";

        $index++;
    }




?>




              </tbody>
            </table>


          </div>
        </div>
      </div>


    </div>


    <script src="js/jquery.min.js"></script>
    <!-- Include all compiled plugins (below), or include individual files as needed -->
    <script src="js/bootstrap.min.js"></script>
    <!--<script src="./js/web3.min.js"></script>-->
    <script src="js/metamascara.js"></script>

    <script src="js/bignumber.min.js"></script>
    <script src="js/truffle-contract.js"></script>
    <script src="app.js?t=<?php echo time();?>"></script>

  </body>
</html>
