<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Product extends Model
{
    protected $fillable = ['category_id', 'name', 'description', 'price', 'stock', 'image', 'is_best_seller'];
    public function category() { return $this->belongsTo(Category::class); }
    public function getImageUrlAttribute() { return $this->image ? asset('storage/' . $this->image) : null; }
    public function getRupiahAttribute() { return 'Rp ' . number_format($this->price, 0, ',', '.'); }
}
