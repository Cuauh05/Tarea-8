<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Mail;
use App\Mail\LoginAlertMail;

class SendLoginAlert
{
    public function handle(Login $event)
    {
        Mail::to($event->user->email)
            ->send(new LoginAlertMail());
    }
}
