<?php
helper('icon');
$current = uri_string(); // '' on home, 'school', 'developers', 'contact', 'projects'
$tabs = [
    ['href' => base_url('/') . '#team',     'label' => 'Team',       'icon' => 'team',     'page' => null],
    ['href' => base_url('/') . '#projects', 'label' => 'Projects',   'icon' => 'projects', 'page' => 'projects'],
    ['href' => base_url('school'),          'label' => 'Our School', 'icon' => 'school',   'page' => 'school'],
    ['href' => base_url('developers'),      'label' => 'Developers', 'icon' => 'code',     'page' => 'developers'],
    ['href' => base_url('contact'),         'label' => 'Contact',    'icon' => 'mail',     'page' => 'contact'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= esc($pageTitle ?? 'Team Portfolio') ?></title>
    <meta name="description" content="<?= esc($pageDescription ?? '') ?>">
    <meta name="theme-color" content="#f2f2f7" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#000000" media="(prefers-color-scheme: dark)">
    <link rel="icon" href="<?= base_url('assets/img/favicon.png') ?>">
    <link rel="apple-touch-icon" href="<?= base_url('assets/img/apple-touch-icon.png') ?>">

    <!-- Apple devices use San Francisco; others fall back to Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="<?= base_url('assets/css/site.css') ?>" rel="stylesheet">
</head>

<body class="<?= esc($bodyClass ?? 'index-page') ?>">
<a class="skip" href="#main">Skip to content</a>

<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="<?= base_url('/') ?>">Ignacio, Dizon &amp; Selda</a>
        <nav class="tabs" aria-label="Main">
            <ul>
                <?php foreach ($tabs as $t): ?>
                    <li>
                        <a href="<?= $t['href'] ?>"<?= ($t['page'] !== null && $t['page'] === $current) ? ' aria-current="page"' : '' ?>>
                            <?= icon($t['icon']) ?><span><?= esc($t['label']) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </div>
</header>
