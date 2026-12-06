<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Order extends Model
{
    public const STATUSES = ['pending', 'processing', 'ready', 'completed', 'cancelled'];
    protected $fillable = ['code', 'user_id', 'customer_name', 'customer_phone', 'table_id', 'order_type', 'total', 'payment_method', 'status', 'note'];
    public function table() { return $this->belongsTo(CafeTable::class, 'table_id'); }
    public function user() { return $this->belongsTo(User::class); }
    public function details() { return $this->hasMany(OrderDetail::class); }
}
