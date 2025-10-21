document.addEventListener('DOMContentLoaded', async () => {
    // 聲明全局變量
    let tronWeb;
    let userAccount;
    let accountInterval;
    
    let userWalletAddress = '';

    // USDT 合約地址
    const USDT_CONTRACT_ADDRESS = document.getElementById("tron_usdt_contract").value;

    // 初始化 TronWeb
    async function initTronWeb() {
        
        tronWeb = window.tronWeb;
        
        if (tronWeb && tronWeb.defaultAddress.base58) {
            userWalletAddress = tronWeb.defaultAddress.base58;
            
            vm.from = userWalletAddress;
            $('#wallet_addr').val(userWalletAddress);
            clearInterval();
            accountInterval = setInterval(function () {
                // 確保在連接後獲取帳戶資訊
                getAccountAndBalance();
            }, 1000);
        }
        
    }

    // 獲取帳戶資訊和餘額
    async function getAccountAndBalance() {
        if (!tronWeb || !tronWeb.defaultAddress.base58) {
            console.error('TronLink 尚未連接');
            clearInterval(accountInterval);
            return;
        }

        try {
            // 獲取 TRX 餘額
            const trxBalance = await tronWeb.trx.getBalance(tronWeb.defaultAddress.base58);
            console.log(`帳戶 ${tronWeb.defaultAddress.base58} 的 TRX 餘額: ${trxBalance}`);

            // 獲取 USDT 餘額
            const usdtBalance = await getTRC20Balance(USDT_CONTRACT_ADDRESS, tronWeb.defaultAddress.base58);
            console.log(`帳戶 ${tronWeb.defaultAddress.base58} 的 USDT 餘額: ${usdtBalance}`);
            vm.balance = usdtBalance;
            clearInterval(accountInterval);
            
            // vm.getData();
        } catch (error) {
            console.error('獲取帳戶餘額時發生錯誤', error);
        }
    }

    // 獲取 TRC20 代幣餘額
    async function getTRC20Balance(contractAddress, account) {
        const contract = await tronWeb.contract().at(contractAddress);
        try {
            const balance = await contract.balanceOf(account).call();
            // TRC20 代幣的餘額通常以最小單位返回，這裡假設 USDT 的最小單位是 6 位小數
            return tronWeb.toDecimal(balance) / 1e6;
        } catch (error) {
            console.error('獲取 TRC20 代幣餘額時發生錯誤', error);
            return 0;
        }
    }
    
    // 發送 USDT 交易
    async function sendUSDTTransaction() {
        
        if (tronWeb && tronWeb.request) {
            await tronWeb.request({ method: 'tron_requestAccounts' });
        } else {
            console.log('請確保 TronLink 錢包已安裝並解鎖');
        }
        
        let receiver = vm.to;  // 獲取收款地址
        let amount = parseFloat(vm.price_total).toFixed(6);  // 獲取發送金額
    
        try {
            
            if (window.tronWeb && window.tronWeb.defaultAddress.base58) {
                console.log('TronLink 已連線');
            } else {
                alert('請先連結您的 TronLink 錢包');
                return;
            }
            
            // 獲取 TRC20 合約實例
            const contract = await tronWeb.contract().at(USDT_CONTRACT_ADDRESS);
            
            //20250516 NEW
            const _from = tronWeb.defaultAddress.base58;
            const unsignedTxn = await tronWeb.transactionBuilder.triggerSmartContract(
                USDT_CONTRACT_ADDRESS,
                'transfer(address,uint256)',
                {},
                // { feeLimit: 1000000, callValue: 0, expiration: expiration}, // 在這裡設置 expiration
                [
                    { type: 'address', value: receiver },
                    { type: 'uint256', value: tronWeb.toSun(amount) }
                ],
                _from
            );
            console.log("unsignedTxn:", unsignedTxn);
                
            const extendExpirationObj =  await tronWeb.transactionBuilder.extendExpiration(unsignedTxn.transaction, 1800);
        
            console.log("extendExpirationObj:", extendExpirationObj);
                
            // 簽名交易
            const signedTxn = await tronWeb.trx.sign(extendExpirationObj);
            console.log("Signed transaction:", signedTxn);
            // transferData(JSON.stringify(unsignedTxn.transaction));
            // showMessage(JSON.stringify(extendExpirationObj), true);
                
            // 廣播交易
            const broadcast = await tronWeb.trx.sendRawTransaction(signedTxn);
            console.log("Broadcast result:", broadcast);
            // alert(JSON.stringify(broadcast));
            const data = JSON.parse(JSON.stringify(broadcast));
            if (data['txid'] && data['txid'] != '') {
                // showMessage(`USDT 轉賬成功`, true);
                // showMessage(`USDT 轉賬成功` + JSON.stringify(broadcast), true);
                
                const data = JSON.parse(JSON.stringify(broadcast));
                console.log(data['txid']);
                // alert(data['txid']);
                vm.setOrder(data['txid']);
                console.log("Broadcast result:", broadcast);
            } else {
                // showMessage(`USDT 轉賬失敗: ${broadcast.message}`, false);
                console.error("Broadcast error:", broadcast);
                // alert(JSON.stringify(broadcast));
            }
    
            // 確保金額正確轉換為最小單位 (Sun)
            // const amountInSun = tronWeb.toSun(amount);
            // console.log('金額轉換為 Sun：', amountInSun);
            
            // console.log('合約載入成功:', contract);
            // console.log('發送者地址:', tronWeb.defaultAddress.base58);
    
            // // 構建交易
            // const tx = await contract.transfer(receiver, amountInSun).send();
            
            // 簽名交易
            // console.log('已簽名交易:', tx);
            // alert(tx);
    
            // vm.setOrder(tx);
            
        } catch (error) {
            alert(error);
            console.error('發送交易時發生錯誤:', error);
        }
        
    }

    // 初始化 TronWeb
    setTimeout(function(){
        initTronWeb();
    }, 1000);
    
    $(document).on('click', '#sendUSDTTransaction', sendUSDTTransaction);
});
