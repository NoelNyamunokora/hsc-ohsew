<?php

namespace App\Http\Controllers;

use App\Models\FitnessCertificate;
use App\Models\OccupationalHealthRecord;
use App\Models\User;
use Illuminate\Http\Request;

class FitnessCertificateController extends Controller
{
    /**
     * List all fitness certificates.
     */
    public function index()
    {
        $certificates = FitnessCertificate::with(['user', 'occupationalHealthRecord'])
            ->latest('issue_date')
            ->paginate(20);

        return view('fitness-certificates.index', compact('certificates'));
    }

    /**
     * Show form to create a new certificate.
     */
    public function create()
    {
        $workers = User::where('status', 'active')->orderBy('last_name')->get();
        $healthRecords = OccupationalHealthRecord::latest('examination_date')->get();

        return view('fitness-certificates.create', compact('workers', 'healthRecords'));
    }

    /**
     * Store a new certificate.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'                      => 'required|exists:users,id',
            'occupational_health_record_id'=> 'nullable|exists:occupational_health_records,id',
            'certificate_number'           => 'required|string|max:255|unique:fitness_certificates',
            'issue_date'                   => 'required|date',
            'expiry_date'                  => 'required|date|after:issue_date',
            'status'                       => 'required|in:valid,expired,revoked',
            'conditions'                   => 'nullable|string',
        ]);

        FitnessCertificate::create($validated);

        return redirect()->route('oh.certificates.index')
            ->with('success', 'Fitness certificate created.');
    }

    /**
     * Show a single certificate.
     */
    public function show(FitnessCertificate $certificate)
    {
        $certificate->load(['user', 'occupationalHealthRecord']);
        return view('fitness-certificates.show', compact('certificate'));
    }

    /**
     * Show form to edit a certificate.
     */
    public function edit(FitnessCertificate $certificate)
    {
        $workers = User::where('status', 'active')->orderBy('last_name')->get();
        $healthRecords = OccupationalHealthRecord::latest('examination_date')->get();

        return view('fitness-certificates.edit', compact('certificate', 'workers', 'healthRecords'));
    }

    /**
     * Update a certificate.
     */
    public function update(Request $request, FitnessCertificate $certificate)
    {
        $validated = $request->validate([
            'user_id'                      => 'required|exists:users,id',
            'occupational_health_record_id'=> 'nullable|exists:occupational_health_records,id',
            'certificate_number'           => 'required|string|max:255|unique:fitness_certificates,certificate_number,'.$certificate->id,
            'issue_date'                   => 'required|date',
            'expiry_date'                  => 'required|date|after:issue_date',
            'status'                       => 'required|in:valid,expired,revoked',
            'conditions'                   => 'nullable|string',
        ]);

        $certificate->update($validated);

        return redirect()->route('oh.certificates.index')
            ->with('success', 'Fitness certificate updated.');
    }

    /**
     * Delete a certificate.
     */
    public function destroy(FitnessCertificate $certificate)
    {
        $certificate->delete();
        return redirect()->route('oh.certificates.index')
            ->with('success', 'Fitness certificate deleted.');
    }
}