<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\CartItem;
class Cart extends Model
{
    use HasFactory;
    protected $table = 'Carts';
    protected $fillable = [
        'user_id',
        'address',
        'phone',
        'status',
    ];
    public function items()
    {
        return $this->hasMany(CartItem::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
