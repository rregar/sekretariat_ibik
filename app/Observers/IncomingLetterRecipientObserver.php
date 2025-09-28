<?php

namespace App\Observers;

use App\Models\IncomingLetterRecipient;

class IncomingLetterRecipientObserver
{
    public function saved(IncomingLetterRecipient $recipient): void
    {
        $letter = $recipient->letter;

        $statuses = $letter->recipients()->get()->pluck('pivot.status');


        if ($statuses->every(fn($s) => $s === 'Selesai')) {
            $letter->status = 'Selesai';
        } elseif ($statuses->every(fn($s) => $s === 'Ditolak')) {
            $letter->status = 'Ditolak';
        } else {
            $letter->status = 'Diproses';
        }

        $letter->save();
    }

    public function updated(IncomingLetterRecipient $incomingLetterRecipient): void
    {
        $this->saved($incomingLetterRecipient); // trigger ulang
    }
}
