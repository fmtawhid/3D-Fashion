<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property string|null $logo
 * @property string|null $favicon
 * @property string|null $tagline
 * @property string|null $description
 * @property string|null $phone
 * @property string|null $email
 * @property string|null $whatsapp
 * @property string|null $address
 * @property string|null $google_maps_url
 * @property string $coin_earning_purchase_amount
 * @property int $coin_earning_coins
 * @property int $coin_redemption_coins
 * @property string $coin_redemption_amount
 * @property-read Collection<int, SocialLink> $socialLinks
 */
#[Fillable([
    'name',
    'logo',
    'favicon',
    'tagline',
    'description',
    'phone',
    'email',
    'whatsapp',
    'address',
    'google_maps_url',
    'coin_earning_purchase_amount',
    'coin_earning_coins',
    'coin_redemption_coins',
    'coin_redemption_amount',
])]
class Setting extends Model
{
    protected function casts(): array
    {
        return [
            'coin_earning_purchase_amount' => 'decimal:2',
            'coin_earning_coins' => 'integer',
            'coin_redemption_coins' => 'integer',
            'coin_redemption_amount' => 'decimal:2',
        ];
    }

    public function socialLinks(): HasMany
    {
        return $this->hasMany(SocialLink::class);
    }
}
