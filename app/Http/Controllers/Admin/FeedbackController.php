<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Models\MaintenanceTask;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    public function index(Request $request): View
    {
        $feedback = Feedback::with(['guest', 'reservation'])
            ->when($request->filled('rating'), fn ($q) => $q->where('rating', $request->integer('rating')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('needs_follow_up'), fn ($q) => $q->where('needs_follow_up', $request->boolean('needs_follow_up')))
            ->orderByDesc('submitted_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.feedback.index', [
            'feedback' => $feedback,
            'statuses' => ['new' => 'New', 'reviewed' => 'Reviewed', 'published' => 'Published'],
            'filters' => $request->only('rating', 'status', 'needs_follow_up'),
        ]);
    }

    public function show(Feedback $feedback): View
    {
        $feedback->load(['reservation', 'guest']);

        return view('admin.feedback.show', [
            'feedback' => $feedback,
            'statuses' => ['new' => 'New', 'reviewed' => 'Reviewed', 'published' => 'Published'],
        ]);
    }

    public function edit(Feedback $feedback): View
    {
        return $this->show($feedback);
    }

    public function update(Request $request, Feedback $feedback): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['new', 'reviewed', 'published'])],
            'published' => ['nullable', 'boolean'],
            'needs_follow_up' => ['nullable', 'boolean'],
        ]);

        $feedback->status = $data['status'];
        $feedback->published = $request->boolean('published');
        $feedback->needs_follow_up = $request->boolean('needs_follow_up');
        $feedback->save();

        audit_log('feedback.updated', $feedback, 'Moderated feedback for '.$feedback->guest_name);

        return redirect()->route('admin.feedback.show', $feedback)
            ->with('success', 'Feedback updated.');
    }

    public function destroy(Feedback $feedback): RedirectResponse
    {
        audit_log('feedback.deleted', $feedback, 'Deleted feedback from '.$feedback->guest_name);
        $feedback->delete();

        return redirect()->route('admin.feedback.index')
            ->with('success', 'Feedback deleted.');
    }

    public function followUp(Request $request, Feedback $feedback): RedirectResponse
    {
        MaintenanceTask::create([
            'title' => 'Follow up: '.(Str::limit((string) $feedback->comments, 60) ?: 'Guest feedback'),
            'category' => 'other',
            'priority' => 'medium',
            'status' => 'open',
            'description' => $feedback->comments,
            'reported_by' => $request->user()->id,
            'created_by' => $request->user()->id,
        ]);

        $feedback->needs_follow_up = true;
        $feedback->status = 'reviewed';
        $feedback->save();

        audit_log('feedback.follow_up', $feedback, 'Maintenance follow-up created from feedback');

        return back()->with('success', 'Maintenance follow-up task created.');
    }
}
