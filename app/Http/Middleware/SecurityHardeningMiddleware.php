<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHardeningMiddleware
{
    /**
     * Saytni ko'chirib oluvchi (cloner/scraper) va zararli skanerlar ro'yxati.
     */
    private const BLOCKED_AGENTS = [
        'httrack',
        'webcopier',
        'sitesucker',
        'offline explorer',
        'teleport',
        'webzip',
        'wget',
        'scrapy',
        'libwww-perl',
        'nikto',
        'sqlmap',
        'wpscan',
        'acunetix',
        'nessus',
        'masscan',
        'zgrab',
        'censys',
        'semrushbot',
        'ahrefsbot',
        'mj12bot',
        'dotbot',
        'curl/',
        'python-requests',
        'python-urllib',
        'go-http-client',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $path = ltrim($request->path(), '/');
        $isWebhook = $path === 'api/telegram/webhook';
        $isHealth = $path === 'up';

        // 1. Saytni klon qiluvchi va zararli botlarni bloklash (Telegram webhook va /up dan tashqari)
        if (! $isWebhook && ! $isHealth) {
            $ua = strtolower((string) $request->userAgent());
            foreach (self::BLOCKED_AGENTS as $bad) {
                if ($ua !== '' && str_contains($ua, $bad)) {
                    abort(403, 'Access denied.');
                }
            }
        }

        // 2. API marshrutlari uchun qat'iy Same-Origin himoyasi (tashqi saytlardan API ni o'g'irlab chaqirishni bloklash)
        if ($request->is('api/*') && ! $isWebhook) {
            $host = strtolower((string) $request->getHost());
            $secFetchSite = strtolower((string) $request->header('Sec-Fetch-Site', ''));

            if ($secFetchSite !== '' && ! in_array($secFetchSite, ['same-origin', 'same-site', 'none'], true)) {
                return response()->json(['message' => 'Forbidden cross-origin request.'], 403);
            }

            $origin = (string) $request->header('Origin', '');
            if ($origin !== '') {
                $originHost = strtolower((string) parse_url($origin, PHP_URL_HOST));
                if ($originHost !== '' && $originHost !== $host) {
                    return response()->json(['message' => 'Forbidden origin.'], 403);
                }
            }

            $referer = (string) $request->header('Referer', '');
            if ($referer !== '') {
                $refHost = strtolower((string) parse_url($referer, PHP_URL_HOST));
                if ($refHost !== '' && $refHost !== $host) {
                    return response()->json(['message' => 'Forbidden referer.'], 403);
                }
            }
        }

        /** @var Response $response */
        $response = $next($request);

        // 3. Server va PHP versiyasini yashirish
        if (function_exists('header_remove')) {
            @header_remove('X-Powered-By');
        }
        $response->headers->remove('X-Powered-By');
        $response->headers->remove('Server');

        // 4. Qat'iy xavfsizlik sarlavhalari (Clickjacking, MIME sniffing, iframe-cloning himoyasi)
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        if ($this->isTelegramMiniApp($request)) {
            $response->headers->remove('X-Frame-Options');
            $response->headers->set(
                'Content-Security-Policy',
                "frame-ancestors 'self' https://web.telegram.org https://webk.telegram.org https://webz.telegram.org"
            );
        } else {
            $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        }
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(self)');
        $response->headers->set('X-XSS-Protection', '1; mode=block');

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        // 5. API va shaxsiy/admin/kuryer sahifalarini keshdan himoyalash
        if ($request->is('api/*', 'dashboard', 'admin/*', 'courier/*')) {
            $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, private');
            $response->headers->set('Pragma', 'no-cache');
        }

        return $response;
    }

    private function isTelegramMiniApp(Request $request): bool
    {
        return $request->is('mahsulotlar', 'mahsulotlar/*', 'buyurtma-holati');
    }
}
