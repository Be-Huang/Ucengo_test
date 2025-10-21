function sendMessage() {
    const jsonData = {
        "domain": window.location.host,
        "name": true,
        "mobile": true,
        "address": true,
        "email": true,
        "birthday": true,
        "message": true,
        "message_text": "login_kyc"
    };
                
    const userAgent = navigator.userAgent;

    // 判斷是否為 iOS 系統
    if (/iPad|iPhone|iPod/.test(userAgent) && !window.MSStream) {
        // 傳遞數據到 WKWebView
        if (window.webkit && window.webkit.messageHandlers && window.webkit.messageHandlers.bsAuth) {
            window.webkit.messageHandlers.bsAuth.postMessage(jsonData);
        } else {
            console.log("WKWebView bridge 未啟用");
            alert('登入失敗');
        }
    }
            
    // 判斷是否為 Android 系統
    if (/android/i.test(userAgent)) {
        // 使用 window.Android 介面呼叫 postMessage()
        if (window.Android && typeof window.Android.bsAuth === 'function') {
            window.Android.bsAuth(JSON.stringify(jsonData));
        } else {
            console.log("Android bridge 未啟用");
            alert('登入失敗');
            
        }
    }
}

// 供 Android 端呼叫，更新 Token 顯示
function setToken(token) {
    
    // document.getElementById("tokenDisplay").innerText = "Token: " + token;
    // alert(token);
    getkyc(token);
}

function getkyc(token){
    // alert(window.loginUrl);
    try{
        axios.post(window.loginUrl, {
        }, {
            headers: {
                'Blife-Token': token,
            }
        })
        .then(function(response) {
            console.log(response.data);
                    
            if (response.data.status) {
                login(response.data.data);
            }else{
                alert('登入失敗');
            }
        }).catch(function(e) {
            console.log(e);
            alert('登入失敗');
        });
    }catch(e){
        console.log(e);
        alert('登入失敗');
    }
}
            
function login(data){
                
    try {
        // 發送登入請求
        axios.post(window.authUrl, {
            data: data,
            chain: window.chain,
            addr: $('#wallet_addr').val()
        }, {
            // 確保發送請求時攜帶 cookies
            withCredentials: true  // 攜帶 session cookie
        }).then(function(response) {
            // alert(JSON.stringify(response.data));
    
            if (response.data.status) {
                // 登入成功後重新載入頁面
                window.location.reload();
                alert('登入成功！');
            }
        }).catch(function(e) {
            console.log(e);
            alert('登入失敗');
        });
    } catch (e) {
        console.log(e);
        alert('登入失敗');
    }

}