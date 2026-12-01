<?php
/**
 * Public auth pages head (login).
 * Loads the same design system as the portal, without the session guard.
 */
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($page_title ?? APP_NAME) ?></title>
<link rel="icon" type="image/png" href="/assets/image/new_logo.png">

<!-- Apply the saved theme before first paint. -->
<?php include_once __DIR__ . '/../includes/theme_boot.php'; ?>

<!-- Tailwind CSS CDN -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- Google Fonts & FontAwesome -->
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<link rel="stylesheet" href="/assets/css/tokens.css">
<link rel="stylesheet" href="/assets/css/style.css">
<link rel="stylesheet" href="/assets/css/portal.css">
<link rel="stylesheet" href="/assets/css/dark.css">
<!-- Public page token layer; loaded last so it owns the landing palette. -->
<link rel="stylesheet" href="/assets/css/landing.css">

<?php include_once __DIR__ . '/../includes/tailwind_config.php'; ?>
