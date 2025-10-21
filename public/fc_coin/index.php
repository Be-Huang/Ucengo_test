<?php

?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DEMO</title>
    <!-- Bootstrap -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
    <div class="container" style="width: 650px;">
      <div class="row">
        <div class="col-lg-12">
          <h1 class="text-center">功能</h1>

          <hr/>

          <p id="accountAddress" class="text-center"></p>

          <div id="content">
            <button type="submit" id='donate' class="btn btn-primary" style="display: none;"></button>
            <p id="accountBalance" class="text-center"></p>
            <p id="accounTethers" class="text-center"></p>

            <hr/>

            <h3>FCS轉賬</h3>

            <br/>
            <font color=red><p id="info"></p></font>
            <br/>
            金額(單位分):<input type="text" id="send_amount" value="100" />
            地址:<input type="text" id="send_addr" value="" />
            <br/><br/>
            <button type="submit" id='btn_generateSign' class="btn btn-primary">建立訂單</button>


            <!--<button type="submit" id='btn_phone' class="btn btn-primary">phone</button>-->

            <button type="submit" id='btn_sendCoin' class="btn btn-primary"  style="display: none;">手動付款(ETH手續費自付)</button>



            <hr/>


          </div>
        </div>
      </div>
    </div>

    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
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
