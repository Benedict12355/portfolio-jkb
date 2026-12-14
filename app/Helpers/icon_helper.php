<?php

/**
 * Small inline SVG icons (SF Symbols-like line style).
 * Usage in a view: <?= icon('phone') ?>
 * Loaded in includes/header.php with helper('icon').
 */
if (! function_exists('icon')) {
    function icon(string $name): string
    {
        $paths = [
            'team'      => '<circle cx="9" cy="8" r="3.2"/><path d="M3.5 19c.6-3.2 2.8-5 5.5-5s4.9 1.8 5.5 5"/><circle cx="16.5" cy="9" r="2.6"/><path d="M16 14.2c2.4.1 4 1.6 4.5 4.3"/>',
            'projects'  => '<rect x="4" y="4" width="7" height="7" rx="2"/><rect x="13" y="4" width="7" height="7" rx="2"/><rect x="4" y="13" width="7" height="7" rx="2"/><rect x="13" y="13" width="7" height="7" rx="2"/>',
            'school'    => '<path d="M3 9.5 12 5l9 4.5"/><path d="M5 10v8M9.5 10v8M14.5 10v8M19 10v8"/><path d="M3 19.5h18"/>',
            'code'      => '<path d="m8.5 7.5-4.5 4.5 4.5 4.5M15.5 7.5l4.5 4.5-4.5 4.5M13.5 5.5l-3 13"/>',
            'mail'      => '<rect x="3.5" y="5.5" width="17" height="13" rx="2.5"/><path d="m4.5 7 7.5 6 7.5-6"/>',
            'phone'     => '<path d="M7.2 3.8 9.4 4.3l1.1 4-1.9 1.4a11 11 0 0 0 5.7 5.7l1.4-1.9 4 1.1.5 2.2c.2 1-.5 2.1-1.6 2.2C10.4 19.5 4.5 13.6 5 5.4c.1-1.1 1.2-1.8 2.2-1.6Z"/>',
            'seal'      => '<circle cx="12" cy="10" r="5.5"/><path d="m9 15-1.5 5.5L12 18.5l4.5 2L15 15"/>',
            'eye'       => '<path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"/><circle cx="12" cy="12" r="3"/>',
            'flag'      => '<path d="M5 21V4M5 4.5h11.5l-2 4 2 4H5"/>',
            'book'      => '<path d="M4 5.5C6.5 4.5 9.5 4.5 12 6c2.5-1.5 5.5-1.5 8-.5v13c-2.5-1-5.5-1-8 .5-2.5-1.5-5.5-1.5-8-.5Z"/><path d="M12 6v13"/>',
            'heart'     => '<path d="M12 19.5s-7.5-4.6-7.5-10A4.3 4.3 0 0 1 12 7a4.3 4.3 0 0 1 7.5 2.5c0 5.4-7.5 10-7.5 10Z"/>',
            'check'     => '<circle cx="12" cy="12" r="9"/><path d="m8 12.3 2.7 2.7L16 9.7"/>',
            'alert'     => '<circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5M12 16.3v.2"/>',
            'github'    => '<path d="M9 19c-4 1.3-4-2-5.5-2.5M14.5 21v-3.4c0-1 .1-1.4-.5-2 2.8-.3 5.5-1.4 5.5-6a4.6 4.6 0 0 0-1.3-3.2 4.3 4.3 0 0 0-.1-3.2s-1-.3-3.4 1.3a11.6 11.6 0 0 0-6 0C6.3 2.9 5.3 3.2 5.3 3.2a4.3 4.3 0 0 0-.1 3.2A4.6 4.6 0 0 0 4 9.6c0 4.6 2.7 5.7 5.5 6-.6.6-.6 1.2-.5 2V21"/>',
        ];

        $d = $paths[$name] ?? '';

        return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $d . '</svg>';
    }
}
