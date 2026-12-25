<?php
/**
 * API.IR WordPress SDK
 * سرویس رمز OTP دریافت مشخصات و مدل خودرو
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_vehicle_info_otp')) {
    /**
     * ارسال کد یک‌بارمصرف به مالک خودرو، پیش‌نیاز VehicleInfo
     *
     * @param string $national_code   کد ملی مالک خودرو
     * @param string $card_number     شماره بارکد پشت کارت خودرو
     * @param string $document_number شماره سند خودرو
     * @param int    $timeout         مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array نتیجه فقط با $result['success'] مشخص می‌شود
     */
    function apiir_vehicle_info_otp($national_code, $card_number, $document_number, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/VehicleInfoOtp', [
            'nationalCode'   => (string)$national_code,
            'cardNumber'     => (string)$card_number,
            'documentNumber' => (string)$document_number,
        ], $timeout);
    }
}
