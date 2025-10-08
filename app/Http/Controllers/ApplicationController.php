<?php

namespace App\Http\Controllers;

use App\Events\ApplicationSubmitted;
use App\Http\Requests\ApplicationRequest;
use App\Models\Application;
use App\Models\ApplicationFile;
use App\Services\ApplicationService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    protected $applicationService;
    // use AuthorizesRequests;
    public function __construct(ApplicationService $applicationService)
    {
        $this->middleware('auth');
        $this->applicationService = $applicationService;
    }

    
    public function create()
    {
        return view('applications.create');
    }

    
    public function store(ApplicationRequest $request)
    {
// dd(Auth::check());
        $application = $this->applicationService->createApplication($request);

        return response()->json([
            'message' => 'Application submitted successfully!',
            'application_id' => $application->id,
        ]);
    }
}
