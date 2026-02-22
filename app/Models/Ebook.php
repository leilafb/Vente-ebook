<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ebook extends Model
{
    protected $fillable = [
    'title','slug','author','description',
    'price','currency',
    'cover_path','preview_path','file_path',
    'status',
];

    public function orderItems(): HasMany
        {
            return $this->hasMany(OrderItem::class);
        }

        public function downloads(): HasMany
        {
            return $this->hasMany(Download::class);
        }

        public function users()
        {
            return $this->belongsToMany(\App\Models\User::class, 'ebook_user')
                ->withTimestamps();
        }
}

