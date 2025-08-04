<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class dataemail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public $mailmassage;
    public $subject;
    public $details;
    public $api_token;
    public $viewstatus;
    
    public $tech;

    public function __construct($mailmsg,$sub,$det,$gtoken,$viewstatus,$tech)
    {
        $this->mailmassage = $mailmsg;
        $this->subject = $sub;
        $this->details = $det;
        $this->api_token = $gtoken;
        $this->viewstatus = $viewstatus; 
        $this->tech = $tech; 
    }

    /**
     * Get the message envelope.
    */

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
       switch($this->viewstatus){
        case 'loginmail':
            $view = 'mail.welcome-mail';
            break;
        case 'bookrequest':
            $view = 'mail.reqbook-mail';
            break;
        case 'approvedbook':
            $view = 'mail.approved-mail';
            break;
        case 'returnbook':
            $view = 'mail.returnbook-mail';
            break;
        case 'returnbookadmin':
            $view = 'mail.returnbookadmin-mail';
            break;
        case 'bookreqcancelled': 
            $view = 'mail.reqcancelled-mail';   
            break;
        case 'reqcancelledadmin': 
            $view = 'mail.reqcancelledadmin-mail';
            break;
          default:
       }
        return new Content(
            view: $view,
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
