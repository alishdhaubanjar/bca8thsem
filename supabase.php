<?php
if (!file_exists(__DIR__ . '/config.php')) {
    throw new Exception('Please copy config.sample.php to config.php and set your Supabase keys.');
}
require_once __DIR__ . '/config.php';

function supabase_request($method, $path, $body = null, $extra_headers = []) {
    $url = rtrim(SUPABASE_URL, '/') . '/rest/v1' . $path;
    $ch = curl_init($url);
    $headers = [
        'apikey: ' . SUPABASE_KEY,
        'Authorization: Bearer ' . SUPABASE_KEY,
        'Content-Type: application/json'
    ];
    foreach ($extra_headers as $h) $headers[] = $h;

    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    if ($body !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
    }

    $response = curl_exec($ch);
    $info = curl_getinfo($ch);
    $err = curl_error($ch);
    curl_close($ch);

    if ($err) {
        return ['error' => $err];
    }
    $decoded = json_decode($response, true);
    return ['status' => $info['http_code'], 'body' => $decoded, 'raw' => $response];
}

function supabase_get($table, $querystring = '') {
    $path = '/' . $table;
    if ($querystring) $path .= '?' . $querystring;
    return supabase_request('GET', $path);
}

function supabase_post($table, $data) {
    $path = '/' . $table;
    // Prefer returning created record(s)
    $extra = ['Prefer: return=representation'];
    return supabase_request('POST', $path, $data, $extra);
}

function supabase_patch($table, $querystring, $data) {
    $path = '/' . $table . '?' . $querystring;
    $extra = ['Prefer: return=representation'];
    return supabase_request('PATCH', $path, $data, $extra);
}

function supabase_delete($table, $querystring) {
    $path = '/' . $table . '?' . $querystring;
    return supabase_request('DELETE', $path);
}
