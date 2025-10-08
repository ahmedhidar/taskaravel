<?php

namespace App\Jobs;

use App\Models\Admin;
use App\Models\Application;
use App\Services\ApplicationEmailService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;

class SendApplicationEmailJob implements ShouldQueue
{
    use Queueable;
    protected $application;
    protected $emailService;
    /**
     * Create a new job instance.
     */
    public function __construct(Application $application)
    {
        $this->application = $application;
    }

    /**
     * Execute the job.
     */
public function handle(ApplicationEmailService $emailService)
{
 $emailService->sendApplicationEmail($this->application);
}
}
