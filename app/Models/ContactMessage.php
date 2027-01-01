<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $topic
 * @property string $message
 */
#[Fillable(['name', 'email', 'topic', 'message'])]
class ContactMessage extends Model
{
}
