<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['setting_id', 'name', 'icon', 'link'])]
class SocialLink extends Model
{
    public function setting(): BelongsTo
    {
        return $this->belongsTo(Setting::class);
    }
}
