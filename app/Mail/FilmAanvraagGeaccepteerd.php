<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\RequestedFilm;

class FilmAanvraagGeaccepteerd extends Mailable
{
    use Queueable, SerializesModels;

    public $aanvraag;

    public function __construct(RequestedFilm $aanvraag)
    {
        $this->aanvraag = $aanvraag;
    }

    public function build()
    {
        return $this->subject(' Film aanvraag geaccepteerd!')
            ->view('emails.film-geaccepteerd');
    }
}
