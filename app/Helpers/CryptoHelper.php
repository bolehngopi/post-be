<?php

namespace App\Helpers;

class CryptoHelper
{
    /**
     * Encrypt the given data.
     *
     * @param mixed $data
     * @return string
     */
    public static function encrypt($data)
    {
        $key = base64_decode(str_replace('base64:', '', env('API_CRYPTO_KEY')));
        $iv = env('API_CRYPTO_IV');

        return base64_encode(
            openssl_encrypt(
                json_encode($data),
                'AES-256-CBC',
                $key,
                OPENSSL_RAW_DATA,
                $iv,
            )
        );
    }

    /**
     * Decrypt the given payload.
     *
     * @param string $payload
     * @return array|null
     */
    public static function decrypt($payload)
    {
        $key = base64_decode(str_replace('base64:', '', env('API_CRYPTO_KEY')));
        $iv = env('API_CRYPTO_IV');

        $decrypted = openssl_decrypt(
            base64_decode($payload),
            'AES-256-CBC',
            $key,
            OPENSSL_RAW_DATA,
            $iv
        );

        return json_decode($decrypted, true);
    }
}
