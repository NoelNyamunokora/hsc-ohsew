<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Occupational Health Record') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('oh.records.update', $record) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Worker -->
                        <div>
                            <x-input-label for="user_id" :value="__('Health Worker')" />
                            <select id="user_id" name="user_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                @foreach($workers as $worker)
                                    <option value="{{ $worker->id }}" {{ $record->user_id == $worker->id ? 'selected' : '' }}>{{ $worker->full_name }}</option>
                                @endforeach
                            </select>
                            @error('user_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>

                        <!-- Record Type -->
                        <div>
                            <x-input-label for="record_type" :value="__('Record Type')" />
                            <select id="record_type" name="record_type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                <option value="pre_employment" {{ $record->record_type == 'pre_employment' ? 'selected' : '' }}>Pre-employment</option>
                                <option value="periodic" {{ $record->record_type == 'periodic' ? 'selected' : '' }}>Periodic</option>
                                <option value="exit" {{ $record->record_type == 'exit' ? 'selected' : '' }}>Exit</option>
                                <option value="return_to_work" {{ $record->record_type == 'return_to_work' ? 'selected' : '' }}>Return to Work</option>
                            </select>
                            @error('record_type') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>

                        <!-- Examination Date -->
                        <div>
                            <x-input-label for="examination_date" :value="__('Examination Date')" />
                            <x-text-input id="examination_date" name="examination_date" type="date" class="mt-1 block w-full" value="{{ $record->examination_date->format('Y-m-d') }}" required />
                            @error('examination_date') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>

                        <!-- Doctor -->
                        <div>
                            <x-input-label for="doctor_user_id" :value="__('Doctor')" />
                            <select id="doctor_user_id" name="doctor_user_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                @foreach($doctors as $doctor)
                                    <option value="{{ $doctor->id }}" {{ $record->doctor_user_id == $doctor->id ? 'selected' : '' }}>{{ $doctor->full_name }}</option>
                                @endforeach
                            </select>
                            @error('doctor_user_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>

                        <!-- Findings -->
                        <div class="md:col-span-2">
                            <x-input-label for="findings" :value="__('Clinical Findings')" />
                            <textarea id="findings" name="findings" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ $record->findings }}</textarea>
                        </div>

                        <!-- Fitness Status -->
                        <div>
                            <x-input-label for="fitness_status" :value="__('Fitness Status')" />
                            <select id="fitness_status" name="fitness_status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                <option value="fit" {{ $record->fitness_status == 'fit' ? 'selected' : '' }}>Fit</option>
                                <option value="fit_with_restrictions" {{ $record->fitness_status == 'fit_with_restrictions' ? 'selected' : '' }}>Fit with Restrictions</option>
                                <option value="unfit" {{ $record->fitness_status == 'unfit' ? 'selected' : '' }}>Unfit</option>
                            </select>
                            @error('fitness_status') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>

                        <!-- Restrictions -->
                        <div>
                            <x-input-label for="restrictions" :value="__('Restrictions')" />
                            <textarea id="restrictions" name="restrictions" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ $record->restrictions }}</textarea>
                        </div>

                        <!-- Next Review Date -->
                        <div>
                            <x-input-label for="next_review_date" :value="__('Next Review Date')" />
                            <x-text-input id="next_review_date" name="next_review_date" type="date" class="mt-1 block w-full" value="{{ optional($record->next_review_date)->format('Y-m-d') }}" />
                        </div>
                    </div>

                    <div class="mt-6 text-right">
                        <button type="submit" class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700">
                            Update Record
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>