<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PublicIncidentTrackingController extends Controller
{
    /**
     * Show case tracking page (public - no login required).
     */
    public function showTrackingPage()
    {
        return view('incidents.track');
    }

    /**
     * Track incident by case number (public).
     */
    public function trackIncident(Request $request)
    {
        $request->validate([
            'incident_number' => ['required', 'string'],
            'worker_phone' => ['required', 'string'], // For verification
        ]);

        $incident = Incident::where('incident_number', $request->incident_number)
            ->where('worker_phone', $request->worker_phone)
            ->first();

        if (!$incident) {
            return back()->with('error', 'Incident not found. Please check your incident number and phone number.');
        }

        return view('incidents.track-details', compact('incident'));
    }

    /**
     * Upload medical report (worker uploads themselves).
     */
    public function workerUploadMedicalReport(Request $request, $incidentNumber)
    {
        $request->validate([
            'worker_phone' => ['required', 'string'],
            'medical_report_files.*' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'], // 10MB
        ]);

        $incident = Incident::where('incident_number', $incidentNumber)
            ->where('worker_phone', $request->worker_phone)
            ->first();

        if (!$incident) {
            return back()->with('error', 'Incident not found or phone number does not match.');
        }

        // Check if incident is awaiting medical report OR awaiting additional documents from HR
        if ($incident->status === 'awaiting_medical_report') {
            // Worker uploading initial medical report
            $uploadedFiles = [];
            
            if ($request->hasFile('medical_report_files')) {
                foreach ($request->file('medical_report_files') as $file) {
                    $path = $file->store('medical-reports/' . $incident->id, 'public');
                    $uploadedFiles[] = [
                        'path' => $path,
                        'original_name' => $file->getClientOriginalName(),
                        'size' => $file->getSize(),
                        'uploaded_at' => now()->toDateTimeString(),
                        'uploaded_by' => 'worker',
                    ];
                }
            }

            $incident->update([
                'medical_report_uploaded' => true,
                'medical_report_uploaded_at' => now(),
                'medical_report_uploaded_by' => null, // Worker (no user ID since not logged in)
                'medical_report_files' => $uploadedFiles,
                'status' => 'pending_supervisor_approval', // NEW STATUS - waiting for supervisor to acknowledge
            ]);

            // TODO: Notify supervisor that worker has uploaded medical report

            return back()->with('success', 'Medical report uploaded successfully! Your supervisor will review and forward to HR.');
        } 
        elseif ($incident->status === 'awaiting_additional_documents') {
            // Worker uploading additional documents requested by HR
            $existingFiles = $incident->medical_report_files ?? [];
            
            if ($request->hasFile('medical_report_files')) {
                foreach ($request->file('medical_report_files') as $file) {
                    $path = $file->store('medical-reports/' . $incident->id, 'public');
                    $existingFiles[] = [
                        'path' => $path,
                        'original_name' => $file->getClientOriginalName(),
                        'size' => $file->getSize(),
                        'uploaded_at' => now()->toDateTimeString(),
                        'uploaded_by' => 'worker_additional',
                        'requested_by_hr' => true,
                    ];
                }
            }

            $incident->update([
                'medical_report_files' => $existingFiles,
                'status' => 'hr_acknowledged', // Return to HR acknowledged state for review
            ]);

            // TODO: Notify HR that worker has uploaded requested documents

            return back()->with('success', 'Additional documents uploaded successfully! HR will review and process your case.');
        }
        else {
            return back()->with('error', 'This incident is not awaiting documents at this time.');
        }
    }

    /**
     * Download medical report file (for verification).
     */
    public function downloadMedicalReport(Request $request, $incidentNumber, $fileIndex)
    {
        $request->validate([
            'worker_phone' => ['required', 'string'],
        ]);

        $incident = Incident::where('incident_number', $incidentNumber)
            ->where('worker_phone', $request->worker_phone)
            ->first();

        if (!$incident || !$incident->medical_report_files) {
            abort(404);
        }

        $files = $incident->medical_report_files;
        
        if (!isset($files[$fileIndex])) {
            abort(404);
        }

        $file = $files[$fileIndex];
        
        return Storage::disk('public')->download($file['path'], $file['original_name']);
    }
}
