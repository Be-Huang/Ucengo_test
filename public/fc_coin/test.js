window.addEventListener('load', async () => {

    // Modern dapp browsers... 舊版dapp瀏覽器
    if (window.ethereum) {
        window.web3 = new Web3(ethereum); //window.web3 把web3設為全域變數
        console.log(window.web3)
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

            let token = ($('#coin_type').val() == 'GTST') ? 'GtstToken' : 'UsdtToken';

            $.getJSON("../fc_coin/json_up/" + token + ".json", function (GtstToken) {
                // console.dir(GtstToken)

                App.contracts.FcsToken = web3.eth.contract(GtstToken.abi).at(GtstToken.contractAddr);

                // console.log("------");
                // console.dir(App.contracts.FcsToken);
                // console.log("------");

                // App.contracts.FcsToken = TruffleContract(GtstToken);
                // // Connect provider to interact with contract
                // App.contracts.FcsToken.setProvider(App.web3Provider);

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


            return App.bindEvents();
        },

        bindEvents: function () {

            $(document).on('click', '#donate', App.handleDonate);
            $(document).on('click', '#btnTestTrade', App.testTrade);

            // $(document).on('click', '#btn_sendCoin', App.fnSendCoin);
            $(document).on('click', '.btn_delegatedTransfer', App.fnDelegatedTransfer);
            $(document).on('click', '.btn_estimateGas', App.fnEstimateGas);


            setTimeout(App.fnUpdataWeb3AccountClock, 1000);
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

        testTrade: function () {
            let getAddr = $('#get_addr').val();
            let coinType = $('#coin_type').val();

            if (coinType === 'ETH') {
                let amount = 0.000300435631665;

                let txnObject = {
                    from: App.account,
                    to: getAddr,
                    value: web3.toWei(amount, "ether")
                };

                web3.eth.sendTransaction(txnObject, function (error, result) {
                    if (error) {
                        alert(error)
                    } else {
                        alert(result) //Get transaction hash
                    }
                });
            } else {
                let amount = (coinType === 'GTST') ? 2 : 1;

                try{
                    App.contracts.FcsToken.transfer(getAddr, amount,  function (err, result) {

                        if (err) { // 簽名按取消
                            console.dir(err)
                        } else {
                        }
                        console.log('交易回傳')
                        console.dir(result)

                        alert(result);

                    });

                } catch (error) {
                    // reject(error);
                    alert(error);//debug
                }
            }

        },

        waitLoadEnd: function () {
            $('#trade-wait').hide();
            $('#trade-input').show();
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
                    $("#accountBalance").html("餘額(分): " + result.toNumber() + " " + (($('#coin_type').val() == 'ETH')? 'USDT' : $('#coin_type').val()) );

                    App.refreshEther();
                    return 1;
                });

            });
        }

    };

    App.init();
});
