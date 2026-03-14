<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/helpers.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => false, 'error' => 'This endpoint is CLI-only for security.']);
    exit;
}

try {
    $providerId = (int) (db()->query('SELECT id FROM providers WHERE is_default = 1 LIMIT 1')->fetchColumn() ?: 0);
    if ($providerId <= 0) {
        fwrite(STDERR, "No default provider configured.\n");
        exit(1);
    }

    $result = syncServicesFromProvider($providerId);
    if (!$result['ok']) {
        fwrite(STDERR, 'Sync failed: ' . $result['error'] . "\n");
        exit(1);
    }

    fwrite(
        STDOUT,
        sprintf(
            "Sync complete. Processed: %d | Inserted: %d | Updated: %d | Margin: +%d%%\n",
            $result['processed'],
            $result['inserted'],
            $result['updated'],
            (int) round(SERVICE_PROFIT_MARGIN * 100)
        )
    );
    exit(0);
} catch (Throwable $e) {
    fwrite(STDERR, 'Sync failed: ' . $e->getMessage() . "\n");
    exit(1);
}
