<?php
/**
 * API.IR WordPress SDK
 * استعلام شخص حقوقی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_company_info')) {
    /**
     * استعلام اطلاعات ثبتی شخص حقوقی با شناسه ملی
     *
     * @param string $national_id شناسه ملی شرکت
     * @param int    $timeout     مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array نتیجه در $result['data']، مثل $result['data']['name']
     */
    function apiir_company_info($national_id, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/CompanyInfo', [
            'nationalID' => (string)$national_id,
        ], $timeout);
    }
}
