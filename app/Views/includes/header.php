<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle ?? 'Team Portfolio') ?></title>
    <meta name="description" content="<?= esc($pageDescription ?? '') ?>">
    <meta name="theme-color" content="#f6f7f5">
    <link rel="icon" href="<?= base_url('assets/img/favicon.png') ?>">
    <link rel="apple-touch-icon" href="<?= base_url('assets/img/apple-touch-icon.png') ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Schibsted+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="<?= base_url('assets/css/site.css') ?>" rel="stylesheet">
</head>

<body class="<?= esc($bodyClass ?? 'index-page') ?>">
<a class="skip" href="#main">Skip to content</a>

<header class="topbar">
    <div class="wrap">
        <a class="brand" href="<?= base_url('/') ?>">Ignacio, Dizon &amp; Selda</a>
        <nav class="topnav" aria-label="Main">
            <ul>
                <li><a href="<?= base_url('/') ?>#team">Team</a></li>
                <li><a href="<?= base_url('/') ?>#projects">Projects</a></li>
                <li><a href="<?= base_url('school') ?>">Our School</a></li>
                <li><a href="<?= base_url('developers') ?>">Developers</a></li>
                <li><a href="<?= base_url('contact') ?>">Contact</a></li>
            </ul>
        </nav>
    </div>
</header>