<?php
/**
 * API.IR WordPress SDK
 * استعلام اگهی های روزنامه رسمی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_company_newspapers')) {
    /**
     * استعلام آگهی‌های منتشرشده‌ی شرکت در روزنامه‌های رسمی
     *
     * @param string $national_id شناسه ملی شرکت
     * @param int    $timeout     مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array فهرست نتیجه در $result['data']
     */
    function apiir_company_newspapers($national_id, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/CompanyNewspapers', [
            'nationalID' => (string)$national_id,
        ], $timeout);
    }
}
