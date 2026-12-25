<?php
/**
 * API.IR WordPress SDK
 * تنظیمات؛ تنها فایلی که برای شروع کار باید ویرایش کنید
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

// این ثابت‌ها را می‌توانید در wp-config.php تعریف کنید تا با به‌روزرسانی SDK از بین نروند
// این SDK فقط سمت سرور اجرا می‌شود؛ کلید نباید به مرورگر برسد

// کلید خود را از پنل کاربری https://p.api.ir بسازید
if (!defined('APIIR_TOKEN')) {
    define('APIIR_TOKEN', 'YOUR_API_TOKEN');
}

// مقدار Timeout همه‌ی سرویس‌ها به ثانیه؛ در هر فراخوانی با آرگومان $timeout قابل تغییر است
if (!defined('APIIR_TIMEOUT')) {
    define('APIIR_TIMEOUT', 90);
}

// اعتبارسنجی SSL — فقط اگر سرور شما خطای گواهی می‌دهد این را false کنید.
// این تنظیم سراسری است و برای همه‌ی سرویس‌ها به‌صورت یکسان اعمال می‌شود.
if (!defined('APIIR_SSL_VERIFY')) {
    define('APIIR_SSL_VERIFY', true);
}

// آدرس سرویس ثابت است و در فایل‌های پوشه services تعریف شده است
