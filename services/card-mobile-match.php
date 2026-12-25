<?php
/**
 * API.IR WordPress SDK
 * تطبیق کارت بانکی با موبایل
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_card_mobile_match')) {
    /**
     * اطمینان از تعلق کارت بانکی به شماره موبایل مشتری
     *
     * @param string $mobile      شماره موبایل با قالب 09120001111
     * @param string $card_number شماره کارت بانکی ۱۶ رقمی
     * @param int    $timeout     مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array مقدار $result['data'] برابر true یعنی تطابق دارد
     */
    function apiir_card_mobile_match($mobile, $card_number, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/CardMobileMatch', [
            'mobile'     => (string)$mobile,
            'cardNumber' => (string)$card_number,
        ], $timeout);
    }
}
