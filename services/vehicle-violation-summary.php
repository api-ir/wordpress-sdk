<?php
/**
 * API.IR WordPress SDK
 * وب سرویس استعلام جمعی خلافی خودرو
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_vehicle_violation_summary')) {
    /**
     * استعلام جمع خلافی‌های خودرو با شناسه قبض و پرداخت
     *
     * @param string $national_code کد ملی
     * @param string $mobile        شماره موبایل با قالب 09120001111
     * @param string $plate_number  پلاک خودرو
     * @param int    $timeout       مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array نتیجه در $result['data']، مثل $result['data']['warningPrice']
     */
    function apiir_vehicle_violation_summary($national_code, $mobile, $plate_number, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/VehicleViolationSummary', [
            'nationalCode' => (string)$national_code,
            'mobile'       => (string)$mobile,
            'plateNumber'  => (string)$plate_number,
        ], $timeout);
    }
}
