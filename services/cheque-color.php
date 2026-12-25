<?php
/**
 * API.IR WordPress SDK
 * استعلام رنگ چک صیادی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_cheque_color')) {
    /**
     * استعلام رنگ چک صیادی برای سنجش ریسک معامله
     *
     * @param string $national_code کد ملی یا شناسه ملی
     * @param bool   $is_company    شخص حقوقی true و شخص حقیقی false
     * @param int    $timeout       مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array نتیجه در $result['data']، مثل $result['data']['chequeColor']
     */
    function apiir_cheque_color($national_code, $is_company, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/ChequeColor', [
            'nationalCode' => (string)$national_code,
            'isCompany'    => (bool)$is_company,
        ], $timeout);
    }
}
