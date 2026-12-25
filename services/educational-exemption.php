<?php
/**
 * API.IR WordPress SDK
 * استعلام معافیت تحصیلی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_educational_exemption')) {
    /**
     * استعلام وضعیت معافیت تحصیلی و تاریخ شروع و پایان آن
     *
     * @param string $national_code کد ملی
     * @param int    $timeout       مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array نتیجه در $result['data']، مثل $result['data']['requestStatusDescription']
     */
    function apiir_educational_exemption($national_code, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/EducationalExemption', [
            'nationalCode' => (string)$national_code,
        ], $timeout);
    }
}
