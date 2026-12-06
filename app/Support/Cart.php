<?php
namespace App\Support;

use App\Models\Product;

/** Keranjang berbasis session: berlaku untuk tamu maupun customer login. */
class Cart
{
    const KEY = 'cart';
    public static function raw(): array { return session(self::KEY, []); }
    public static function qty($id): int { return self::raw()[$id] ?? 0; }
    public static function set($id, int $qty): void { $c = self::raw(); $c[$id] = $qty; session([self::KEY => $c]); }
    public static function remove($id): void { $c = self::raw(); unset($c[$id]); session([self::KEY => $c]); }
    public static function clear(): void { session()->forget(self::KEY); }
    public static function table(): ?\App\Models\CafeTable
    {
        return ($id = session('table_id')) ? \App\Models\CafeTable::find($id) : null;
    }
    public static function type(): ?string { return session('order_type'); }
    public static function ready(): bool { return self::type() === 'takeaway' || (self::type() === 'dine_in' && self::table()); }
    public static function mustScan(): bool { return config('cali.require_table') && ! self::ready(); }
    public static function count(): int { return array_sum(self::raw()); }

    public static function items()
    {
        $products = Product::whereIn('id', array_keys(self::raw()))->get()->keyBy('id');
        return collect(self::raw())->filter(fn ($q, $id) => isset($products[$id]))
            ->map(fn ($q, $id) => (object) ['id' => $id, 'qty' => $q, 'product' => $products[$id]])->values();
    }
}
