<?php

declare(strict_types=1);

$pageTitle = $pageTitle ?? __('meta.default_title');
$pageDescription = $pageDescription ?? __('meta.default_description');
$favicons = app_url('/frontend/assets/favicons');
?>
<!doctype html>
<html lang="<?= e(I18n::htmlLang()) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($pageDescription) ?>">
    <title><?= e($pageTitle) ?></title>
    <!-- Favicons (pacote estilo RealFaviconGenerator) -->
    <link rel="apple-touch-icon" sizes="180x180" href="<?= e($favicons) ?>/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= e($favicons) ?>/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= e($favicons) ?>/favicon-16x16.png">
    <link rel="icon" type="image/x-icon" href="<?= e($favicons) ?>/favicon.ico">
    <link rel="icon" type="image/svg+xml" href="<?= e(app_url('/frontend/assets/logos/favicon.svg')) ?>">
    <link rel="manifest" href="<?= e($favicons) ?>/site.webmanifest">
    <link rel="mask-icon" href="<?= e($favicons) ?>/safari-pinned-tab.svg" color="#faa935">
    <meta name="msapplication-TileColor" content="#faa935">
    <meta name="msapplication-config" content="<?= e($favicons) ?>/browserconfig.xml">
    <meta name="theme-color" content="#faa935">
    <!-- Tailwind utilities (CSS estático versionado — sem Node/CDN; ver techspec) -->
    <link rel="stylesheet" href="<?= e(app_url('/frontend/css/tailwind.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('/frontend/css/styles.css')) ?>">
</head>
<body class="min-h-screen bg-white font-sans text-dt-ink antialiased">
