<?php

declare(strict_types=1);
/**
 * This file is part of Marketing PHP SDK.
 *
 * @link     https://github.com/westng/oceanengine-sdk-php
 * @document https://github.com/westng/oceanengine-sdk-php
 * @contact  westng
 * @license  https://github.com/westng/oceanengine-sdk-php/blob/main/LICENSE
 */
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($path === '/open_api/2/ebp/advertiser/task/download/') {
    header('Content-Type: application/octet-stream');
    echo "fixture-download\x00\xff";
    return;
}

$file = $_FILES['image_file'] ?? null;
header('Content-Type: application/json');
echo json_encode([
    'code' => 0,
    'method' => $_SERVER['REQUEST_METHOD'],
    'path' => $path,
    'content_type' => $_SERVER['CONTENT_TYPE'] ?? '',
    'token' => $_SERVER['HTTP_ACCESS_TOKEN'] ?? null,
    'fields' => $_POST,
    'file' => $file !== null && $file['error'] === UPLOAD_ERR_OK ? [
        'name' => $file['name'],
        'type' => $file['type'],
        'sha256' => hash_file('sha256', $file['tmp_name']),
    ] : null,
], JSON_THROW_ON_ERROR);
