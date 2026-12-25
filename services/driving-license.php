<?php
/**
 * API.IR WordPress SDK
 * استعلام گواهینامه رانندگی جدید
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_driving_license')) {
    /**
     * استعلام اعتبار گواهینامه رانندگی (نسخه جدید)
     *
     * @param string $national_code کد ملی یا شناسه ملی
     * @param string $mobile        شماره موبایل با قالب 09120001111
     * @param int    $timeout       مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array نتیجه در $result['data']، مثل $result['data']['licenses']
     */
    function apiir_driving_license($national_code, $mobile, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/DrivingLicense', [
            'nationalCode' => (string)$national_code,
            'mobile'       => (string)$mobile,
        ], $timeout);
    }
}
