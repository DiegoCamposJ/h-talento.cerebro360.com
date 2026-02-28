<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BFLNotificacion extends Mailable
{
    use Queueable, SerializesModels;

    public $details;


    public function __construct($details)
    {
        $this->details = $details;
    }


    public function build()
    {
        //return $this->view('view.name');
        return $this->subject('Cerebro 360 - Levantamiento de Cargo')
                     ->view('emails.bflNotificacion');
    }
}
