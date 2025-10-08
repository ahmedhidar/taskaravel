<?php

namespace App\Services;

use App\Mail\ApplicationSubmittedMail;
use App\Models\Admin;
use App\Models\Application;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;

class ApplicationEmailService
{
    public function sendApplicationEmail(Application $application)
    {
        $admins = Admin::pluck('email')->toArray();

        foreach ($admins as $email) {
            Mail::to($email)->send(new ApplicationSubmittedMail($application));
        }
    }
}
