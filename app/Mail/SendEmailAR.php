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
    private $emailcc;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($company, $path, $emailcc)
    {
        $this->company = $company;
        $this->path = $path;
        $this->emailcc = $emailcc;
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
        ->cc($this->emailcc)
        ->attach($this->path)
        ->with('company', $this->company);
    }
}
