<?php

namespace App\Http\Controllers;

use App\Models\CounselingSession;
use App\Models\User;
use Illuminate\Http\Request;

class CounselingSessionController extends Controller
{
    public function index()
    {
        $sessions = CounselingSession::with(['user', 'counselor'])
            ->latest('session_date')
            ->paginate(20);
        return view('wellness.counseling.index', compact('sessions'));
    }

    public function create()
    {
        $workers = User::where('status', 'active')->orderBy('last_name')->get();
        $counselors = User::role('Occupational Health Officer')->where('status', 'active')->orderBy('last_name')->get();
        return view('wellness.counseling.create', compact('workers', 'counselors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'           => 'required|exists:users,id',
            'counselor_user_id' => 'required|exists:users,id',
            'session_date'      => 'required|date',
            'session_type'      => 'required|in:individual,group,crisis',
            'notes'             => 'nullable|string',
            'outcome'           => 'nullable|string',
            'follow_up_needed'  => 'boolean',
            'next_session_date' => 'nullable|date',
        ]);

        CounselingSession::create($validated);

        return redirect()->route('oh.wellness.counseling.index')
            ->with('success', 'Counseling session recorded.');
    }

    public function show(CounselingSession $session)
    {
        $session->load(['user', 'counselor']);
        return view('wellness.counseling.show', compact('session'));
    }

    public function edit(CounselingSession $session)
    {
        $workers = User::where('status', 'active')->orderBy('last_name')->get();
        $counselors = User::role('Occupational Health Officer')->where('status', 'active')->orderBy('last_name')->get();
        return view('wellness.counseling.edit', compact('session', 'workers', 'counselors'));
    }

    public function update(Request $request, CounselingSession $session)
    {
        $validated = $request->validate([
            'user_id'           => 'required|exists:users,id',
            'counselor_user_id' => 'required|exists:users,id',
            'session_date'      => 'required|date',
            'session_type'      => 'required|in:individual,group,crisis',
            'notes'             => 'nullable|string',
            'outcome'           => 'nullable|string',
            'follow_up_needed'  => 'boolean',
            'next_session_date' => 'nullable|date',
        ]);

        $session->update($validated);

        return redirect()->route('oh.wellness.counseling.index')
            ->with('success', 'Counseling session updated.');
    }

    public function destroy(CounselingSession $session)
    {
        $session->delete();
        return redirect()->route('oh.wellness.counseling.index')
            ->with('success', 'Counseling session deleted.');
    }
}