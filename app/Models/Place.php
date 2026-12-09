<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Place extends Model
{
    protected $fillable = [
        'name',
        'category',
        'description',
        'address',
        'lat',
        'lng',
        'is_featured',
        'featured_order',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'featured_order' => 'integer',
        ];
    }

    public function images()
    {
        return $this->hasMany(PlaceImage::class);
    }
}
