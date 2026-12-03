<?php

namespace App\Models;

use Database\Factories\TicketOfferFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'subtitle', 'price', 'unit', 'expiry_date', 'details', 'image_path'])]
class TicketOffer extends Model
{
    /** @use HasFactory<TicketOfferFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'expiry_date' => 'date',
        ];
    }

    public function imageUrl(): string
    {
        if (str_starts_with($this->image_path, 'images/')) {
            return asset($this->image_path);
        }

        return asset('storage/'.$this->image_path);
    }

    /**
     * @return array<int, string>
     */
    public function detailLines(): array
    {
        $lines = explode("\n", str_replace("\r", '', $this->details ?? ''));

        return array_values(array_filter(array_map('trim', $lines)));
    }
}
