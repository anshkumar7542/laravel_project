<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;

class AdminFeedbackController extends Controller
{
    public function index(Request $request)
    {
        // Unit III: Admin route group + controller method for secure feedback listing.
        // Unit VI: Eloquent with relationship eager loading.
        $feedback = Feedback::with('user')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->where('comment', 'like', '%'.$request->search.'%')
                        ->orWhereHas('user', function ($query) use ($request) {
                            $query->where('name', 'like', '%'.$request->search.'%')
                                ->orWhere('email', 'like', '%'.$request->search.'%');
                        });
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

        return view('admin.feedback.index', compact('feedback'));
    }

    public function show(Feedback $feedback)
    {
        return view('admin.feedback.show', compact('feedback'));
    }
}
