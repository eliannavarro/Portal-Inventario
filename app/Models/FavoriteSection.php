<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FavoriteSection extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'section_name', 'section_url'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
