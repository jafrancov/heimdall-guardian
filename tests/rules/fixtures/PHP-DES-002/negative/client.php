<?php
function client_data_safe($b64) {
    return unserialize(base64_decode($b64), ['allowed_classes' => false]);
}

function client_data_legacy($b64) {
    return unserialize(base64_decode($b64), array('allowed_classes' => false));
}

function client_data_json($b64) {
    return json_decode(base64_decode($b64), true);
}

function signed_payload($raw, $key) {
    $sig = hash_hmac('sha256', $raw, $key);
    return $sig;
}

function from_file() {
    return unserialize(file_get_contents(__DIR__ . '/cache.bin'));
}

function from_request_directly() {
    // Request superglobals are PHP-DES-001's business, not a parameter.
    return unserialize(base64_decode($_COOKIE['cart']));
}

function mixed_with_request($suffix) {
    // Direct request data in the call: reported by PHP-DES-001 only.
    return unserialize(base64_decode($_COOKIE['cart'] . $suffix));
}
