<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

function currentUser(): ?array
{
    if (!isLoggedIn()) {
        return null;
    }

    $stmt = db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    return $user ?: null;
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        $_SESSION['flash_error'] = 'Please login first.';
        redirect('/login.php');
    }
}

function isAdmin(): bool
{
    return isset($_SESSION['is_admin']) && (int) $_SESSION['is_admin'] === 1;
}

function requireAdmin(): void
{
    if (!isAdmin()) {
        $_SESSION['flash_error'] = 'Unauthorized access.';
        redirect('/login.php');
    }
}

function flash(string $key): ?string
{
    if (!isset($_SESSION[$key])) {
        return null;
    }

    $value = $_SESSION[$key];
    unset($_SESSION[$key]);

    return $value;
}

function formatCurrency(float $amount): string
{
    return '$' . number_format($amount, 2);
}

function smmApiRequest(array $data): array
{
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => PROVIDER_API_URL,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query(array_merge(['key' => PROVIDER_API_KEY], $data)),
        CURLOPT_TIMEOUT => 30,
    ]);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    if ($response === false) {
        return ['error' => $error ?: 'API request failed'];
    }

    $decoded = json_decode($response, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        return ['error' => 'Invalid API response'];
    }

    return $decoded;
}

/**
 * Sync services from provider with upsert strategy.
 * Returns summary including inserted/updated/processed counters.
 *
 * @return array{ok:bool,processed:int,inserted:int,updated:int,error:?string}
 */
function syncServicesFromProvider(int $providerId): array
{
    $response = smmApiRequest(['action' => 'services']);
    if (isset($response['error'])) {
        return ['ok' => false, 'processed' => 0, 'inserted' => 0, 'updated' => 0, 'error' => (string) $response['error']];
    }

    if (!is_array($response)) {
        return ['ok' => false, 'processed' => 0, 'inserted' => 0, 'updated' => 0, 'error' => 'Invalid services payload'];
    }

    $pdo = db();
    $inserted = 0;
    $updated = 0;
    $processed = 0;

    $stmt = $pdo->prepare(
        'INSERT INTO services (
            provider_id,
            provider_service_id,
            name,
            category,
            provider_rate,
            price_per_1000,
            min_qty,
            max_qty,
            service_type,
            is_active
        ) VALUES (
            :provider_id,
            :provider_service_id,
            :name,
            :category,
            :provider_rate,
            :price_per_1000,
            :min_qty,
            :max_qty,
            :service_type,
            1
        )
        ON DUPLICATE KEY UPDATE
            name = VALUES(name),
            category = VALUES(category),
            provider_rate = VALUES(provider_rate),
            price_per_1000 = VALUES(price_per_1000),
            min_qty = VALUES(min_qty),
            max_qty = VALUES(max_qty),
            service_type = VALUES(service_type),
            is_active = 1'
    );

    foreach ($response as $service) {
        if (!is_array($service) || !isset($service['service'], $service['name'], $service['rate'], $service['min'], $service['max'])) {
            continue;
        }

        $providerRate = (float) $service['rate'];
        $sellRate = round($providerRate * (1 + SERVICE_PROFIT_MARGIN), 4);

        $stmt->execute([
            ':provider_id' => $providerId,
            ':provider_service_id' => (string) $service['service'],
            ':name' => (string) $service['name'],
            ':category' => (string) ($service['category'] ?? 'General'),
            ':provider_rate' => $providerRate,
            ':price_per_1000' => $sellRate,
            ':min_qty' => (int) $service['min'],
            ':max_qty' => (int) $service['max'],
            ':service_type' => (string) ($service['type'] ?? 'default'),
        ]);

        $affected = (int) $stmt->rowCount();
        if ($affected === 1) {
            $inserted++;
        } elseif ($affected >= 2) {
            $updated++;
        }
        $processed++;
    }

    return ['ok' => true, 'processed' => $processed, 'inserted' => $inserted, 'updated' => $updated, 'error' => null];
}
