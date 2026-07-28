@php
    $checklist = [
        [
            'id' => 'board_findings_received',
            'label' => 'Medical Board findings received (hard copies)',
            'required' => true,
            'field' => 'pmd_uploaded_board_findings',
        ],
        [
            'id' => 'findings_uploaded',
            'label' => 'All findings uploaded to system with proper file format',
            'required' => true,
            'field' => 'pmd_uploaded_board_findings',
        ],
        [
            'id' => 'files_complete',
            'label' => 'All scanned documents are legible and complete',
            'required' => true,
            'field' => 'pmd_board_findings_files',
            'check' => fn($incident) => !empty($incident->pmd_board_findings_files),
        ],
        [
            'id' => 'acknowledged',
            'label' => 'Acknowledged receipt of findings in system',
            'required' => true,
            'field' => 'pmd_acknowledged_board_findings',
        ],
        [
            'id' => 'reviewed',
            'label' => 'Reviewed findings for completeness',
            'required' => true,
            'field' => 'pmd_reviewed_board_findings_completeness',
        ],
        [
            'id' => 'completeness_status',
            'label' => 'Findings marked as "Complete" for forwarding',
            'required' => true,
            'check' => fn($incident) => $incident->pmd_completeness_status === 'complete',
        ],
        [
            'id' => 'worker_details_verified',
            'label' => 'Worker details and incident information verified',
            'required' => true,
            'check' => fn($incident) => !empty($incident->worker_first_name) && !empty($incident->worker_employee_id),
        ],
        [
            'id' => 'medical_board_findings_summary',
            'label' => 'Medical Board findings summary reviewed (disablement %, fitness for duty)',
            'required' => true,
            'check' => fn($incident) => $incident->medicalBoardAssessment && !empty($incident->medicalBoardAssessment->remarks),
        ],
        [
            'id' => 'no_missing_documents',
            'label' => 'No missing or incomplete documentation in file',
            'required' => true,
            'check' => fn($incident) => $incident->pmd_completeness_status !== 'incomplete',
        ],
        [
            'id' => 'ready_for_ministry',
            'label' => 'Complete file is ready for Ministry HR processing',
            'required' => true,
            'check' => fn($incident) => true,
        ],
    ];
@endphp

<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6">
        <div class="flex items-center mb-6">
            <div class="bg-green-100 rounded-lg p-3 mr-4">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div>
                <h3 class="text-lg font-bold text-gray-800">PMD Handover Checklist</h3>
                <p class="text-sm text-gray-600">Verify all items before forwarding to Ministry HR</p>
            </div>
        </div>

        <div class="space-y-3 mb-6">
            @php
                $completedCount = 0;
                $totalCount = 0;
            @endphp

            @foreach($checklist as $item)
                @php
                    $totalCount++;
                    $isCompleted = false;

                    if (isset($item['check'])) {
                        $isCompleted = $item['check']($incident);
                    } elseif (isset($item['field'])) {
                        $isCompleted = !empty($incident->{$item['field']});
                    }

                    if ($isCompleted) {
                        $completedCount++;
                    }
                @endphp

                <div class="flex items-start p-3 rounded-lg border {{ $isCompleted ? 'border-green-200 bg-green-50' : 'border-gray-200 bg-gray-50' }}">
                    <div class="flex-shrink-0 mr-3 pt-1">
                        @if($isCompleted)
                            <div class="flex-shrink-0 inline-flex items-center justify-center h-5 w-5 rounded-full bg-green-100">
                                <svg class="h-3.5 w-3.5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        @else
                            <div class="flex-shrink-0 inline-flex items-center justify-center h-5 w-5 rounded-full border-2 border-gray-300">
                                <div class="h-2 w-2 rounded-full bg-gray-300"></div>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1">
                        <label class="text-sm font-medium {{ $isCompleted ? 'text-green-900' : 'text-gray-900' }}">
                            {{ $item['label'] }}
                            @if($item['required'])
                                <span class="text-red-500">*</span>
                            @endif
                        </label>
                    </div>
                    @if($isCompleted)
                        <div class="ml-2 text-xs text-green-600 font-semibold">✓</div>
                    @else
                        <div class="ml-2 text-xs text-gray-500">⏳</div>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Progress Summary -->
        <div class="bg-gradient-to-r from-green-50 to-blue-50 rounded-lg p-4 border border-green-200">
            <div class="flex items-center justify-between mb-3">
                <span class="text-sm font-semibold text-gray-700">Checklist Progress</span>
                <span class="text-lg font-bold text-green-600">{{ $completedCount }}/{{ $totalCount }}</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-gradient-to-r from-green-500 to-green-600 h-2 rounded-full transition-all"
                     style="width: {{ ($completedCount / $totalCount) * 100 }}%">
                </div>
            </div>
            @if($completedCount === $totalCount)
                <p class="text-sm text-green-700 font-semibold mt-3">
                    ✓ All items verified. Ready to forward to Ministry HR.
                </p>
            @else
                <p class="text-sm text-orange-700 mt-3">
                    ⏳ {{ $totalCount - $completedCount }} item(s) still need attention before forwarding
                </p>
            @endif
        </div>

        <!-- Warning for Incomplete Items -->
        @if($completedCount < $totalCount)
            <div class="mt-4 bg-orange-50 border border-orange-200 rounded-lg p-4">
                <p class="text-sm text-orange-700 font-semibold mb-2">⚠️ Cannot forward yet</p>
                <p class="text-sm text-orange-600">
                    Complete all checklist items before forwarding this case to the Ministry HR Director.
                    Forwarding incomplete documentation may delay administrative action.
                </p>
            </div>
        @endif
    </div>
</div>
