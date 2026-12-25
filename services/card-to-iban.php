<?php
/**
 * API.IR WordPress SDK
 * سرویس تبدیل کارت به شبا
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_card_to_iban')) {
    /**
     * دریافت مشخصات شبای یک کارت بانکی
     *
     * @param string $card_number شماره کارت بانکی ۱۶ رقمی
     * @param int    $timeout     مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array نتیجه در $result['data']، مثل $result['data']['iban']
     */
    function apiir_card_to_iban($card_number, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/CardToIban', [
            'cardNumber' => (string)$card_number,
        ], $timeout);
    }
}
