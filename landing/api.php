<?php
declare(strict_types=1);

const API_URL = 'https://sendmelead.com/api/v3/lead/add';
const API_TOKEN = '3dede3bd8f2c5bb88189d6f9fa440340';
const OFFER_ID = '9f3ed64c-44f7-4608-ad95-41d805db5ccf';

header('Content-Type: application/json; charset=UTF-8');
date_default_timezone_set('Etc/GMT-3');

function field(string $key): string
{
    return trim(strip_tags((string)($_POST[$key] ?? '')));
}

$name = field('name');
$phone = field('phone');

if ($name === '' || $phone === '') {
    http_response_code(422);
    echo json_encode(
        ['status' => 'error', 'message' => 'Name and phone are required.'],
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );
    exit;
}

$payload = [
    'offerId' => OFFER_ID,
    'ip' => (string)($_SERVER['REMOTE_ADDR'] ?? ''),
    'name' => $name,
    'phone' => $phone,
    'clickid' => field('sub1'),
    'utm_medium' => field('sub2'),
    'utm_term' => $name,
    'utm_content' => $phone,
];

$jsonPayload = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

$responseRaw = @file_get_contents(API_URL, false, stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => [
            'Content-Type: application/json',
            'Content-Length: ' . strlen((string)$jsonPayload),
            'X-Token: ' . API_TOKEN,
        ],
        'content' => (string)$jsonPayload,
        'timeout' => 15,
        'ignore_errors' => true,
    ],
]));

if ($responseRaw === false) {
    $responseRaw = json_encode(['status' => 'error', 'message' => 'Lead API is unavailable right now.']);
}

$response = json_decode((string)$responseRaw, true);
if (!is_array($response)) {
    // Keep frontend flow stable even when partner API returns plain text.
    $response = [
        'status' => 'raw',
        'message' => 'Unexpected API response format.',
        'raw' => (string)$responseRaw,
    ];
}

$log = PHP_EOL . 'LEAD' . PHP_EOL;
$log .= date('F j, Y, H:i:s') . PHP_EOL;
foreach ($payload as $key => $value) {
    $log .= "{$key}: {$value}" . PHP_EOL;
}
$log .= 'response: ' . json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;
file_put_contents('lead.txt', $log, FILE_APPEND);

echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
