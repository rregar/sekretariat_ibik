<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IncomingLetterRecipient extends Model
{
    // app/Models/IncomingLetterRecipient.php
    protected $table = 'incoming_letter_recipient';

    public function letter()
    {
        return $this->belongsTo(IncomingLetter::class, 'incoming_letter_id');
    }
}
