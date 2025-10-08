<?php

namespace App\Services;

use App\Events\ApplicationSubmitted;
use App\Models\Application;
use App\Models\ApplicationFile;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;

class ApplicationService
{

    public function createApplication(Request $request): Application
    {
        $application = Application::create([
            'user_id'       => Auth::id(),
            'contact_email' => $request->contact_email,
            'contact_phone' => $request->contact_phone,
            'date_of_birth' => $request->date_of_birth,
            'gender'        => $request->gender,
            'country'       => $request->country,
            'comments'      => $request->comments,
        ]);

        
        if ($request->hasFile('files')) {
            $this->uploadFiles($application, $request->file('files'));
        }

        event(new ApplicationSubmitted($application));

        return $application;
    }


    public function uploadFiles(Application $application, array $files): void
    {
        foreach ($files as $file) {
            $this->storeFile($application, $file);
        }
    }


    public function storeFile(Application $application, UploadedFile $file): ApplicationFile
    {
        $path = $file->storeAs(
            "applications/{$application->id}",
            $file->getClientOriginalName(),
            'public'
        );

        return ApplicationFile::create([
            'application_id' => $application->id,
            'file_path'      => $path,
            'file_type'      => $file->getClientOriginalExtension(),
            'file_name'      => $file->getClientOriginalName(),
        ]);
    }
}
