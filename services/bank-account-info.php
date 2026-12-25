<?php
/**
 * API.IR WordPress SDK
 * استعلام شبا با شماره حساب
 *
 * @package  APIIR
 * @version  1.0.0
 * @link     https://api.ir
 */

defined('ABSPATH') || exit;

require_once __DIR__ . '/../core.php';

if (!function_exists('apiir_bank_account_info')) {
    /**
     * استعلام شماره شبای متعلق به یک شماره حساب بانکی
     *
     * @param string      $account_number شماره حساب بانکی
     * @param string|null $bank_code      کد سه‌رقمی بانک؛ فهرست کدها در نکته آمده است
     * @param int         $timeout        مقدار Timeout به ثانیه؛ پیش‌فرض از تنظیم سراسری
     * @return array نتیجه در $result['data']، مثل $result['data']['iban']
     */
    function apiir_bank_account_info($account_number, $bank_code = null, $timeout = APIIR_TIMEOUT)
    {
        return apiir_request('https://s.api.ir/api/sw1/BankAccountInfo', [
            'accountNumber' => (string)$account_number,
            'bankCode'      => $bank_code === null ? null : (string)$bank_code,
        ], $timeout);
    }
}
