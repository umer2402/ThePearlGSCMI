<?php

function collegeImage(string $file): string
{
    return 'collegeImages/' . rawurlencode($file);
}

function collegeImageVariant(string $file): array
{
    static $variants = [
        'WhatsApp Image 2026-05-10 at 10.01.29 AM.jpeg' => [
            'frame' => 'landscape',
            'fit' => 'cover',
            'focus' => 'center',
        ],
        'WhatsApp Image 2026-05-10 at 10.01.30 AM.jpeg' => [
            'frame' => 'portrait',
            'fit' => 'cover',
            'focus' => 'center',
        ],
        'WhatsApp Image 2026-05-10 at 10.01.38 AM.jpeg' => [
            'frame' => 'landscape',
            'fit' => 'cover',
            'focus' => 'center',
        ],
        'WhatsApp Image 2026-05-10 at 10.01.38 AM (1).jpeg' => [
            'frame' => 'landscape',
            'fit' => 'cover',
            'focus' => 'center',
        ],
        'WhatsApp Image 2026-05-10 at 10.01.39 AM.jpeg' => [
            'frame' => 'landscape',
            'fit' => 'cover',
            'focus' => 'center',
        ],
        'WhatsApp Image 2026-05-10 at 10.01.40 AM.jpeg' => [
            'frame' => 'landscape',
            'fit' => 'cover',
            'focus' => 'center',
        ],
    ];

    return $variants[$file] ?? [
        'frame' => 'landscape',
        'fit' => 'cover',
        'focus' => 'center',
    ];
}

function collegeImageCardAttributes(string $file): string
{
    $variant = collegeImageVariant($file);

    return sprintf(
        'data-frame="%s" data-fit="%s" data-focus="%s"',
        htmlspecialchars($variant['frame'], ENT_QUOTES),
        htmlspecialchars($variant['fit'], ENT_QUOTES),
        htmlspecialchars($variant['focus'], ENT_QUOTES)
    );
}
