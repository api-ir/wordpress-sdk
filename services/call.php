<?php
/**
 * API.IR WordPress SDK
 * وب سرویس تماس تلفنی
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_call')) {
    /**
     * برقراری تماس تلفنی و پخش پیام صوتی برای فهرستی از شماره‌ها
     *
     * @param string $voice_id شناسه فایل صوتی
     * @param array  $numbers  فهرست شماره‌های موبایل یا تلفن ثابت
     * @param int    $timeout  مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array مقدار $result['data'] برابر true یعنی تماس ثبت شد
     */
    function apiir_call($voice_id, $numbers, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/Call', [
            'voiceID' => (string)$voice_id,
            'numbers' => $numbers,
        ], $timeout);
    }
}
