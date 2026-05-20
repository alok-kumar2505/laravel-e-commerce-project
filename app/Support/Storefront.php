<?php

namespace App\Support;

class Storefront
{
    public static function categories(): array
    {
        return [
            ['slug' => 'new-arrivals', 'name' => 'New Arrivals', 'desc' => 'Fresh drops with modern, seasonal styling.'],
            ['slug' => 'best-sellers', 'name' => 'Best Sellers', 'desc' => 'Customer favorites that are easy to promote.'],
            ['slug' => 'accessories', 'name' => 'Accessories', 'desc' => 'Small add-ons that increase average order value.'],
            ['slug' => 'bundles', 'name' => 'Bundles', 'desc' => 'Curated sets for faster checkout and better value.'],
        ];
    }

    public static function categoryMap(): array
    {
        return array_column(self::categories(), null, 'slug');
    }

    public static function products(): array
    {
        return [
            1 => [
                'id' => 1,
                'name' => 'Studio Hoodie',
                'price' => 48,
                'tag' => 'New',
                'category' => 'new-arrivals',
                'description' => 'Relaxed fit hoodie with a premium everyday feel.',
                'color' => '#c85d2e',
            ],
            2 => [
                'id' => 2,
                'name' => 'Canvas Tote',
                'price' => 22,
                'tag' => 'Eco',
                'category' => 'accessories',
                'description' => 'A durable tote for daily carry and simple gifting.',
                'color' => '#1f1a17',
            ],
            3 => [
                'id' => 3,
                'name' => 'Everyday Sneakers',
                'price' => 76,
                'tag' => 'Best',
                'category' => 'best-sellers',
                'description' => 'Minimal sneakers built for long walks and clean outfits.',
                'color' => '#8d3d1a',
            ],
            4 => [
                'id' => 4,
                'name' => 'Minimal Watch',
                'price' => 110,
                'tag' => 'Top',
                'category' => 'best-sellers',
                'description' => 'A sharp daily watch that suits a premium catalog.',
                'color' => '#5b4a3e',
            ],
            5 => [
                'id' => 5,
                'name' => 'Desk Lamp',
                'price' => 36,
                'tag' => 'Home',
                'category' => 'bundles',
                'description' => 'Warm lighting that works well in lifestyle collections.',
                'color' => '#b66a36',
            ],
            6 => [
                'id' => 6,
                'name' => 'Leather Wallet',
                'price' => 41,
                'tag' => 'Gift',
                'category' => 'accessories',
                'description' => 'Slim card wallet for a compact and practical checkout item.',
                'color' => '#3d352f',
            ],
        ];
    }

    public static function findProduct(int $productId): ?array
    {
        return self::products()[$productId] ?? null;
    }

    public static function filterProducts(?string $query = null, ?string $category = null): array
    {
        $products = array_values(self::products());

        if ($category && $category !== 'all') {
            $products = array_values(array_filter(
                $products,
                fn (array $product) => ($product['category'] ?? null) === $category
            ));
        }

        if ($query !== null && $query !== '') {
            $search = mb_strtolower(trim($query));

            $products = array_values(array_filter(
                $products,
                fn (array $product) => str_contains(mb_strtolower($product['name']), $search)
                    || str_contains(mb_strtolower($product['description']), $search)
                    || str_contains(mb_strtolower($product['tag']), $search)
            ));
        }

        return $products;
    }

    public static function cartCount(array $cart): int
    {
        return array_reduce($cart, fn (int $carry, array $item) => $carry + (int) ($item['quantity'] ?? 0), 0);
    }

    public static function featuredProducts(): array
    {
        return array_slice(self::products(), 0, 4, true);
    }

    public static function cartSubtotal(array $cart): int
    {
        return array_reduce(
            $cart,
            fn (int $carry, array $item) => $carry + ((int) ($item['price'] ?? 0) * (int) ($item['quantity'] ?? 0)),
            0
        );
    }
}