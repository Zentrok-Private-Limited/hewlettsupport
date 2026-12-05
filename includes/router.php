<?php
/**
 * Application Request Router
 */

function dispatchRoute() {
    $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
    $parsedUrl = parse_url($requestUri);
    $path = trim($parsedUrl['path'] ?? '/', '/');

    // Normalize path to lowercase for matching, while preserving original for dynamic slugs
    $pathLower = strtolower($path);

    // Serve static assets from public/ if file exists
    $cleanPath = preg_replace('#^public/#i', '', $path);
    if ($cleanPath !== '') {
        $publicDir = realpath(__DIR__ . '/../public');
        if ($publicDir) {
            $candidate = realpath($publicDir . '/' . $cleanPath);
            // Ensure file is within public/, exists, is not a directory, and is not a PHP script
            if ($candidate && str_starts_with($candidate, $publicDir) && is_file($candidate)) {
                $ext = strtolower(pathinfo($candidate, PATHINFO_EXTENSION));
                if ($ext !== 'php') {
                    $mimeTypes = [
                        'png'   => 'image/png',
                        'jpg'   => 'image/jpeg',
                        'jpeg'  => 'image/jpeg',
                        'gif'   => 'image/gif',
                        'webp'  => 'image/webp',
                        'avif'  => 'image/avif',
                        'svg'   => 'image/svg+xml',
                        'ico'   => 'image/x-icon',
                        'css'   => 'text/css; charset=UTF-8',
                        'js'    => 'application/javascript; charset=UTF-8',
                        'woff'  => 'font/woff',
                        'woff2' => 'font/woff2',
                        'ttf'   => 'font/ttf',
                        'eot'   => 'application/vnd.ms-fontobject',
                        'json'  => 'application/json; charset=UTF-8',
                        'xml'   => 'application/xml; charset=UTF-8',
                        'txt'   => 'text/plain; charset=UTF-8',
                    ];
                    $contentType = $mimeTypes[$ext] ?? (function_exists('mime_content_type') ? mime_content_type($candidate) : 'application/octet-stream');

                    while (ob_get_level() > 0) {
                        ob_end_clean();
                    }

                    header('Content-Type: ' . $contentType);
                    header('Content-Length: ' . filesize($candidate));
                    header('Cache-Control: public, max-age=31536000, immutable');
                    readfile($candidate);
                    return;
                }
            }
        }
    }

    // Static / exact routes
    if ($path === '' || $pathLower === 'index.php') {
        require __DIR__ . '/../views/home.php';
        return;
    }

    if ($pathLower === 'contact') {
        require __DIR__ . '/../views/contact.php';
        return;
    }

    if ($pathLower === 'disclaimer') {
        require __DIR__ . '/../views/disclaimer.php';
        return;
    }

    if ($pathLower === 'privacypolicy' || $pathLower === 'privacy-policy') {
        require __DIR__ . '/../views/privacy.php';
        return;
    }

    if ($pathLower === 'refundpolicy' || $pathLower === 'refund-policy') {
        require __DIR__ . '/../views/refund.php';
        return;
    }

    if ($pathLower === 'termsofuse' || $pathLower === 'terms-of-use' || $pathLower === 'termsofservice' || $pathLower === 'terms-of-service') {
        require __DIR__ . '/../views/terms.php';
        return;
    }

    // HP section routes
    if ($pathLower === 'hp') {
        require __DIR__ . '/../views/hp/index.php';
        return;
    }

    if ($pathLower === 'hp/software-drivers') {
        require __DIR__ . '/../views/hp/software-drivers.php';
        return;
    }

    if ($pathLower === 'hp/printer-setup') {
        require __DIR__ . '/../views/hp/printer-setup.php';
        return;
    }

    if ($pathLower === 'hp/printer-support') {
        require __DIR__ . '/../views/hp/printer-support.php';
        return;
    }

    if ($pathLower === 'hp/computer-support') {
        require __DIR__ . '/../views/hp/computer-support.php';
        return;
    }

    if ($pathLower === 'hp/laptop-setup') {
        require __DIR__ . '/../views/hp/laptop-setup.php';
        return;
    }

    if ($pathLower === 'hp/desktop-setup') {
        require __DIR__ . '/../views/hp/desktop-setup.php';
        return;
    }

    if ($pathLower === 'hp/audio-setup') {
        require __DIR__ . '/../views/hp/audio-setup.php';
        return;
    }

    // Dynamic HP Download route: /hp/download/{id}
    if (preg_match('#^hp/download/(.+)$#i', $path, $matches)) {
        $id = $matches[1];
        require __DIR__ . '/../views/hp/download.php';
        return;
    }

    // Dynamic Printer Brand route: /printer/{brand}
    if (preg_match('#^printer/(.+)$#i', $path, $matches)) {
        $brand = $matches[1];
        require __DIR__ . '/../views/printer/brand.php';
        return;
    }

    // API search route: /api/search or /api/printers
    if ($pathLower === 'api/search' || $pathLower === 'api/printers') {
        require __DIR__ . '/../api/search.php';
        return;
    }

    // 404 Fallback
    http_response_code(404);
    $pageTitle = 'Page Not Found - Printer Assistance';
    require __DIR__ . '/meta.php';
    ?>
    <div class="min-h-screen flex flex-col items-center justify-center bg-gray-50 px-4 text-center">
      <h1 class="text-6xl font-extrabold text-gray-900 mb-4">404</h1>
      <h2 class="text-2xl font-bold text-gray-700 mb-2">Page Not Found</h2>
      <p class="text-gray-500 max-w-md mb-8">
        The page you are looking for doesn't exist or has been moved.
      </p>
      <a href="/" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-xl transition shadow-md">
        Back to Home
      </a>
    </div>
    </body>
    </html>
    <?php
}
