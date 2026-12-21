<?php

namespace App\Http\Controllers;

use App\Http\Requests\AcademyApplicationRequest;
use App\Models\AcademyApplication;
use App\Models\AcademyProgram;
use App\Models\Company;
use Illuminate\Contracts\View\View;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Throwable;

/** Edora Academy: programs and applications (FR-14 to FR-18). */
class AcademyController extends Controller
{
    public function index(): View
    {
        return view('academy.index', [
            'company' => Company::visible()->with(['points', 'faqs', 'media'])->firstWhere('slug', 'academy'),
            'programs' => AcademyProgram::orderByDesc('is_open')->orderByRaw('intake_date is null')->orderBy('intake_date')->get(),
        ]);
    }

    public function create(): View
    {
        return view('academy.apply', [
            'programs' => AcademyProgram::where('is_open', true)->orderBy('intake_date')->get(),
        ]);
    }

    public function store(AcademyApplicationRequest $request): RedirectResponse
    {
        $cv = $request->file('cv')->store('', 'cvs');

        throw_if($cv === false, 'The CV could not be saved.');

        try {
            // Two applications at the same moment can pick the same reference. The second one tries again.
            $application = retry(
                5,
                fn () => AcademyApplication::create([...$request->application(), 'cv_path' => $cv]),
                50,
                fn (Throwable $e) => $e instanceof UniqueConstraintViolationException,
            );
        } catch (Throwable $e) {
            Storage::disk('cvs')->delete($cv);

            throw $e;
        }

        $request->session()->put('application_id', $application->id);

        return redirect()->route('academy.received');
    }

    public function received(Request $request): View|RedirectResponse
    {
        $application = AcademyApplication::with('program')->find($request->session()->get('application_id'));

        return $application
            ? view('academy.received', ['application' => $application])
            : redirect()->route('academy');
    }
}
