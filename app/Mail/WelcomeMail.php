<?php

namespace App\Mail;
use Illuminate\Bus\Queueable;
#use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

   public $user;
    public function __construct($user)   # شئ احترافي مثل ارسل الرسالة حسب اسم المستخدم سجل
    {
        $this->user=$user;
    }

    
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Welcome Mail',    #عنوان الظرف 
        );
    }

    
    public function content(): Content      #استدعاء الصفحة 
    {
        return new Content(
            view: 'Mails.welcomemail',
        );
    }

   
    public function attachments(): array       # هون اذا بدي ابعث ملفات للمستخدم
    {
        return [];
    }
}
