<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LetterNumberRequest extends Model
{
    protected $casts = [
        'recipients' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
