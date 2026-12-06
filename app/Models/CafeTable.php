<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CafeTable extends Model
{
    protected $fillable = ['number', 'token'];
    public function orders() { return $this->hasMany(Order::class, 'table_id'); }
}
