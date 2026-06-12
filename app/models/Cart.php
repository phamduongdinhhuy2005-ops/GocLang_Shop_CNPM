<?php
class Cart
{
    public static function items(): array
    {
        return $_SESSION['cart'] ?? [];
    }

    public static function add(array $product, int $quantity, string $size, string $sugar, string $toppings, float $unitPrice, string $optionLabel = 'Lượng đường'): void
    {
        $key = $product['id'] . '|' . $size . '|' . $sugar . '|' . $toppings;
        $_SESSION['cart'][$key] ??= [
            'product_id' => $product['id'],
            'name' => $product['name'],
            'image_url' => $product['image_url'],
            'size' => $size,
            'sugar' => $sugar,
            'option_label' => $optionLabel,
            'toppings' => $toppings,
            'unit_price' => $unitPrice,
            'stock_quantity' => (int)($product['stock_quantity'] ?? 0),
            'quantity' => 0,
        ];
        $_SESSION['cart'][$key]['quantity'] += $quantity;
    }

    public static function quantityForProduct(int $productId): int
    {
        return array_reduce(self::items(), static function ($sum, $item) use ($productId) {
            return $sum + (((int)($item['product_id'] ?? 0) === $productId) ? (int)($item['quantity'] ?? 0) : 0);
        }, 0);
    }

    public static function update(string $key, int $quantity): void
    {
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$key]);
            return;
        }
        if (isset($_SESSION['cart'][$key])) {
            $_SESSION['cart'][$key]['quantity'] = min($quantity, 99);
        }
    }

    public static function remove(string $key): void
    {
        unset($_SESSION['cart'][$key]);
    }

    public static function clear(): void
    {
        unset($_SESSION['cart']);
    }

    public static function total(): float
    {
        return array_reduce(self::items(), fn($sum, $i) => $sum + ((float)($i['unit_price'] ?? $i['price'] ?? 0) * (int)($i['quantity'] ?? 0)), 0);
    }

    public static function count(): int
    {
        return array_reduce(self::items(), fn($sum, $i) => $sum + (int)($i['quantity'] ?? 0), 0);
    }
}
