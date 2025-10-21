document.addEventListener('DOMContentLoaded', async () => {
    // 聲明全局變量
    let web3;
    let userAccount;
    let accountInterval;

    // 初始化 Web3
    async function initWeb3() {
        if (window.ethereum) {
            // 使用 MetaMask (或任何支持 Ethereum 的 Dapp 瀏覽器)
            web3 = new Web3(window.ethereum);
            try {
                // 請求用戶授權
                await window.ethereum.request({ method: 'eth_requestAccounts' });
                console.log('MetaMask 已連接');
                
                accountInterval = setInterval(function () {
                    // 確保在連接後獲取帳戶資訊
                     getAccountAndBalance(); 
                }, 1000);
                
                
            } catch (error) {
                console.error('用戶拒絕連接 MetaMask', error);
                return;
            }
        } else if (window.web3) {
            // 舊版 Dapp 瀏覽器
            web3 = new Web3(window.web3.currentProvider);
            console.log('舊版 Dapp 瀏覽器 已連接');
            accountInterval = setInterval(function () {
                // 確保在連接後獲取帳戶資訊
                getAccountAndBalance(); 
            }, 1000);
        } else {
            console.log('未檢測到 Dapp 瀏覽器或 MetaMask');
            return;
        }

    }
    
    // 獲取帳戶地址和餘額
    async function getAccountAndBalance() {
        try {
            const accounts = await web3.eth.getAccounts();
            if (accounts.length > 0) {
                userAccount = accounts[0];
                console.log('帳戶地址:', userAccount);
                $('#wallet_addr').html(userAccount);
                vm.from = userAccount;
                // 嘗試獲取餘額
                let success = false;
                try {
                    const balance = await web3.eth.getBalance(userAccount);
                    console.log('餘額:', web3.utils.fromWei(balance, 'ether'), 'ETH');
                        
                    $('#balance').val(web3.utils.fromWei(balance, 'ether'));
                    const tokenBalance = getTokenBalance(userAccount);
                    // console.log(tokenBalance);
                    // console.log('代币余额:', web3.utils.fromWei(tokenBalance, 'ether'), 'TOKEN');
                    
                    clearInterval(accountInterval);
                } catch (error) {
                    console.error('獲取餘額失敗', error);
                }
            } else {
                console.log('未找到用戶帳戶');
            }
        } catch (error) {
            console.error('獲取帳戶或餘額失敗', error);
        }
    }
    
    // 獲取 ERC-20 代幣餘額
    async function getTokenBalance(account) {
        
        let token = (vm.selectCoin === 'GTST')? 'GtstToken' : 'UsdtToken_sepolia';
        
        try {
            const GtstToken = await new Promise((resolve, reject) => {
                $.getJSON("../../fc_coin/json_up/" + token + ".json", (data) => {
                    resolve(data);
                }).fail((jqXHR, textStatus, errorThrown) => {
                    reject(new Error('Failed to load JSON: ' + textStatus));
                });
            });
    
            // 創建合約實例
            const tokenContract = new web3.eth.Contract(GtstToken.abi, GtstToken.contractAddr);
    
            // 獲取餘額
            let balance = await tokenContract.methods.balanceOf(account).call();
            console.log(balance);
            if (vm.selectCoin == 'GTST') {
                balance = parseFloat(balance)/10000;
            } else {
                balance = parseFloat(balance)/1000000;
            }
            
            console.log('代幣餘額:', balance, token);
            
            return balance;
                    
        } catch (error) {
            console.error('獲取代幣餘額失敗', error);
            return '0';
        }
    }
    
    // async function sendTransaction() {
    //     let receiver = $("#send_addr").val();
    //     let amount = parseFloat($('#send_amount').val());
    
    //     if (vm.selectCoin === 'GTST') amount *= 10000; // 依據你的需求，將數量轉換為最小單位
    //     if (vm.selectCoin === 'USDT') amount *= 1000000; // 同上
    
    //     console.log(`Sending ${amount} of ${vm.selectCoin} to ${receiver}`);
    
    //     if (!web3.utils.isAddress(receiver)) {
    //         alert('無效的收款地址');
    //         return;
    //     }
    
    //     try {
    //         // 獲取代幣合約
    //         const token = (vm.selectCoin === 'GTST') ? 'GtstToken' : 'UsdtToken';
    //         const GtstToken = await new Promise((resolve, reject) => {
    //             $.getJSON(`../../fc_coin/json_up/${token}.json`, (data) => {
    //                 resolve(data);
    //             }).fail((jqXHR, textStatus, errorThrown) => {
    //                 reject(new Error('Failed to load JSON: ' + textStatus));
    //             });
    //         });
    
    //         const tokenContract = new web3.eth.Contract(GtstToken.abi, GtstToken.contractAddr);
            
    //         return new Promise(function (resolve, reject) {
    //                         // alert("p:" + receiver );
    //                         try {
    //                             // alert("Promise");
    //                             tokenContract.transfer(receiver, amount, function (err, result) {
    //                                 //alert(222)

    //                                 let is_ok = "";
    //                                 if (err) { // 簽名按取消
    //                                     // alert("err:" + JSON.stringify(err) );
                                        
    //                                     console.dir(err)

    //                                     Swal.fire({
    //                                         title: '交易失敗',
    //                                         text: '', //err,
    //                                         imageUrl: '',
    //                                         imageWidth: 200,
    //                                         imageHeight: 100,
    //                                     })

    //                                     is_ok = "bad"
    //                                 } else {
    //                                     tradeWork = true;
    //                                     is_ok = "ok"
    //                                 }

    //                                 // alert("收到回調 交易type:" + is_ok );

    //                                 console.log('交易回傳')
    //                                 console.dir(result)

    //                                 // alert(result);
    //                                 // alert('交易回傳');
    //                                 // alert(result.toString() );
    //                                 resolve(result);

    //                             });

    //                             // alert(333)

    //                         } catch (error) {
    //                             // reject(error);
    //                             // alert(error + " ,e:" + receiver )
    //                             console.log(error);//debug

    //                             Swal.fire({
    //                                 title: '交易失敗',
    //                                 text: '', //error,
    //                                 imageUrl: '',
    //                                 imageWidth: 200,
    //                                 imageHeight: 100,
    //                             })
    //                         }
    //                     });
    
    //         // // 準備轉帳
    //         // console.log('Starting transaction...');
            
    //         // console.log('發送交易:', {
    //         //         from: userAccount,
    //         //         to: receiver,
    //         //         value: amount.toString()
    //         //     });
                
    //         // const result =  tokenContract.methods.transfer(receiver, web3.utils.toBN(amount.toString())).send({ from: userAccount });
    //         // console.log('GOGOG');
    //         // // const transaction = await web3.eth.sendTransaction({
    //         // //     from: userAccount,
    //         // //     to: receiver,
    //         // //     value: amountInWei
    //         // // });
    
    //         // console.log('交易成功:', result);
    //         // Swal.fire({
    //         //     title: '交易成功',
    //         //     text: '交易成功',
    //         //     imageUrl: '',
    //         //     imageWidth: 200,
    //         //     imageHeight: 100,
    //         // });
    
    //         // // 重新獲取帳戶資訊和餘額
    //         // await getAccountAndBalance();
    //     } catch (error) {
    //         console.error('交易失敗', error);
    //         Swal.fire({
    //             title: '交易失敗',
    //             text: error.message,
    //             imageUrl: '',
    //             imageWidth: 200,
    //             imageHeight: 100,
    //         });
    //     }
    // }


    async function sendTransaction() {
        let receiver = vm.from;  // 獲取收款地址
        let amount = parseFloat(vm.info.price_review);  // 獲取發送金額
    
        // 根據選擇的代幣單位轉換金額
        if (vm.selectCoin === 'GTST') {
            amount *= 10000;  // 假設 GTST 代幣的最小單位是 1/10000 ETH
        }
        if (vm.selectCoin === 'USDT') {
            amount *= 1000000;  // 假設 USDT 代幣的最小單位是 1/1000000 ETH
        }
    
        // 將金額轉換為 Wei，這是以太坊的最小單位
        // const amountInBN = web3.utils.toWei(amount.toString(), 'ether');
    
        // console.log(`Amount to send (in Wei): ${amountInBN}`);
    
        // 檢查收款地址是否合法
        if (!web3.utils.isAddress(receiver)) {
            alert('无效的收款地址');
            return;
        }
        
        let token = (vm.selectCoin === 'GTST')? 'GtstToken' : 'UsdtToken_sepolia';
        
        try {
        // 加載代幣合約
        const GtstToken = await new Promise((resolve, reject) => {
            $.getJSON("../../fc_coin/json_up/" + token + ".json", (data) => {
                resolve(data);
            }).fail((jqXHR, textStatus, errorThrown) => {
                reject(new Error('Failed to load JSON: ' + textStatus));
            });
        });
        
        // 創建合約實例
        const tokenContract = new web3.eth.Contract(GtstToken.abi, GtstToken.contractAddr);
        
        const result = await tokenContract.methods.transfer(receiver, amount).send({ from: userAccount });

        // 交易成功
        console.log('交易成功:', result);
        Swal.fire({
            title: '交易成功',
            text: `交易成功: ${result.transactionHash}`,
            imageUrl: '',
            imageWidth: 200,
            imageHeight: 100,
        });

        // 重新获取账户信息和余额
        await getAccountAndBalance();
    } catch (error) {
        console.error('交易失敗', error);
        Swal.fire({
            title: '交易失敗',
            text: error.message,
            imageUrl: '',
            imageWidth: 200,
            imageHeight: 100,
        });
    }
        
        // try {
        //     GtstToken = await new Promise((resolve, reject) => {
        //         $.getJSON("../../fc_coin/json_up/" + token + ".json", (data) => {
        //             resolve(data);
        //         }).fail((jqXHR, textStatus, errorThrown) => {
        //             reject(new Error('Failed to load JSON: ' + textStatus));
        //         });
        //     });
        // } catch (error) {
        //     console.error('獲取代幣餘額失敗', error);
        //     return '0';
        // }

        // // 創建合約實例
        // let tokenContract = new web3.eth.Contract(GtstToken.abi, GtstToken.contractAddr);
    
        // return new Promise(function (resolve, reject) {
        //                     // alert("p:" + receiver );
        //                     try {
        //                         // alert("Promise");
        //                         tokenContract.transfer(receiver, amount, function (err, result) {
        //                             //alert(222)

        //                             let is_ok = "";
        //                             if (err) { // 簽名按取消
        //                                 // alert("err:" + JSON.stringify(err) );
        //                                 App.waitLoadEnd();
        //                                 console.dir(err)

        //                                 Swal.fire({
        //                                     title: '交易失敗',
        //                                     text: '', //err,
        //                                     imageUrl: '',
        //                                     imageWidth: 200,
        //                                     imageHeight: 100,
        //                                 })

        //                                 is_ok = "bad"
        //                             } else {
        //                                 tradeWork = true;
        //                                 is_ok = "ok"
        //                             }

        //                             // alert("收到回調 交易type:" + is_ok );

        //                             console.log('交易回傳')
        //                             console.dir(result)

        //                             // alert(result);
        //                             // alert('交易回傳');
        //                             // alert(result.toString() );
        //                             resolve(result);

        //                         });

        //                         // alert(333)

        //                     } catch (error) {
        //                         // reject(error);
        //                         // alert(error + " ,e:" + receiver )
        //                         console.log(error);//debug

        //                         Swal.fire({
        //                             title: '交易失敗',
        //                             text: '', //error,
        //                             imageUrl: '',
        //                             imageWidth: 200,
        //                             imageHeight: 100,
        //                         })
        //                     }
        //                 });
        // try {
        //     // 發送交易
        //     const transaction = await web3.eth.sendTransaction({
        //         from: userAccount,  // 發送方帳戶地址
        //         to: receiver,  // 收款方地址
        //         value: amount  // 交易金額（以 Wei 為單位）
        //     });
        //     console.log('交易成功:', transaction);
        //     alert('交易成功');
        //     // 重新獲取帳戶資訊和餘額
        //     await getAccountAndBalance();
        // } catch (error) {
        //     console.error('交易失敗', error);
        //     alert('交易失敗');
        // }
    }


    // 初始化 Web3
    initWeb3();
    
    $(document).on('click', '#sendUSDTTransaction', sendTransaction);
});


