<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Wellness Program') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('oh.wellness.programs.update', $program) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="name" :value="__('Program Name')" />
                            <x-text-input id="name" name="name" class="mt-1 block w-full" value="{{ $program->name }}" required />
                        </div>
                        <div>
                            <x-input-label for="facility_id" :value="__('Facility (optional)')" />
                            <select id="facility_id" name="facility_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">-- All Facilities --</option>
                                @foreach($facilities as $f)
                                    <option value="{{ $f->id }}" {{ $program->facility_id == $f->id ? 'selected' : '' }}>{{ $f->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="start_date" :value="__('Start Date')" />
                            <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full" value="{{ $program->start_date->format('Y-m-d') }}" required />
                        </div>
                        <div>
                            <x-input-label for="end_date" :value="__('End Date')" />
                            <x-text-input id="end_date" name="end_date" type="date" class="mt-1 block w-full" value="{{ optional($program->end_date)->format('Y-m-d') }}" />
                        </div>
                        <div>
                            <x-input-label for="status" :value="__('Status')" />
                            <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                <option value="active" {{ $program->status == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="completed" {{ $program->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $program->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="description" :value="__('Description')" />
                            <textarea id="description" name="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ $program->description }}</textarea>
                        </div>
                    </div>
                    <div class="mt-6 text-right">
                        <button type="submit" class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700">
                            Update Program
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>