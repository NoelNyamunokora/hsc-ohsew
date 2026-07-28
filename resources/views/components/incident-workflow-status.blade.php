@php
    use App\Services\WorkflowValidationService;
    
    $incomplete = WorkflowValidationService::getIncompleteStages($incident);
    $overdue = WorkflowValidationService::getOverdueStages($incident);
    $completion = WorkflowValidationService::getCompletionPercentage($incident);
    $timeline = WorkflowValidationService::getProgressTimeline($incident);
@endphp

<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6">
        <!-- Header with Status -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Workflow Progress</h3>
                <p class="text-sm text-gray-600">{{ $incident->incident_number }}</p>
            </div>
            <div class="text-right">
                <div class="text-3xl font-bold text-blue-600">{{ $completion }}%</div>
                <div class="text-xs text-gray-500">Complete</div>
            </div>
        </div>

        <!-- Progress Bar -->
        <div class="mb-6">
            <div class="w-full bg-gray-200 rounded-full h-3">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-3 rounded-full transition-all"
                     style="width: {{ $completion }}%">
                </div>
            </div>
        </div>

        <!-- Alerts -->
        @if($overdue->isNotEmpty())
            <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                <p class="text-sm font-semibold text-red-700 mb-3">⚠️ {{ $overdue->count() }} Stage(s) Overdue</p>
                <ul class="space-y-2">
                    @foreach($overdue as $stage)
                        <li class="text-sm text-red-600">
                            <strong>{{ $stage['name'] }}</strong>
                            <span class="text-red-500">({{ $stage['days_overdue'] }} days overdue)</span>
                            @if($stage['assigned_to'])
                                <div class="text-xs text-red-500 mt-1">Assigned to: {{ $stage['assigned_to']->full_name }}</div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($incomplete->isNotEmpty() && $completion < 50)
            <div class="mb-6 bg-orange-50 border border-orange-200 rounded-lg p-4">
                <p class="text-sm font-semibold text-orange-700 mb-3">🐢 Case is Progressing Slowly</p>
                <p class="text-sm text-orange-600 mb-3">Next stages to complete:</p>
                <ul class="space-y-1">
                    @foreach($incomplete->take(3) as $stage)
                        <li class="text-sm text-orange-600">→ {{ $stage['name'] }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Timeline View -->
        <div class="mt-6">
            <h4 class="text-sm font-bold text-gray-700 mb-4">📋 Stage Timeline</h4>
            <div class="space-y-3">
                @foreach($timeline as $index => $item)
                    <div class="flex items-start">
                        <!-- Status Indicator -->
                        <div class="flex flex-col items-center mr-4">
                            @if($item['completed'])
                                <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center text-green-600 font-bold">✓</div>
                            @else
                                <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-400">
                                    <span class="text-xs">{{ $index + 1 }}</span>
                                </div>
                            @endif
                            @if($index < count($timeline) - 1)
                                <div class="w-1 h-8 bg-gray-200 mt-1"></div>
                            @endif
                        </div>

                        <!-- Stage Info -->
                        <div class="flex-1 pt-1">
                            <p class="text-sm font-semibold text-gray-800">
                                {{ $item['name'] }}
                                @if($item['status'])
                                    <span class="text-xs text-gray-500">({{ $item['status'] }})</span>
                                @endif
                            </p>
                            @if($item['completed_at'])
                                <p class="text-xs text-green-600">✓ Completed on {{ $item['completed_at'] }}</p>
                            @else
                                <p class="text-xs text-gray-500">⏳ Awaiting completion</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Responsible Users for Incomplete Stages -->
        @if($incomplete->isNotEmpty())
            <div class="mt-6 pt-6 border-t border-gray-200">
                <h4 class="text-sm font-bold text-gray-700 mb-3">👤 Responsible for Next Steps</h4>
                <div class="space-y-2">
                    @foreach($incomplete->take(2) as $stage)
                        @php
                            $responsible = $incident->getResponsibleUser($stage['stage']);
                        @endphp
                        @if($responsible)
                            <div class="flex items-center justify-between bg-blue-50 p-3 rounded">
                                <div>
                                    <p class="text-sm font-semibold text-gray-800">{{ $stage['name'] }}</p>
                                    <p class="text-xs text-gray-600">{{ $responsible->full_name }} ({{ $responsible->getRoleNames()->first() }})</p>
                                </div>
                                @if($responsible->email)
                                    <a href="mailto:{{ $responsible->email }}" class="text-blue-600 hover:text-blue-800 text-sm font-semibold">
                                        Contact →
                                    </a>
                                @endif
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
