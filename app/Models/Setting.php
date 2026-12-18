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
])]
class Setting extends Model
{
    public function socialLinks(): HasMany
    {
        return $this->hasMany(SocialLink::class);
    }
}
