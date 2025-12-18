<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendEmailAR extends Mailable
{
    use Queueable, SerializesModels;
    private $company;
    private $path;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($company, $path)
    {
        $this->company = $company;
        $this->path = $path;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emailvendor.sendEmailAr')
        ->subject('Penagihan PT.Unitama ke '.$this->company)
        ->cc('finance@unitamasarimas.co.id')
        ->attach($this->path)
        ->with('company', $this->company);
    }
}
