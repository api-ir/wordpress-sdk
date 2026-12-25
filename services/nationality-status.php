<?php
/**
 * API.IR WordPress SDK
 * استعلام وضعیت اتباع
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_nationality_status')) {
    /**
     * استعلام اعتبار کارت اتباع از مراجع انتظامی
     *
     * @param string $code      کد تبعه، متناسب با codeType
     * @param int    $code_type نوع کد؛ مقدارها در نکته آمده است
     * @param int    $timeout   مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array نتیجه در $result['data']، مثل $result['data']['firstName']
     */
    function apiir_nationality_status($code, $code_type, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/NationalityStatus', [
            'code'     => (string)$code,
            'codeType' => (int)$code_type,
        ], $timeout);
    }
}
