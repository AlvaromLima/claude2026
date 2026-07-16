<?php
/**
 * password_compat
 * Compatibilidade password_hash para PHP 5.3 / 5.4
 */

if (!function_exists('password_hash')) {

function password_hash($password, $algo, array $options = array()) {

    $cost = isset($options['cost']) ? $options['cost'] : 10;

    $salt = substr(strtr(base64_encode(openssl_random_pseudo_bytes(16)), '+', '.'), 0, 22);

    $hash = crypt($password, sprintf('$2y$%02d$', $cost) . $salt);

    return $hash;
}

function password_verify($password, $hash) {

    return crypt($password, $hash) === $hash;
}

}