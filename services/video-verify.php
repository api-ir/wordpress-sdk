<?php
/**
 * API.IR WordPress SDK
 * احراز ویدئویی بایومتریک
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_video_verify')) {
    /**
     * احراز هویت بایومتریک ویدئویی با تطبیق چهره، زنده‌سنجی و گفتار
     *
     * @param string   $national_code      کد ملی
     * @param string   $birth_date         تاریخ تولد شمسی با قالب 1370/1/1
     * @param string   $serial_number      سریال پشت کارت ملی یا کد رهگیری رسید آن؛ دست‌کم ۵ نویسه
     * @param string   $video_base64       ویدئوی سلفی با قالب Base64، حداکثر ۵ مگابایت
     * @param string   $speech_text        متنی که کاربر هنگام ضبط ویدئو می‌خواند؛ دست‌کم ۱۰ نویسه
     * @param int|null $matching_threshold حد آستانه‌ی تطبیق چهره
     * @param int|null $liveness_threshold حد آستانه‌ی زنده‌سنجی
     * @param int|null $speech_threshold   حد آستانه‌ی تطبیق گفتار
     * @param int      $timeout            مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array نتیجه در $result['data']، مثل $result['data']['isPassed']
     */
    function apiir_video_verify($national_code, $birth_date, $serial_number, $video_base64, $speech_text, $matching_threshold = null, $liveness_threshold = null, $speech_threshold = null, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/VideoVerify', [
            'nationalCode'      => (string)$national_code,
            'birthDate'         => (string)$birth_date,
            'serialNumber'      => (string)$serial_number,
            'videoBase64'       => (string)$video_base64,
            'speechText'        => (string)$speech_text,
            'matchingThreshold' => $matching_threshold === null ? null : (int)$matching_threshold,
            'livenessThreshold' => $liveness_threshold === null ? null : (int)$liveness_threshold,
            'speechThreshold'   => $speech_threshold === null ? null : (int)$speech_threshold,
        ], $timeout);
    }
}
