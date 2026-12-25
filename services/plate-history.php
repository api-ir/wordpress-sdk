<?php
/**
 * API.IR WordPress SDK
 * استعلام تاریخچه پلاک
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_plate_history')) {
    /**
     * تاریخچه‌ی پلاک، مدل خودرو و تاریخ نصب و فک
     *
     * @param string $national_code کد ملی
     * @param string $plate_number  پلاک خودرو
     * @param int    $timeout       مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array نتیجه در $result['data']، مثل $result['data']['plateHistory']
     */
    function apiir_plate_history($national_code, $plate_number, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/PlateHistory', [
            'nationalCode' => (string)$national_code,
            'plateNumber'  => (string)$plate_number,
        ], $timeout);
    }
}
