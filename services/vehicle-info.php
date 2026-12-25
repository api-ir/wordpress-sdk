<?php
/**
 * API.IR WordPress SDK
 * احراز مالکیت و مشخصات و مدل خودرو
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_vehicle_info')) {
    /**
     * استعلام مدل، سیستم، کاربری و رنگ خودرو با کد یک‌بارمصرف مالک
     *
     * @param string $national_code کد ملی
     * @param string $otp_code      کد یک‌بارمصرفی که VehicleInfoOtp برای مالک فرستاده است
     * @param int    $timeout       مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array نتیجه در $result['data']، مثل $result['data']['model']
     */
    function apiir_vehicle_info($national_code, $otp_code, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/VehicleInfo', [
            'nationalCode' => (string)$national_code,
            'otpCode'      => (string)$otp_code,
        ], $timeout);
    }
}
