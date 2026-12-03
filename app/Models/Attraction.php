<?php

namespace App\Models;

use Database\Factories\AttractionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'tagline', 'description', 'tags', 'image_path'])]
class Attraction extends Model
{
    /** @use HasFactory<AttractionFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'tags' => 'array',
        ];
    }

    public function imageUrl(): string
    {
        if (str_starts_with($this->image_path, 'images/')) {
            return asset($this->image_path);
        }

        return asset('storage/'.$this->image_path);
    }
}
