<?php

namespace App\Http\Controllers\Syllabus;

use App\Http\Controllers\Controller;
use App\Http\Requests\SyllabusContactRequest;
use App\Mail\SyllabusDemoMail;
use App\Models\Feedback;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

/**
 * Practical-exam controller for UNIT I-VI.
 *
 * MVC flow:
 * Route -> Controller method -> Model/DB operation -> Blade view/Response.
 * Existing CXM models such as Feedback and Ticket are reused here to show
 * clear separation between Models, Views, and Controllers.
 */
class SyllabusController extends Controller
{
    public function __construct()
    {
        // UNIT III: Controller middleware example.
        // Only logged-in users can access the upload/session/mail demo.
        $this->middleware('auth')->only([
            'contactForm',
            'submitContact',
            'sessionDemo',
            'clearSession',
            'queryBuilderCreate',
            'queryBuilderUpdate',
            'queryBuilderDelete',
        ]);
    }

    public function index(): View
    {
        // UNIT I: Passing model data to a view through a controller.
        return view('syllabus.index', [
            'laravelFeatures' => [
                'Routing in routes/web.php and routes/api.php',
                'Controllers in app/Http/Controllers',
                'Eloquent models in app/Models',
                'Blade views in resources/views',
                'Migrations and seeders in database',
                'Breeze authentication and middleware',
            ],
            'latestFeedback' => Feedback::with('user')->latest()->take(3)->get(),
            'latestTickets' => Ticket::with('user')->latest()->take(3)->get(),
        ]);
    }

    public function showTicket(Ticket $ticket): View
    {
        // UNIT II: Route model binding uses the {ticket} route parameter.
        return view('syllabus.route-parameter', [
            'ticket' => $ticket->load('user'),
        ]);
    }

    public function jsonResponse(): JsonResponse
    {
        // UNIT II: JSON response example for AJAX/API-like behavior.
        return response()->json([
            'project' => 'Customer Experience Management System',
            'concept' => 'JSON response',
            'feedback_count' => Feedback::count(),
            'ticket_count' => Ticket::count(),
        ]);
    }

    public function headerCookieResponse(): Response
    {
        // UNIT II + IV: Custom header and cookie response.
        return response('Header and cookie added for syllabus demo.')
            ->header('X-CXM-Syllabus', 'Unit-II-Response-Headers')
            ->cookie('cxm_demo_cookie', 'Laravel Cookie Demo', 30);
    }

    public function redirectToNamedRoute(): RedirectResponse
    {
        // UNIT II: Redirect to a named route.
        return redirect()->route('syllabus.index')->with('success', 'Redirected to a named route.');
    }

    public function redirectToControllerAction(): RedirectResponse
    {
        // UNIT II: Redirect to a controller action.
        return redirect()->action([self::class, 'index'])->with('success', 'Redirected to a controller action.');
    }

    public function contactForm(Request $request): View
    {
        // UNIT IV: Cookie retrieval example.
        $cookieValue = $request->cookie('cxm_demo_cookie', 'No demo cookie found.');

        return view('syllabus.contact', compact('cookieValue'));
    }

    public function submitContact(SyllabusContactRequest $request): RedirectResponse
    {
        // UNIT IV: Get validated form input and handle file upload.
        $data = $request->validated();

        if ($request->hasFile('attachment')) {
            $data['attachment_path'] = $request->file('attachment')->store('syllabus-uploads', 'public');
        }

        // UNIT IV: Mail class simulation. MAIL_MAILER=log writes this mail to the log.
        Mail::to($data['email'])->send(new SyllabusDemoMail($data));

        // UNIT IV: Session store/retrieve demonstration.
        session(['last_contact_name' => $data['name']]);

        return redirect()
            ->route('syllabus.contact')
            ->withInput()
            ->with('success', 'Form validated, file handled, session stored, and email simulated.');
    }

    public function sessionDemo(): View
    {
        // UNIT IV: Retrieve session data.
        return view('syllabus.session', [
            'lastContactName' => session('last_contact_name', 'No session value stored yet.'),
        ]);
    }

    public function clearSession(): RedirectResponse
    {
        // UNIT IV: Delete session data.
        session()->forget('last_contact_name');

        return redirect()->route('syllabus.session')->with('success', 'Session value deleted.');
    }

    public function locale(string $locale): RedirectResponse
    {
        // UNIT IV: Localization demo route. In a real app this can be middleware.
        abort_unless(in_array($locale, ['en', 'hi'], true), 404);
        session(['locale' => $locale]);
        App::setLocale($locale);

        return redirect()->route('syllabus.index')->with('success', __('messages.locale_changed'));
    }

    public function queryBuilderDemo(): View
    {
        // UNIT VI: Query Builder read example using DB facade.
        $feedbackRows = DB::table('feedbacks')
            ->select('id', 'rating', 'sentiment', 'created_at')
            ->latest()
            ->limit(5)
            ->get();

        return view('syllabus.query-builder', compact('feedbackRows'));
    }

    public function queryBuilderCreate(Request $request): RedirectResponse
    {
        // UNIT VI: Query Builder create example.
        $id = DB::table('feedbacks')->insertGetId([
            'user_id' => $request->user()->id,
            'rating' => 3,
            'comment' => 'Query Builder demo feedback row.',
            'sentiment' => 'neutral',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('syllabus.query-builder')
            ->with('success', 'Query Builder inserted feedback row #'.$id.'.');
    }

    public function queryBuilderUpdate(int $feedback): RedirectResponse
    {
        // UNIT VI: Query Builder update example.
        DB::table('feedbacks')
            ->where('id', $feedback)
            ->update([
                'comment' => 'Updated through Query Builder demo.',
                'updated_at' => now(),
            ]);

        return redirect()->route('syllabus.query-builder')->with('success', 'Query Builder updated a feedback row.');
    }

    public function queryBuilderDelete(int $feedback): RedirectResponse
    {
        // UNIT VI: Query Builder delete example.
        DB::table('feedbacks')->where('id', $feedback)->delete();

        return redirect()->route('syllabus.query-builder')->with('success', 'Query Builder deleted a feedback row.');
    }
}
