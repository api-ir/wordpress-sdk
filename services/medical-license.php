<?php
/**
 * API.IR WordPress SDK
 * استعلام اعتبار پروانه پزشکی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_medical_license')) {
    /**
     * استعلام اعتبار پروانه پزشکی
     *
     * @param string $medical_code کد پیگیری مجوز
     * @param int    $timeout      مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array نتیجه در $result['data']، مثل $result['data']['firstName']
     */
    function apiir_medical_license($medical_code, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/MedicalLicense', [
            'medicalCode' => (string)$medical_code,
        ], $timeout);
    }
}
