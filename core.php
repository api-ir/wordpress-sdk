<?php
/**
 * API.IR WordPress SDK
 * هسته؛ تنها فایلی که درخواست HTTP ارسال می‌کند
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/config.php';

// پیام پیش‌فرض خطا پیش از دریافت پاسخ سرور
if (!defined('APIIR_DEFAULT_MESSAGE')) {
    define('APIIR_DEFAULT_MESSAGE', 'درخواست ناموفق بود.');
}

if (!function_exists('apiir_request')) {
    /**
     * ارسال درخواست POST به وب‌سرویس‌های api.ir؛ امضا و خروجی این تابع ثابت می‌ماند
     *
     * @param string $url     آدرس کامل و ثابت سرویس
     * @param array  $data    بدنه‌ی درخواست
     * @param int    $timeout مقدار Timeout به ثانیه
     * @return array success / code / message / data
     */
    function apiir_request($url, array $data = [], $timeout = APIIR_TIMEOUT)
    {
        // ۱) نمونه‌ی خروجی — قبل از try ساخته می‌شود و در هر شرایطی همین برگردانده می‌شود
        $result = apiir_error(APIIR_DEFAULT_MESSAGE);

        try {
            // ۲) ارتباط با سرور
            // پارامترهای بدون مقدار حذف می‌شوند؛ (object) باعث می‌شود بدنه‌ی خالی {} باشد نه []
            $fields = array_filter($data, static function ($value) {
                return $value !== null;
            });
            // تابع wp_json_encode در صورت شکست استثنا نمی‌دهد و false برمی‌گرداند
            $body = wp_json_encode((object)$fields, JSON_UNESCAPED_UNICODE);
            if ($body === false) {
                throw new RuntimeException('بدنه‌ی درخواست به JSON تبدیل نشد.');
            }

            $reply = wp_remote_post($url, [
                'timeout'   => $timeout,
                'sslverify' => APIIR_SSL_VERIFY,
                'headers'   => [
                    'Accept'        => 'application/json',
                    'Content-Type'  => 'application/json',
                    'Authorization' => 'Bearer ' . APIIR_TOKEN,
                ],
                'body'      => $body,
            ]);

            // خطای اتصال → استثنا → catch
            if (is_wp_error($reply)) {
                throw new RuntimeException($reply->get_error_message());
            }
            $response = wp_remote_retrieve_body($reply);

            // پاسخ سرور، با هر کد HTTP، با همان نام و مقدار OpenAPI برمی‌گردد
            // JSON نامعتبر یا خارج از قالب → استثنا → catch
            $envelope = json_decode($response, true, 512, JSON_THROW_ON_ERROR);

            if (!is_array($envelope) || !array_key_exists('success', $envelope)) {
                throw new UnexpectedValueException('پاسخ سرور قالب استاندارد ندارد.');
            }

            // پر کردن result — آخرین دستور داخل try
            $result['success'] = $envelope['success'] === true;
            $result['code']    = (int)($envelope['code'] ?? 0);
            $result['message'] = $envelope['message'] ?? null;
            $result['data']    = $envelope['data'] ?? null;

        } catch (Throwable $e) {
            // ۳) هر خطایی (اتصال، Timeout، SSL، JSON نامعتبر) — فقط message پر می‌شود
            $result['message'] = $e->getMessage() !== '' ? $e->getMessage() : get_class($e);
        }

        // ۴) تنها نقطه‌ی بازگشت
        return $result;
    }
}

if (!function_exists('apiir_error')) {
    /**
     * ساخت خروجی خطا با همان ساختار پاسخ موفق
     *
     * @param string $message متن خطا
     * @param int    $code    کد خطا
     * @return array success / code / message / data
     */
    function apiir_error($message, $code = 0)
    {
        return [
            'success' => false,
            'code'    => $code,
            'message' => $message,
            'data'    => null,
        ];
    }
}
