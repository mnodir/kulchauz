<?php

namespace App\Support;

class CheckoutReturn
{
    public static function url(string $returnTo): string
    {
        $parts = parse_url($returnTo) ?: [];

        if (isset($parts['scheme']) || isset($parts['host']) || isset($parts['user'])) {
            return '/?open_checkout=1';
        }

        $path = $parts['path'] ?? '/';

        if ($path === '' || ! str_starts_with($path, '/') || str_starts_with($path, '//') || ! self::allowedPath($path)) {
            $path = '/';
        }

        $query = [];
        if (! empty($parts['query']) && is_string($parts['query'])) {
            parse_str($parts['query'], $query);
        }

        unset($query['open_checkout']);
        $query['open_checkout'] = '1';

        $url = $path.'?'.http_build_query($query);
        $fragment = $parts['fragment'] ?? '';

        if (is_string($fragment) && preg_match('/^[A-Za-z0-9_-]{1,40}$/', $fragment) === 1) {
            $url .= '#'.$fragment;
        }

        return $url;
    }

    private static function allowedPath(string $path): bool
    {
        return $path === '/'
            || $path === '/mahsulotlar'
            || preg_match('#^/mahsulotlar/[0-9]+$#', $path) === 1;
    }
}
