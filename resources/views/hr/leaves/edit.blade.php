@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-2xl">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">
            <i class="fas fa-edit text-amber-600 mr-3"></i>Edit Injury Leave Record
        </h1>
        <p class="text-gray-600 mt-2">Update leave details for {{ $leave->user->first_name }} {{ $leave->user->last_name }}</p>
    </div>

    <form method="POST" action="{{ route('hr.leaves.update', $leave) }}" class="bg-white rounded-lg shadow-md p-6 space-y-6">
        @csrf
        @method('PUT')

        <!-- Employee Selection -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-user text-gray-600 mr-1"></i>Employee
            </label>
            <select name="user_id" required
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-amber-500 focus:border-amber-500">
                <option value="">Select an employee...</option>
                @foreach($employees as $employee)
                    <option value="{{ $employee->id }}" {{ old('user_id', $leave->user_id) == $employee->id ? 'selected' : '' }}>
                        {{ $employee->first_name }} {{ $employee->last_name }} ({{ $employee->email }})
                    </option>
                @endforeach
            </select>
            @error('user_id')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Related Incident -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-triangle-exclamation text-gray-600 mr-1"></i>Related Incident (Optional)
            </label>
            <select name="incident_id"
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-amber-500 focus:border-amber-500">
                <option value="">No incident</option>
                @foreach($incidents as $incident)
                    <option value="{{ $incident->id }}" {{ old('incident_id', $leave->incident_id) == $incident->id ? 'selected' : '' }}>
                        {{ $incident->incident_number }} - {{ $incident->worker_first_name }} {{ $incident->worker_last_name }}
                    </option>
                @endforeach
            </select>
            @error('incident_id')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Start Date -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-calendar text-gray-600 mr-1"></i>Start Date
            </label>
            <input type="date" name="start_date" required
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-amber-500 focus:border-amber-500"
                value="{{ old('start_date', $leave->start_date->format('Y-m-d')) }}">
            @error('start_date')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- End Date -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-calendar-check text-gray-600 mr-1"></i>End Date (Optional)
            </label>
            <input type="date" name="end_date"
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-amber-500 focus:border-amber-500"
                value="{{ old('end_date', optional($leave->end_date)->format('Y-m-d')) }}">
            @error('end_date')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Status -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-info-circle text-gray-600 mr-1"></i>Status
            </label>
            <select name="status" required
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-amber-500 focus:border-amber-500">
                <option value="">Select status...</option>
                <option value="active" {{ old('status', $leave->status) === 'active' ? 'selected' : '' }}>Active</option>
                <option value="completed" {{ old('status', $leave->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="extended" {{ old('status', $leave->status) === 'extended' ? 'selected' : '' }}>Extended</option>
            </select>
            @error('status')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Notes -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-comment text-gray-600 mr-1"></i>Notes (Optional)
            </label>
            <textarea name="notes" rows="3"
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-amber-500 focus:border-amber-500"
                placeholder="Add any relevant notes...">{{ old('notes', $leave->notes) }}</textarea>
            @error('notes')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Buttons -->
        <div class="flex gap-4">
            <button type="submit" class="px-6 py-2 bg-amber-600 text-white rounded-md hover:bg-amber-700 transition inline-flex items-center gap-2">
                <i class="fas fa-save"></i> Update Leave Record
            </button>
            <a href="{{ route('hr.leaves.show', $leave) }}" class="px-6 py-2 bg-gray-400 text-white rounded-md hover:bg-gray-500 transition inline-flex items-center gap-2">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
    </form>
</div>
@endsection
