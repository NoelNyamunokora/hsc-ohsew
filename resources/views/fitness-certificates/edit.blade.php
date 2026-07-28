<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Fitness Certificate') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('oh.certificates.update', $certificate) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="user_id" :value="__('Health Worker')" />
                            <select id="user_id" name="user_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                @foreach($workers as $worker)
                                    <option value="{{ $worker->id }}" {{ $certificate->user_id == $worker->id ? 'selected' : '' }}>{{ $worker->full_name }}</option>
                                @endforeach
                            </select>
                            @error('user_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <x-input-label for="occupational_health_record_id" :value="__('Linked Health Record (optional)')" />
                            <select id="occupational_health_record_id" name="occupational_health_record_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">-- None --</option>
                                @foreach($healthRecords as $record)
                                    <option value="{{ $record->id }}" {{ $certificate->occupational_health_record_id == $record->id ? 'selected' : '' }}>
                                        {{ $record->user->full_name }} – {{ $record->examination_date->format('d M Y') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="certificate_number" :value="__('Certificate Number')" />
                            <x-text-input id="certificate_number" name="certificate_number" class="mt-1 block w-full" value="{{ $certificate->certificate_number }}" required />
                            @error('certificate_number') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <x-input-label for="issue_date" :value="__('Issue Date')" />
                            <x-text-input id="issue_date" name="issue_date" type="date" class="mt-1 block w-full" value="{{ $certificate->issue_date->format('Y-m-d') }}" required />
                        </div>
                        <div>
                            <x-input-label for="expiry_date" :value="__('Expiry Date')" />
                            <x-text-input id="expiry_date" name="expiry_date" type="date" class="mt-1 block w-full" value="{{ $certificate->expiry_date->format('Y-m-d') }}" required />
                        </div>
                        <div>
                            <x-input-label for="status" :value="__('Status')" />
                            <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                <option value="valid" {{ $certificate->status == 'valid' ? 'selected' : '' }}>Valid</option>
                                <option value="expired" {{ $certificate->status == 'expired' ? 'selected' : '' }}>Expired</option>
                                <option value="revoked" {{ $certificate->status == 'revoked' ? 'selected' : '' }}>Revoked</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="conditions" :value="__('Conditions / Restrictions')" />
                            <textarea id="conditions" name="conditions" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ $certificate->conditions }}</textarea>
                        </div>
                    </div>
                    <div class="mt-6 text-right">
                        <button type="submit" class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700">
                            Update Certificate
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>