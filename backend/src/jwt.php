<?php
// jwt.php
function base64UrlEncode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function base64UrlDecode($data) {
    $remainder = strlen($data) % 4;
    if ($remainder) $data .= str_repeat('=', 4 - $remainder);
    return base64_decode(strtr($data, '-_', '+/'));
}

function create_jwt(array $payload, string $secret, int $expSeconds) {
    $header = ['alg' => 'HS256', 'typ' => 'JWT'];
    $payload['exp'] = time() + $expSeconds;
    $segments = [
        base64UrlEncode(json_encode($header)),
        base64UrlEncode(json_encode($payload))
    ];
    $signing_input = implode('.', $segments);
    $signature = hash_hmac('sha256', $signing_input, $secret, true);
    $segments[] = base64UrlEncode($signature);
    return implode('.', $segments);
}

function verify_jwt(string $jwt, string $secret) {
    $parts = explode('.', $jwt);
    if (count($parts) !== 3) return false;
    list($hdr64, $payload64, $sig64) = $parts;
    $header = json_decode(base64UrlDecode($hdr64), true);
    $payload = json_decode(base64UrlDecode($payload64), true);
    $signature = base64UrlDecode($sig64);
    $expected = hash_hmac('sha256', "$hdr64.$payload64", $secret, true);
    if (!hash_equals($expected, $signature)) return false;
    if (isset($payload['exp']) && time() > $payload['exp']) return false;
    return $payload; // devuelve payload si es válido
}
