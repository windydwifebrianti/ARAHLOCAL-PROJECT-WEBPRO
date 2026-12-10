<?php
/**
 * ARAHLOCAL Frontend Preview Entry Point
 * Menjalankan seluruh halaman Laravel Blade secara lokal menggunakan PHP built-in server:
 *   php -S 127.0.0.1:8000 -t public public/index.php
 */

$rootDir = dirname(__DIR__);
$publicDir = __DIR__;
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

// Layani file statis langsung (css, js, images, logo, favicon)
$staticPath = realpath($publicDir . $uri);
if ($uri !== '/' && $staticPath !== false && str_starts_with($staticPath, $publicDir) && is_file($staticPath)) {
    return false;
}

require_once $rootDir . '/preview/blade_engine.php';

$blade = new ArahlokalBladeEngine(
    $rootDir . '/resources/views',
    $rootDir . '/storage/framework/views'
);

$cleanUri = rtrim($uri, '/') ?: '/';

// Pemetaan rute frontend ARAHLOCAL sesuai proposal
$routeMap = [
    '/'                => ['view' => 'home.index',       'data' => ['activeNav' => 'home']],
    '/guides'          => ['view' => 'guides.index',     'data' => ['activeNav' => 'guides']],
    '/about'           => ['view' => 'about.index',      'data' => ['activeNav' => 'about']],
    '/login'           => ['view' => 'auth.login',       'data' => ['activeNav' => 'login']],
    '/register'        => ['view' => 'auth.register',    'data' => ['activeNav' => 'register']],
    '/profile'         => ['view' => 'profile.index',    'data' => ['activeNav' => 'profile']],
    '/bookings'        => ['view' => 'bookings.index',   'data' => ['activeNav' => 'bookings']],
    '/guide/dashboard' => ['view' => 'guide.dashboard',  'data' => ['activeNav' => 'guide-dashboard']],
    '/admin/dashboard' => ['view' => 'admin.dashboard',  'data' => ['activeNav' => 'admin-dashboard']],
];

try {
    if (isset($routeMap[$cleanUri])) {
        $route = $routeMap[$cleanUri];
        echo $blade->render($route['view'], $route['data']);
        exit;
    }

    // Dynamic frontend route: /guides/{id}
    if (preg_match('#^/guides/([a-zA-Z0-9\-_]+)$#', $cleanUri, $matches)) {
        echo $blade->render('guides.show', [
            'activeNav' => 'guides',
            'guideId'   => $matches[1],
        ]);
        exit;
    }

    // Dynamic frontend route: /booking/{id}
    if (preg_match('#^/booking/([a-zA-Z0-9\-_]+)$#', $cleanUri, $matches)) {
        echo $blade->render('booking.checkout', [
            'activeNav' => 'bookings',
            'guideId'   => $matches[1],
        ]);
        exit;
    }

    http_response_code(404);
    echo $blade->render('errors.404', ['activeNav' => '']);
} catch (Throwable $e) {
    http_response_code(500);
    echo '<pre style="font-family:monospace;padding:24px;background:#fef2f2;color:#991b1b;">'
       . 'ARAHLOCAL Frontend Preview Error: ' . htmlspecialchars($e->getMessage())
       . "\n" . htmlspecialchars($e->getTraceAsString())
       . '</pre>';
}
