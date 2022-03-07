<?php

namespace App\Http\Controllers;

use App\Email;
use App\Kontrabon;
use Illuminate\Http\Request;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

class EmailController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Email  $email
     * @return \Illuminate\Http\Response
     */
    public function show(Email $email)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Email  $email
     * @return \Illuminate\Http\Response
     */
    public function edit(Email $email)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Email  $email
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Email $email)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Email  $email
     * @return \Illuminate\Http\Response
     */
    public function destroy(Email $email)
    {
        //
    }

    public function sendmail($id)
    {
        $data = Email::where('id_kontrabon',$id)->where('status',0)->get();
        $kontrabon = Kontrabon::find($id);
        $config = app('config')->get('kontrabonmail');
        $mail = new PHPMailer();
        try {
            #$mail->SMTPDebug = 4; // Enable verbose debug output
            $mail->isSMTP(); // Set mailer to use SMTP
            $mail->Host = $config['mailhost']; // Specify main and backup SMTP servers
            $mail->SMTPAuth = $config['smtpauth']; // Enable SMTP authentication
            $mail->Username =  $config['username'];// SMTP username
            $mail->Password = $config['password']; // SMTP password
            $mail->SMTPSecure = $config['smtpsecure']; // Enable TLS encryption, `ssl` also accepted
            $mail->Port = $config['port']; // TCP port to connect to
            $mail->setFrom($config['username'], 'System Kontrabon');
            $mail->isHTML(true); // Set email format to HTML
            foreach ($data as $key => $value) {
                $mail->addAddress($value->email); // Add a recipient, Name is optional
            }
                #$mail->addReplyTo($id_bagian->email, $id_bagian->nama);
                $mail->Subject = "No Kontrabon ".$data[0]->no_kontrabon." telah selesai dilakukan pelunasan";
                $mail->Body    = $data[0]->pesan;

                // if($request->hasFile('upload')){
                //     $mail->addAttachment($folderupload.'/'.$nama_file);
                // }

                if( !$mail->send() ) {
                    echo 'Message could not be sent.';
                    echo 'Mailer Error: ' . $mail->ErrorInfo;   
                } else {
                    Email::find($value->id)->delete();
                }
            // }
        } catch (\Exception $e) {
            echo 'Mailer Error: ' . $mail->ErrorInfo;
        }
    }
}
