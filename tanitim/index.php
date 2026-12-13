<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

if ($activePage === '404') {
    http_response_code(404);
}

ob_start();

switch ($activePage) {
    case 'ozellikler':
        require __DIR__ . '/ozellikler.php';
        break;
    case 'iletisim':
        require __DIR__ . '/iletisim.php';
        break;
    case 'yasal':
        require __DIR__ . '/yasal.php';
        break;
    case '404':
        require __DIR__ . '/404.php';
        break;
    case 'home':
    default:
        require __DIR__ . '/sections/hero.php';
        require __DIR__ . '/sections/stats.php';
        require __DIR__ . '/sections/features.php';
        require __DIR__ . '/sections/workflow.php';
        require __DIR__ . '/sections/pricing.php';
        require __DIR__ . '/sections/faqs.php';
        require __DIR__ . '/sections/cta.php';
        break;
}

$pageContent = ob_get_clean();

require __DIR__ . '/layout.php';
