window.addEventListener('load', async () => {

    // Modern dapp browsers... 舊版dapp瀏覽器
    if (window.ethereum) {
        window.web3 = new Web3(ethereum); //window.web3 把web3設為全域變數
        console.log(window.web3);
        try {
            // Request account access if needed
            await ethereum.enable();
            // Acccounts now exposed
            // web3.eth.sendTransaction({/* ... */});
        } catch (error) {
            // User denied account access...
        }
    }
    // Legacy dapp browsers... 舊版dapp瀏覽器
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

    App = {
        web3Provider: null,
        contracts: {},
        aData: {},
        account: '',
        web3_0: 'b',

        init: function () { // 載入執行

            var FcsTokenInstance;

            return App.initWeb3();
        },
        initWeb3: function () {

            if (typeof web3 !== 'undefined') { // 檢查有沒有metamask套件 （不是檢查有無登入）

                App.web3Provider = web3.currentProvider;//new
                web3 = new Web3(web3.currentProvider);

                console.log("有MetaMak插件");
                
                window.ethereum.request({ method: 'eth_requestAccounts' })
                .then(function (accounts) {
                    if (accounts.length > 0) {
                        console.log("用户地址:", accounts[0]);
                        App.account = accounts[0]; // 保存用户地址到 App.account
                    } else {
                        console.log("未找到用户账户");
                    }
                })
                .catch(function (err) {
                    console.error("无法获取账户信息", err);
                });
                
            } else {
                console.log("沒有MetaMak插件")

                var ethereumUri = "https://mainnet.infura.io/v3/355a5c47df7d4c2ba45a63fe6e271562";

                App.web3Provider = new Web3.providers.HttpProvider(ethereumUri);

                // App.web3Provider = new Web3.providers.HttpProvider('http://127.0.0.1:7545');
                web3 = new Web3(App.web3Provider);
            }

            return App.initContract();
        },

        initContract: function () {

            let token = (vm.selectCoin === 'GTST')? 'GtstToken' : 'UsdtToken';
// console.log(token);
            $.getJSON("../fc_coin/json_up/" + token + ".json", function (GtstToken) {
                console.dir(GtstToken)

                App.contracts.FcsToken = web3.eth.contract(GtstToken.abi).at(GtstToken.contractAddr);

                console.log("------");
                // console.dir(App.contracts.FcsToken);
                console.log("------");

                App.contracts.FcsToken = TruffleContract(GtstToken);
                // Connect provider to interact with contract
                App.contracts.FcsToken.setProvider(App.web3Provider);

                var accountInterval = setInterval(function () {

                    if (App.web3_0 !== App.account) {
                        console.log("======= initContract =======");
                        console.log('App.web3_0 => ' + App.web3_0);
                        console.log('App.account => ' + App.account);


                        App.account = App.web3_0;
                        $("#donate").click();
                    }
                }, 100);
                $("#donate").click();

            });

console.log(token);
            return App.bindEvents();
        },

        bindEvents: function () {

            $(document).on('click', '#donate', App.handleDonate);
            $(document).on('click', '#btnTrade', App.fnTrade);

            $(document).on('click', '#btn_generateSign', App.fnGenerateSign);
            $(document).on('click', '#btn_sendCoin', App.fnSendCoin);
            $(document).on('click', '.btn_delegatedTransfer', App.fnDelegatedTransfer);
            $(document).on('click', '.btn_estimateGas', App.fnEstimateGas);
            
            $(document).on('click', '#eth_test', App.fnETH_test);


            setTimeout(App.fnUpdataWeb3AccountClock, 1000);
        },
        
        fnETH_test: function()
        {
            console.log('触发 fnETH_test');
            
            if (App.account && App.account !== 'b') {
                console.log('当前账户地址:', App.account);
                
                let receiver = $("#send_addr").val();
                let amount = parseFloat($('#send_amount').val());
                if(amount <= 0) {
                    swal.fire(
                        '金額須為整數且大於0',
                        '',
                        'error'
                    )
                    App.waitLoadEnd();
                    return;
                }
                // if (!receiver) {
                //     swal.fire(
                //         '收款方地址不可為空',
                //         '',
                //         'error'
                //     )
                //     App.waitLoadEnd();
                //     return;
                // }

                try {
                    // let transactionHash = App.contracts.FcsToken.transfer($("#send_addr").val(), $('#send_amount').val(),  function (err, result) {
                    //
                    //     console.dir(err)
                    //     if (err) return;
                    //
                    //     $('#trade-wait').show();
                    //     $('#trade-input').hide();
                    //
                    //     console.log('交易回傳')
                    //     console.dir(result)
                    //     // var transactionHash = result;
                    //     return result;
                    //
                    //
                    //     // let transactionHash = await result;
                    //
                    // })
    
                    let tradeWork = false;
    
                    let transactionHash = new Promise(function (resolve, reject) {
                        App.contracts.FcsToken.transfer(receiver, $('#send_amount').val(), function (err, result) {
    
                            if (err) { // 簽名按取消
                                App.waitLoadEnd();
                                console.dir(err)
                            } else {
                                tradeWork = true;
                            }
    
                            // $('#trade-wait').show();
                            // $('#trade-input').hide();
    
                            console.log('交易回傳')
                            console.dir(result) // => transactionHash
                            // var transactionHash = result;
                            resolve(result);
                        })
                    });
    
                    console.log('tradeWork => ' + tradeWork)
    
                    transactionHash.then(function (transactionHash) {
                        console.log('result')
                        if (tradeWork) {
                            $("#donate").click();
    
                            $('#send_amount').val(0)
                            $("#send_addr").val('')
                            App.waitLoadEnd();
                            // vm.noticeResult(transactionHash);
    
                            // 查詢交易
                            // web3.eth.getTransaction(transactionHash, function (error, searchTrade) {
                            //     console.log('查詢交易結果')
                            //     console.dir(searchTrade)
                            // })
                        }
                    })
    
                    // $('#trade-wait').hide();
                    // $('#trade-input').show();
    
                } catch (error) {
                    console.error(error);
                    swal.fire(
                        '交易失敗',
                        '',
                        'error'
                    )
                }
                
            } else {
                console.log('账户地址未定义或地址不正确');
            }
        },

        // 每一秒監聽 web3 帳號更新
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

            promise.then(function (value) { // value => eth地址
                // on fulfillment(已實現時)
                App.web3_0 = value;
                //   console.dir(App.web3_0);
                setTimeout(App.fnUpdataWeb3AccountClock, 1000);
            }, function (reason) {
                // on rejection(已拒絕時)
                setTimeout(App.fnUpdataWeb3AccountClock, 1000);
            })


        },

        fnTrade: function () {
            let receiver = $("#send_addr").val();
            let amount = parseInt($('#send_amount').val());
            if(amount <= 0) {
                swal.fire(
                    '金額須為整數且大於0',
                    '',
                    'error'
                )
                App.waitLoadEnd();
                return;
            }
            if (!receiver) {
                swal.fire(
                    '收款方地址不可為空',
                    '',
                    'error'
                )
                App.waitLoadEnd();
                return;
            }

            try {
                // let transactionHash = App.contracts.FcsToken.transfer($("#send_addr").val(), $('#send_amount').val(),  function (err, result) {
                //
                //     console.dir(err)
                //     if (err) return;
                //
                //     $('#trade-wait').show();
                //     $('#trade-input').hide();
                //
                //     console.log('交易回傳')
                //     console.dir(result)
                //     // var transactionHash = result;
                //     return result;
                //
                //
                //     // let transactionHash = await result;
                //
                // })

                let tradeWork = false;

                let transactionHash = new Promise(function (resolve, reject) {
                    App.contracts.FcsToken.transfer(receiver, $('#send_amount').val(), function (err, result) {

                        if (err) { // 簽名按取消
                            App.waitLoadEnd();
                            console.dir(err)
                        } else {
                            tradeWork = true;
                        }

                        // $('#trade-wait').show();
                        // $('#trade-input').hide();

                        console.log('交易回傳')
                        console.dir(result) // => transactionHash
                        // var transactionHash = result;
                        resolve(result);
                    })
                });

                console.log('tradeWork => ' + tradeWork)

                transactionHash.then(function (transactionHash) {
                    console.log('result')
                    if (tradeWork) {
                        $("#donate").click();

                        $('#send_amount').val(0)
                        $("#send_addr").val('')
                        App.waitLoadEnd();
                        vm.noticeResult(transactionHash);

                        // 查詢交易
                        // web3.eth.getTransaction(transactionHash, function (error, searchTrade) {
                        //     console.log('查詢交易結果')
                        //     console.dir(searchTrade)
                        // })
                    }
                })

                // $('#trade-wait').hide();
                // $('#trade-input').show();

            } catch (error) {
                console.error(error);
                swal.fire(
                    '交易失敗',
                    '',
                    'error'
                )
            }

        },

        waitLoadEnd: function() {
            $('#trade-wait').hide();
            $('#trade-input').show();
        },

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
                        $("#accounTethers").html("eth: " + balance);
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

                var account = accounts[0];
                console.log('==================LOOK==================');
                console.dir(account)

                App.account = account;

                $("#accountAddress").html("錢包號: " + account);

                vm.pay_account = account;

                App.contracts.FcsToken.balanceOf.call(account, function (err, result) {
                    console.log("----- Callback -----");
                    console.dir(result)
                    $("#accountBalance").html("餘額(分): " + result.toNumber() + " " + vm.selectCoin);

                    App.refreshEther();
                    return 1;
                });

                // console.log("test:" + test);


                // console.log("----- FcsToken 1 -----");
                // App.contracts.FcsToken.deployed().then(function (instance) {
                //
                //     FcsTokenInstance = instance;
                //     console.log("----- FcsToken 2 -----");
                //     console.dir(FcsTokenInstance);
                //     // balanceOf contract.balanceOf(web3.eth.coinbase);
                //
                //     return FcsTokenInstance.balanceOf.call(account);
                //
                // }).then(function (result) {
                //     //BigNumber
                //     // var bn = BigNumber(0);
                //     // bn.c = vd.c;
                //
                //     // console.dir(  bn.c );
                //     console.dir(result.toNumber());
                //     // console.dir(  BigNumber( vd ) );
                //     $("#accountBalance").html("餘額(分): " + result.toNumber() + " GTST");
                //
                //
                //     App.refreshEther();
                //
                //     return 1;
                // });
            });
        }


    };

    App.init();


});
