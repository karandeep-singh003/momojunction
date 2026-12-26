<?php

namespace App\Support;

use Illuminate\Support\Str;

// Finds the photo for a dish by file name, so adding a photo never needs a code change.
// "Veggie momo · 8 pcs" looks for public/images/menu/veggie-momo.webp (or .png, .jpg, .jpeg).
class DishPhoto
{
    public static function slug(string $dish): string
    {
        return Str::slug(trim(explode('·', $dish)[0]));
    }

    // Returns ['url', 'cutout', 'width', 'height'] or null when no photo has been added yet.
    public static function find(string $dish): ?array
    {
        foreach (['webp', 'png', 'jpg', 'jpeg'] as $type) {
            $file = 'images/menu/'.self::slug($dish).'.'.$type;
            $path = public_path($file);
            if (is_file($path)) {
                [$width, $height] = @getimagesize($path) ?: [900, 900];

                return [
                    'url' => asset($file).'?v='.filemtime($path),
                    'cutout' => self::hasTransparency($path, $type),
                    'width' => $width,
                    'height' => $height,
                ];
            }
        }

        return null;
    }

    // Transparent plates sit on the yellow tray. Ordinary photos fill the whole tray.
    private static function hasTransparency(string $path, string $type): bool
    {
        $head = (string) file_get_contents($path, false, null, 0, 32);

        return match (true) {
            strlen($head) < 32 => false,
            $type === 'png' => in_array(ord($head[25]), [4, 6], true),
            $type === 'webp' && substr($head, 12, 4) === 'VP8X' => (ord($head[20]) & 0x10) !== 0,
            $type === 'webp' && substr($head, 12, 4) === 'VP8L' => (ord($head[24]) & 0x10) !== 0,
            default => false,
        };
    }
}
