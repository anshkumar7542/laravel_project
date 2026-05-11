<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index(Request $request)
    {
        // Unit II + IV: Retrieve query-string request data for search/filter.
        // Unit VI: Main module uses Eloquent ORM for database reads.
        $feedback = Feedback::where('user_id', $request->user()->id)
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->where('comment', 'like', '%'.$request->search.'%')
                        ->orWhere('product', 'like', '%'.$request->search.'%');
                });
            })
            ->when($request->filled('sentiment'), function ($query) use ($request) {
                $query->where('sentiment', $request->sentiment);
            })
            ->when($request->filled('rating'), function ($query) use ($request) {
                $query->where('rating', $request->rating);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('feedback.index', compact('feedback'));
    }

    public function create()
    {
        // Unit III: Controller returns a Blade form view.
        return view('feedback.create');
    }

    public function store(Request $request)
    {
        // Unit IV + V: Request input retrieval, CSRF-protected form, and validation.
        $data = $request->validate([
            'product' => ['required', 'string', 'max:120'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string'],
        ]);

        // Unit VI: Store feedback through Eloquent ORM after classification.
        $data['sentiment'] = Feedback::detectSentiment((int) $data['rating'], $data['comment']);
        $request->user()->feedback()->create($data);

        return redirect()->route('feedback.index')->with('success', 'Feedback submitted successfully.');
    }

    public function show(Request $request, Feedback $feedback)
    {
        // Unit II + III: Route parameter with model binding and authorization check.
        abort_unless($feedback->user_id === $request->user()->id, 403);

        return view('feedback.show', compact('feedback'));
    }

    public function edit(Request $request, Feedback $feedback)
    {
        abort_unless($feedback->user_id === $request->user()->id, 403);

        return view('feedback.edit', compact('feedback'));
    }

    public function update(Request $request, Feedback $feedback)
    {
        // Unit V: PUT/PATCH form request validation and old input support in Blade.
        abort_unless($feedback->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'product' => ['required', 'string', 'max:120'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string'],
        ]);

        $data['sentiment'] = Feedback::detectSentiment((int) $data['rating'], $data['comment']);
        $feedback->update($data);

        return redirect()->route('feedback.index')->with('success', 'Feedback updated successfully.');
    }

    public function destroy(Request $request, Feedback $feedback)
    {
        // Unit V + VI: DELETE method field in Blade triggers Eloquent deletion.
        abort_unless($feedback->user_id === $request->user()->id, 403);

        $feedback->delete();

        return redirect()->route('feedback.index')->with('success', 'Feedback deleted successfully.');
    }
}
