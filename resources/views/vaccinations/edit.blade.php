<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Vaccination Record') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('oh.vaccinations.update', $vaccination) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="user_id" :value="__('Health Worker')" />
                            <select id="user_id" name="user_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                @foreach($workers as $worker)
                                    <option value="{{ $worker->id }}" {{ $vaccination->user_id == $worker->id ? 'selected' : '' }}>{{ $worker->full_name }}</option>
                                @endforeach
                            </select>
                            @error('user_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <x-input-label for="vaccine_name" :value="__('Vaccine Name')" />
                            <x-text-input id="vaccine_name" name="vaccine_name" class="mt-1 block w-full" value="{{ $vaccination->vaccine_name }}" required />
                        </div>
                        <div>
                            <x-input-label for="dose_number" :value="__('Dose Number')" />
                            <x-text-input id="dose_number" name="dose_number" type="number" min="1" class="mt-1 block w-full" value="{{ $vaccination->dose_number }}" />
                        </div>
                        <div>
                            <x-input-label for="date_administered" :value="__('Date Administered')" />
                            <x-text-input id="date_administered" name="date_administered" type="date" class="mt-1 block w-full" value="{{ $vaccination->date_administered->format('Y-m-d') }}" required />
                        </div>
                        <div>
                            <x-input-label for="next_due_date" :value="__('Next Due Date')" />
                            <x-text-input id="next_due_date" name="next_due_date" type="date" class="mt-1 block w-full" value="{{ optional($vaccination->next_due_date)->format('Y-m-d') }}" />
                        </div>
                        <div>
                            <x-input-label for="batch_number" :value="__('Batch Number')" />
                            <x-text-input id="batch_number" name="batch_number" class="mt-1 block w-full" value="{{ $vaccination->batch_number }}" />
                        </div>
                        <div>
                            <x-input-label for="administered_by" :value="__('Administered By')" />
                            <x-text-input id="administered_by" name="administered_by" class="mt-1 block w-full" value="{{ $vaccination->administered_by }}" />
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="notes" :value="__('Notes')" />
                            <textarea id="notes" name="notes" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ $vaccination->notes }}</textarea>
                        </div>
                    </div>
                    <div class="mt-6 text-right">
                        <button type="submit" class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700">
                            Update Vaccination
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>