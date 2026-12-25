<?php
/**
 * API.IR WordPress SDK
 * استعلام نمره منفی گواهینامه
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_driving_score')) {
    /**
     * استعلام نمره منفی گواهینامه و اجازه‌ی رانندگی
     *
     * @param string $national_code  کد ملی
     * @param string $mobile         شماره موبایل با قالب 09120001111
     * @param string $license_number شماره گواهینامه
     * @param int    $timeout        مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array نتیجه در $result['data']، مثل $result['data']['licenseNumber']
     */
    function apiir_driving_score($national_code, $mobile, $license_number, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/DrivingScore', [
            'nationalCode'  => (string)$national_code,
            'mobile'        => (string)$mobile,
            'licenseNumber' => (string)$license_number,
        ], $timeout);
    }
}
