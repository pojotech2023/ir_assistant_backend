<?php

if (! function_exists('image_url')) {
    /**
     * Resolve an image path that may be either a seeded public path (e.g. /img/...)
     * or a path relative to the storage disk (e.g. courses/xyz.jpg from a real upload).
     */
    function image_url(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        return asset('storage/' . $path);
    }
}
