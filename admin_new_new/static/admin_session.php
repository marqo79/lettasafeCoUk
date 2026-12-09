<?php

function isAdminLoggedIn(): bool
{
    return ($_SESSION['adminuser']['logged'] ?? null) === 'Y';
}

function requireAdminSession(string $loginUrl, bool $expectsJson = false): void
{
    if (isAdminLoggedIn()) {
        return;
    }

    if ($expectsJson) {
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode([
            'sessionExpired' => true,
            'reload' => 'Y',
            'reloadafter' => '',
            'removerecordsIDs' => [],
            'returnURL' => $loginUrl,
            'notifHeader' => '',
            'notifMessage' => '',
            'firldsRed' => [],
            'closeStatus' => '',
        ]);
    } else {
        header('Location: '.$loginUrl);
    }

    exit;
}
