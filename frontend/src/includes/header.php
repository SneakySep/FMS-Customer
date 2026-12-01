<?php
/**
 * Authenticated portal header: opens the document, loads the design system,
 * and exposes the signed-in customer to the page.
 *
 * Pages include this first, then sidebar.php, then render inside <main>.
 * includes/footer.php closes the document.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/config.php';

$sessionEmail = (string) ($_SESSION['email'] ?? '');

if ($sessionEmail !== '') {
    $local = strstr($sessionEmail, '@', true) ?: $sessionEmail;
    $parts = preg_split('/[._-]/', $local);
    $displayName = ucfirst($parts[0] ?? 'Customer');
    $initials = strtoupper(substr($parts[0] ?? 'C', 0, 1) . substr($parts[1] ?? '', 0, 1));
} else {
    $displayName = 'Customer';
    $initials = 'CU';
}

if ($initials === '') {
    $initials = 'CU';
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title ?? APP_NAME) ?></title>

    <!-- Apply the saved theme before first paint. -->
    <?php include_once __DIR__ . '/theme_boot.php'; ?>

    <link rel="icon" type="image/png" href="/assets/image/new_logo.png">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts & FontAwesome -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Portal styles. tokens.css must load first: it defines the palette
         every other stylesheet consumes. -->
    <link rel="stylesheet" href="/assets/css/tokens.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/portal.css">
    <!-- System-wide dark theme (loaded last so it wins on equal specificity) -->
    <link rel="stylesheet" href="/assets/css/dark.css">

    <?php include_once __DIR__ . '/tailwind_config.php'; ?>
</head>
<body class="flex h-screen overflow-hidden bg-canvas font-sans text-ink antialiased">

<script>
    window.APP_CONFIG = {
        API_BASE_URL: <?= json_encode(PUBLIC_API_URL) ?>
    };
</script>

<!-- SYSTEM-WIDE ALERTS (SweetAlert2 + shared helper + flash drain) -->
<?php require_once __DIR__ . '/alerts.php'; ?>
