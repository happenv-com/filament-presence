<?php

declare(strict_types=1);

namespace Happenv\FilamentPresence\Support;

use Illuminate\Support\Str;

final class RoomKey
{
    /**
     * Derive a channel-safe room key from a request path (query string ignored
     * by callers). A short hash suffix guarantees uniqueness for paths that
     * would otherwise slugify identically.
     */
    public static function for(string $path): string
    {
        $normalised = '/' . mb_strtolower(trim(parse_url($path, PHP_URL_PATH) ?? $path, '/'));
        $slug = Str::slug(str_replace('/', '-', $normalised)) ?: 'root';
        $hash = substr(hash('xxh128', $normalised), 0, 10);

        return $slug . '-' . $hash;
    }

    /**
     * The key a room goes by in its channel name. A room key can be worked out
     * from an address, so on its own it would let anyone the broadcasting guard
     * knows into the room of a page they may not open. This one takes the app
     * key as well: a browser only learns it from a page rendered for it.
     */
    public static function forChannel(string $roomKey): string
    {
        return substr(hash_hmac('sha256', 'filament-presence:' . $roomKey, (string) config('app.key')), 0, 40);
    }
}
