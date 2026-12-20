<?php

namespace App\Http\Controllers;

use App\Models\AcademyApplication;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** The only way to open an applicant's CV (SRS section 7). The route is inside the admin panel. */
class CvController extends Controller
{
    public function __invoke(AcademyApplication $application): StreamedResponse
    {
        Gate::authorize('view', $application);
        abort_unless(Storage::disk('cvs')->exists($application->cv_path), 404);

        return Storage::disk('cvs')->download($application->cv_path, $application->reference.'.pdf', [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
