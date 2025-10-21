window.addEventListener('load', async () => {

    // Modern dapp browsers...
    if (window.ethereum) {
        window.web3 = new Web3(ethereum); //window.web3 把web3設為全域變數
        try {
            // Request account access if needed
            await ethereum.enable();
            // Acccounts now exposed
            web3.eth.sendTransaction({/* ... */});
        } catch (error) {
            // User denied account access...
        }
    }
    // Legacy dapp browsers...
    else if (window.web3) {
        window.web3 = new Web3(web3.currentProvider);

        web3.eth.sendTransaction({/* ... */});

    }
    // Non-dapp browsers...
    else {
        console.log('Non-Ethereum browser detected. You should consider trying MetaMask!');
    }
});

$(document).ready(function () {

//  var web3 = require("web3");
//  console.dir(web3.version); 0.2 , web3 => Proxy


    // $("#btn_sendCoin").hide();
    function toHex(s) {
        var hex = '';
        for (var i = 0; i < s.length; i++) {
            hex += '' + s.charCodeAt(i).toString(16);
        }
        return `0x${hex}`;
    }


    App = {

        web3Provider: null,
        contracts: {},
        aData: {},
        account: '',
        web3_0: 'b',

        init: function () {

            var FcsTokenInstance;
// alert("hi");
            /*******
             var account = web3.eth.accounts[0];
             var accountInterval = setInterval(function() {
      if (web3.eth.accounts[0] !== account) {
        App.account  = web3.eth.accounts[0];
        console.log( "account" );
        console.dir( App.account );
        $("#accountAddress").html("錢包號: " + account);
        // updateInterface();
      }
    }, 100);
             ******/


            /*****
             // Load account data
             web3.eth.getCoinbase(function(err, account) {
      if (err === null) {
        App.account = account;
        $("#accountAddress").html("錢包號: " + account);
      }
    });
             *****/


            return App.initWeb3();
        },

        initWeb3: function () {

            if (typeof web3 !== 'undefined') { // 檢查有沒有metamask套件 （不是檢查有無登入）
                // /web3 init jeff 2019
                // If a web3 instance is already provided by Meta Mask.
                // App.web3Provider = web3.eth.defaultAccount//old

                App.web3Provider = web3.currentProvider;//new
                web3 = new Web3(web3.currentProvider);

                console.log('==================LOOK==================');
                console.log(web3);

                console.log("new web3");

            } else {
                console.log("localhost")
                // Specify default instance if no web3 instance provided
                // App.web3Provider = new Web3.providers.HttpProvider('http://45.76.165.134:8546');
                // var ethereumUri = "https://ropsten.infura.io/v3/355a5c47df7d4c2ba45a63fe6e271562";

                var ethereumUri = "https://mainnet.infura.io/v3/355a5c47df7d4c2ba45a63fe6e271562";

                App.web3Provider = new Web3.providers.HttpProvider(ethereumUri);

                // App.web3Provider = new Web3.providers.HttpProvider('http://127.0.0.1:7545');
                web3 = new Web3(App.web3Provider);

            }


            return App.initContract();
        },

        initContract: function () {

            $.getJSON("../fc_coin/json_up/GtstToken.json", function (FcsToken) {
                //console.log(FcsToken)
                // Instantiate a new truffle contract from the artifact

                App.contracts.FcsToken = TruffleContract(FcsToken);
                // Connect provider to interact with contract
                App.contracts.FcsToken.setProvider(App.web3Provider);

                var accountInterval = setInterval(function () {
                    //web3_0


                    if (App.web3_0 !== App.account) {
                        console.log("======= TIME =======");
                        console.log(App.web3_0);
                        console.log(App.account);


                        App.account = App.web3_0;
                        //App.handleDonate();
                        $("#donate").click();


                    }
                }, 100);
                $("#donate").click();


                // console.log( "==== cx debug =====" );
                // var test = web3.utils.toHex("transfer");
                // console.dir(test);
                // console.log( "==== cx debug END =====" );


            });


            return App.bindEvents();
        },

        bindEvents: function () {

            $(document).on('click', '#donate', App.handleDonate);
            // $(document).on('click', '#show', App.handleShow);

            $(document).on('click', '#btn_generateSign', App.fnGenerateSign);
            $(document).on('click', '#btn_sendCoin', App.fnSendCoin);
            $(document).on('click', '.btn_delegatedTransfer', App.fnDelegatedTransfer);
            $(document).on('click', '.btn_estimateGas', App.fnEstimateGas);

            // $(document).on('click' , '#btn_phone' , App.fnPhoneGenerateSign );


            console.dir(web3.version);
            setTimeout(App.fnUpdataWeb3AccountClock, 1000);


            // var accountInterval = setInterval(function() {
            // 	      //web3_0


            // 		  if ( App.web3_0 !== App.account) {
            // 		      console.log("======= TIME =======");
            //     	      console.log(  App.web3_0 );
            //     	      console.log( App.account );


            // 			 App.account = App.web3_0 ;
            // 			 //App.handleDonate();
            // 			 $("#donate").click();


            // 		  }
            // 	  }, 100);
            //     $("#donate").click();

            // });


        },

        fnUpdataWeb3AccountClock: function () {
            const promise = new Promise(function (resolve, reject) {
                // 成功時
                //   resolve(value)
                //   // 失敗時
                //   reject(reason)
                try {
                    web3.eth.getAccounts(function (error, accounts) {
                        resolve(accounts[0])
                    });
                } catch (err) {
                    reject("bad")
                }


            });

            promise.then(function (value) {
                // on fulfillment(已實現時)
                App.web3_0 = value;
                //   console.dir(App.web3_0);
                setTimeout(App.fnUpdataWeb3AccountClock, 1000);
            }, function (reason) {
                // on rejection(已拒絕時)
                setTimeout(App.fnUpdataWeb3AccountClock, 1000);
            })


        },
        /*****
         fnPhoneGenerateSign:function(adopters, account) {
      //建立交易 建立簽名 建立訂單

      App.aData = {};
    //   App.aData['addr1'] =  "";
      App.aData['addr1'] =  App.account;
      App.aData['amount'] = $("#send_amount").val();
      App.aData['addr2'] =  $("#send_addr").val();
      // $("#btn_generateSign").hide();


      $.ajax({
        type: "POST",
        //async為false -> 同步
        //async為true  -> 非同步
        async: false,
        dataType: "text",
        url: "create_phone.php",
        // contentType: 'application/json; charset=UTF-8',
        data: App.aData,
        success: function (msg) {
            var obj = $.parseJSON( msg );
            $("#info").html("申請完成 phone");



            console.dir( obj );
            App.aData['fee'] = obj.fee;
            App.aData['nonce'] = obj.nonce;
            App.aData['id'] = obj.id;
            App.aData['paykey'] = obj.paykey;
            //signData

            // paykey
            // console.log(msg);
            //do something
            },
        error: function(){
                //your code here
                 console.log("E3");
        }

        });



        console.log("A2");




        console.dir( App.aData );
        var receiver = App.aData['addr2'];//收款者
        var amount = App.aData['amount'];
        var fee = App.aData['fee'];
        var nonce = App.aData['nonce'];

        let FcsTokenInstance




          console.log(" ====== cxcxcxcxcxcx1 ====== ");
          // console.dir( FcsTokenInstance );

          // var sABI = App.contracts.FcsToken.transferPreSignedHashing(token, receiver, amount, fee, nonce).encodeABI();

          // console.dir(App.contracts.FcsToken);


          // return "";





        App.contracts.FcsToken.deployed().then(function (instance) {
          console.log("A3");

          FcsTokenInstance = instance





          // ======= 建立訂單 web3
          const token = FcsTokenInstance.address.toString();


          return "";
          // return FcsTokenInstance.transferPreSignedHashing(token, receiver, amount, fee, nonce);

        }).then(function (hash) {
            console.log("A4");

            console.log("[A4-1]hash:"+hash);


            return "";//除錯模式 cx

            //web3.personal.sign
            web3.eth.sign(App.aData['addr1'], hash, function(error, signature) {
            // web3.personal.sign(App.aData['addr1'], hash, function(error, signature) {
                    console.log("A5");
                    if (!error) {
                       App.aData['signature'] = signature;
                       App.aData['hash'] = hash;
                       console.log("hash:"+hash);
                       console.log("Signature:"+signature);
                       console.dir( App.aData );
                        console.log("A6");



                        return "";//除錯模式


                          $.ajax({
                            type: "POST",
                            async: false,
                            dataType: "text",
                            url: "update_order.php",
                            data: App.aData,
                            success: function (msg) {
                                console.log("A7");
                                var obj = $.parseJSON( msg );

                                // $("#btn_sendCoin").show();

                                $("#info").html("訂單建立OK");
                                console.dir( obj );


                                },
                            error: function(){
                                    //your code here
                                     console.log("E7");
                            }

                            });



                    } else {
                        console.log("E5");
                       console.log(error);
                    }

                  });

        });



  },
         *****/

        fnGenerateSign: function (adopters, account) {
            //建立交易 建立簽名 建立訂單

            App.aData = {};
            //   App.aData['addr1'] =  "";
            App.aData['addr1'] = App.account;
            App.aData['amount'] = $("#send_amount").val();
            App.aData['addr2'] = $("#send_addr").val();
            $("#btn_generateSign").hide();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                //async為false -> 同步
                //async為true  -> 非同步
                async: false,
                dataType: "text",
                // url: "create_order.php",
                url: "/user/trade/createOrder",
                // contentType: 'application/json; charset=UTF-8',
                data: App.aData,
                success: function (msg) {
                    var obj = $.parseJSON(msg);

                    if (obj.result == false) {
                        var valMsg = '';

                        Object.values(obj.msg).forEach(val => {
                            valMsg += val + '．';
                        })
                        $("#info").html(valMsg);
                    } else {
                        $("#info").html("申請完成");
                        console.dir(obj);

                        App.aData['fee'] = obj.fee;
                        App.aData['nonce'] = obj.nonce;
                        App.aData['id'] = obj.id;
                        App.aData['paykey'] = obj.paykey;
                    }

                    // paykey
                    // console.log(msg);
                    //do something
                },
                error: function () {
                    //your code here
                    console.log("E3");
                }

            });


            console.log("A2");

            console.dir(App.aData);
            var receiver = App.aData['addr2'];//收款者
            var amount = App.aData['amount'];
            var fee = App.aData['fee'];
            var nonce = App.aData['nonce'];

            let FcsTokenInstance

            App.contracts.FcsToken.deployed().then(function (instance) {
                console.log("A3");

                FcsTokenInstance = instance
                // ======= 建立訂單 web3
                const token = FcsTokenInstance.address.toString()
                // return FcsTokenInstance.transferPreSignedHashing(token, receiver, amount, fee, nonce);
                return FcsTokenInstance.transferPreSignedHashing2(token, receiver, amount, fee, nonce);


            }).then(function (hash) {
                console.log("A4");

                // return "";//除錯模式 cx


                //改 web0.2
                // var app_call = "coolwallet://?from="+App.account+"&data="+_data+"&raw="+_raw+"&action=signMessage&callback="+encoded_url+"&apiKey=&source=JOYSO&t="+timestamp;

                console.log("[cx]hash:" + hash);
                console.log("[cx]addr1:" + App.aData['addr1']);
                /******/

                // web3.personal.sign
                // web3.personal_sign(fromAddress, hexEncodedUtf8Message)
                // var data = toHex('i am a string');
                // return ;
                web3.currentProvider.sendAsync(
                    {id: 1, method: 'personal_sign', params: [hash, App.aData['addr1']]},
                    function (error, result) {
                        let signature = result.result;
                        console.log(" currentProvider.sendAsync signature: ");
                        console.dir(signature);
                        // dispatch(exchange.authenticate(sig, user))

                        // });

                        // return '';//除錯模式 cx


                        // web3.eth.sign(App.aData['addr1'], hash, function(error, signature) {
                        // web3.personal.sign(App.aData['addr1'], hash, function(error, signature) {
                        console.log("A5");
                        if (!error) {
                            App.aData['signature'] = signature;
                            App.aData['hash'] = hash;
                            console.log("hash:" + hash);
                            console.log("Signature:" + signature);
                            console.dir(App.aData);
                            console.log("A6");


                            $.ajax({
                                type: "POST",
                                async: false,
                                dataType: "text",
                                // url: "../fc_coin/update_order.php",
                                url: "/user/trade/updateOrder",
                                data: App.aData,
                                success: function (msg) {
                                    console.log("A7");
                                    console.log(msg);
                                    var obj = $.parseJSON(msg);

                                    // $("#btn_sendCoin").show();

                                    $("#info").html("訂單建立OK");
                                    console.dir(obj);


                                    var textAlert = '已與' + receiver + '交易金額' + amount;

                                    swal.fire({
                                        title: '交易完成',
                                        text: textAlert,
                                        type: 'success',
                                        showCancelButton: false,
                                        confirmButtonColor: '#3085d6',
                                        confirmButtonText: 'ＯＫ',
                                        confirmButtonClass: 'btn btn-success',
                                        buttonsStyling: false
                                    }).then(function () {
                                        location.reload();
                                    })

                                },
                                error: function () {
                                    //your code here
                                    console.log("E7");
                                }

                            });


                        } else {
                            console.log("E5");
                            console.log(error);
                        }

                    });

                /******/

            });


        },

        fnSendCoin: function (adopters, account) {

            var self = this;


            //轉賬
            //    const receiver = document.getElementById('receiver').value.toString()
            //     const amount = parseInt(document.getElementById('amount').value)
            //  const fee = parseInt(document.getElementById('fee').value)
            //  const nonce = parseInt("12345")
            //  const signature = document.getElementById('signature').value.toString()
            console.log("====== fnSendCoin =====");
            console.dir(App.aData);
            var receiver = App.aData['addr2'];//收款者
            var amount = App.aData['amount'];
            var fee = App.aData['fee'];
            var nonce = App.aData['nonce'];
            var signature = App.aData['signature'];
            var account_1 = App.aData['addr1'];

            // this.setStatus('Initiating transaction... (please wait)')
            $("#info").html("交易處理中.....");


            // const amount = parseInt(document.getElementById('amount').value)
            // const receiver = document.getElementById('receiver').value

            // this.setStatus('Initiating transaction... (please wait)')

            let FcsTokenInstance
            App.contracts.FcsToken.deployed().then(function (instance) {
                FcsTokenInstance = instance
                return FcsTokenInstance.transfer(receiver, amount, {from: account_1})
            }).then(function () {
                $("#info").html("交易完成");
                // self.refreshBalance()
                $("#donate").click();

                App.refreshEther();
            }).catch(function (e) {
                console.log(e)
                $("#info").html("交易錯誤");
                // self.setStatus('Error sending coin; see log.')
            })

            /*
                let FcsTokenInstance
                App.contracts.FcsToken.deployed().then(function (instance) {
                  FcsTokenInstance = instance
                  return FcsTokenInstance.transferPreSigned(signature,receiver,amount,fee,nonce, { from: account_1 })
                }).then(function () {
                //   self.setStatus('Transaction complete!')
                  $("#info").html("交易完成");

                //   self.refreshBalance();
                  $("#donate").click();

                  self.refreshEther();

                }).catch(function (e) {
                  console.log(e)
                    //   self.setStatus('Error sending coin; see log.')
                    $("#info").html("交易錯誤");
                });
                */


        },
        fnEstimateGas: function () {

            var act = $(this).attr("act");
            var obj = $.parseJSON(act);
            console.dir(obj);
            // console.dir( obj['addr2'] );
            console.log("NOW錢包:" + App.account);

            var account = App.account;
            // var account = obj['addr1'];
            var receiver = obj['addr2'];
            var amount = obj['amount'];
            var fee = obj['fee'];
            var nonce = obj['nonce'];
            var signature = obj['signature'];

            App.contracts.FcsToken.deployed().then(function (instance) {

                FcsTokenInstance = instance;
                //web3.eth.
                let estimatedGas = FcsTokenInstance.sign.estimateGas(
                    'transferPreSigned',
                    signature,
                    receiver,
                    amount,
                    fee,
                    nonce,
                    {from: account});

                console.log("estimatedGas:" + estimatedGas);
                // return FcsTokenInstance.transferPreSigned(signature,receiver,amount,fee,nonce, { from: account });

            }).then(function () {


            });

        },
        fnDelegatedTransfer: function (adopters, account) {
            //委託服務費eth
            var self = this;

            var act = $(this).attr("act");
            var obj = $.parseJSON(act);
            console.dir(obj);
            // console.dir( obj['addr2'] );
            console.log("NOW錢包:" + App.account);

            var account = App.account;
            // var account = obj['addr1'];
            var receiver = obj['addr2'];
            var amount = obj['amount'];
            var fee = obj['fee'];
            var nonce = obj['nonce'];
            var signature = obj['signature'];
            $("#info").html("交易進行中....");
            // this.setStatus('Initiating transaction... (please wait)')

            // let FcsTokenInstance
            let FcsTokenInstance
            // App.contracts.FcsToken.deployed().then(function (instance) {
            App.contracts.FcsToken.deployed().then(function (instance) {
                FcsTokenInstance = instance
                return FcsTokenInstance.transferPreSigned(signature, receiver, amount, fee, nonce, {from: account})
            }).then(function () {

                $("#info").html("交易完成");

                $.ajax({
                    type: "POST",
                    async: false,
                    dataType: "text",
                    url: "update_order_ok.php",
                    data: obj,
                    success: function (msg) {
                        console.log("A7");
                        var obj = $.parseJSON(msg);
                        // $("#btn_sendCoin").show();

                        $("#info").html("OKOK");
                        console.dir(obj);
                        window.location.reload();

                    },
                    error: function () {
                        //your code here
                        console.log("E7");
                    }

                });
                //   self.setStatus('Transaction complete!')
                //   self.refreshBalance()
                App.refreshEther()
            }).catch(function (e) {
                console.log(e)
                $("#info").html("交易錯誤");
                $.ajax({
                    type: "POST",
                    async: false,
                    dataType: "text",
                    url: "update_order_bad.php",
                    data: obj,
                    success: function (msg) {
                        console.log("A8");
                        var obj = $.parseJSON(msg);
                        // $("#btn_sendCoin").show();

                        // $("#info").html("OKOK");
                        console.dir(obj);
                        window.location.reload();

                    },
                    error: function () {
                        //your code here
                        console.log("E8");
                    }

                });
                //   self.setStatus('Error sending coin; see log.')
            });


        },
        refreshEther: function () {
            try {

                console.log("==== refreshEther ====");
                var account = App.account;
                console.log("a:" + account)
                var bal = web3.eth.getBalance(account, function (err, balance) {
                    if (!err) {
                        var balance = web3.fromWei(balance, 'ether').toFixed(18);
                        $("#accounTethers").html("eth:" + balance);
                        //    const ethersElement = document.getElementById('ethers')
                        //      ethersElement.innerHTML = balance
                        //
                        // console.dir(balance);
                    } else {
                        console("error refreshEther");
                    }
                });

            } catch (e) {
                console.log("try:759");
                console.dir(e);
            }

        },
        handleShow: function (adopters, account) {

            var FcsTokenInstance;
            web3.eth.getAccounts(function (error, accounts) {
                if (error) {
                    console.log(error);
                }
                var account = accounts[0];

                App.contracts.FcsToken.deployed().then(function (instance) {
                    FcsTokenInstance = instance;
                    return FcsTokenInstance.getSelfValue.call();

                }).then(function (result) {
                    console.log(web3.fromWei(result.toNumber(), 'ether'))

                    $("#accountBalance").html("Account Balance: " + web3.fromWei(result.toNumber(), 'ether') + " eth");
                }).catch(function (err) {
                    console.log(err.message);
                });


            });

        },
        handleDonate: function (event) {
            event.preventDefault();
            var FcsTokenInstance;

            web3.eth.getAccounts(function (error, accounts) {
                if (error) {
                    console.log(error);
                }

                //   console.log('==================LOOK==================');
                // console.dir(account)
                var account = accounts[0];

                App.account = account;
                // alert(account);

                $("#accountAddress").html("錢包號: " + account);

                vm.pay_account = account;

                App.contracts.FcsToken.deployed().then(function (instance) {

                    FcsTokenInstance = instance;
                    // balanceOf contract.balanceOf(web3.eth.coinbase);

                    return FcsTokenInstance.balanceOf.call(account);

                }).then(function (result) {
                    //BigNumber
                    // var bn = BigNumber(0);
                    // bn.c = vd.c;

                    // console.dir(  bn.c );
                    console.dir(result.toNumber());
                    // console.dir(  BigNumber( vd ) );
                    $("#accountBalance").html("餘額(分): " + result.toNumber() + " GTST");


                    App.refreshEther();


                    return 1;
                    // return vd;
                    // return FcsTokenInstance.donate("paul", {from: account, value: web3.toWei(0.1, 'ether'), gas: 300000});

                });
                /**
                 }).catch(function(err) {
        console.log(err.message);
      });
                 **/


            });


        }


    };

// $(function() {

    // $(window).on('load', function(){
    App.init();
    // });

    // $(window).load(function() {
    //   App.init();
    // });
});
