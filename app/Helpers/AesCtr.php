<?php

namespace App\Helpers;

class AesCtr
{
    public static function encrypt($plaintext, $key, $bits = 256)
    {
        $cipher = "aes-{$bits}-ctr";

        // genera IV sicuro
        $ivLength = openssl_cipher_iv_length($cipher);
        $iv = openssl_random_pseudo_bytes($ivLength);

        $ciphertext = openssl_encrypt(
            $plaintext,
            $cipher,
            $key,
            OPENSSL_RAW_DATA,
            $iv
        );

        // concateniamo IV + testo cifrato
        return $iv . $ciphertext;
    }

    public static function decrypt($ciphertext, $key, $bits = 256)
    {
        $cipher = "aes-{$bits}-ctr";

        $ivLength = openssl_cipher_iv_length($cipher);

        // estrai IV
        $iv = substr($ciphertext, 0, $ivLength);

        // estrai testo cifrato reale
        $realCiphertext = substr($ciphertext, $ivLength);

        return openssl_decrypt(
            $realCiphertext,
            $cipher,
            $key,
            OPENSSL_RAW_DATA,
            $iv
        );
    }
}
