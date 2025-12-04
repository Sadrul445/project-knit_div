<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Style extends Model
{
   use HasFactory;

    protected $fillable = [
        'style_no',
        'brand_id',
        'front_images',
        'back_images',
        'challenge_images',
    ];
    protected $casts = [
        'front_images' => 'array',
        'back_images' => 'array',
        'challenge_images' => 'array',
    ];
    // Relationship to Brand
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    // Accessors to decode JSON images
    // public function getFrontImagesAttribute($value)
    // {
    //     return json_decode($value) ?? [];
    // }

    // public function getBackImagesAttribute($value)
    // {
    //     return json_decode($value) ?? [];
    // }

    // public function getChallengeImagesAttribute($value)
    // {
    //     return json_decode($value) ?? [];
    // }
}
