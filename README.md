
<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Ucengo - 虛擬貨幣購物商城

**Ucengo** 是一個使用虛擬貨幣進行購物的線上商城平台，支持用 **TRON TRC20-USDT** 穩定幣進行交易。平台的主要功能包括購物車、結帳系統、訂單查詢系統以及後台管理系統，旨在為用戶提供便捷的虛擬貨幣支付體驗。

## 功能特色

- **購物車**：用戶可以將商品加入購物車，管理購物清單。
- **結帳系統**：支持使用 **TRC20-USDT** 進行支付，實現穩定幣交易。
- **訂單查詢系統**：用戶可以查看和追蹤訂單狀態。
- **後台管理系統**：管理員可以進行商品管理、訂單管理、用戶管理等操作。

## Composer

此項目使用 Composer 來管理 PHP 依賴，以下是 composer.json 中的主要依賴庫：

- **Laravel 框架**："laravel/framework": "^11.9"

- **TRON API**："iexbase/tron-api": "^5.0"，用於與 TRON 網絡進行交互。

其他依賴：

- **Guzzle**："guzzlehttp/guzzle": "^7.2"，用於處理 HTTP 請求。

- **Web3p**："web3p/web3.php": "^0.3.2" 和 "web3p/ethereum-tx": "^0.4.3"，用於以太坊和 TRON 交易。

- **Laravel Sanctum**："laravel/sanctum": "^4.0"，用於 API 身份驗證。
