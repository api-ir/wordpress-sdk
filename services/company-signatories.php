<?php
/**
 * API.IR WordPress SDK
 * استعلام صاحبین حق امضا شرکت‌ها
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_company_signatories')) {
    /**
     * فهرست صاحبان حق امضای شرکت طبق روزنامه رسمی
     *
     * @param string $national_id شناسه ملی شرکت
     * @param int    $timeout     مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array نتیجه در $result['data']، مثل $result['data']['title']
     */
    function apiir_company_signatories($national_id, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/CompanySignatories', [
            'nationalID' => (string)$national_id,
        ], $timeout);
    }
}
