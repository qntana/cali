<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CafeProfile extends Model
{
    protected $fillable = ['name', 'description', 'address', 'opening_hours', 'phone', 'email', 'instagram'];
}
