<?php
namespace App\Support;

use App\Models\Review;

/** Pictures, categories and star ratings for the store pages. */
class Catalogue
{
    public const CATEGORIES = [
        'Audio and video'   => 'headphones',
        'Wearables'         => 'tracker',
        'Desk setup'        => 'keyboard',
        'Smart home'        => 'camera',
    ];

    private const ITEMS = [
        'Wireless Bluetooth Headphones' => ['headphones', 'Audio and video'],
        'Smart Fitness Tracker Pro'     => ['tracker',    'Wearables'],
        'Mechanical Gaming Keyboard'    => ['keyboard',   'Desk setup'],
        'Ultra-Slim Laptop Stand'       => ['stand',      'Desk setup'],
        '4K Webcam with Ring Light'     => ['webcam',     'Audio and video'],
        'Portable SSD 1TB'              => ['ssd',        'Desk setup'],
        'Smart Home Security Camera'    => ['camera',     'Smart home'],
        'Wireless Charging Pad'         => ['charger',    'Smart home'],
    ];

    private static ?array $ratings = null;

    public static function picture($name): string
    {
        return '/images/products/' . (self::ITEMS[$name][0] ?? 'parcel') . '.svg';
    }

    public static function category($name): string
    {
        return self::ITEMS[$name][1] ?? 'Other';
    }

    /** [average stars, number of reviews] */
    public static function rating($id): array
    {
        self::$ratings ??= Review::selectRaw('product_id, avg(rating) as stars, count(*) as total')
            ->groupBy('product_id')->get()->keyBy('product_id')
            ->map(fn($r) => [number_format($r->stars, 1), (int) $r->total])->all();

        return self::$ratings[$id] ?? [0, 0];
    }
}
