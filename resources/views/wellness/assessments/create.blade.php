<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('New Wellness Assessment') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('oh.wellness.assessments.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="user_id" :value="__('Health Worker')" />
                            <select id="user_id" name="user_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                <option value="">-- Select --</option>
                                @foreach($workers as $worker)
                                    <option value="{{ $worker->id }}">{{ $worker->full_name }}</option>
                                @endforeach
                            </select>
                            @error('user_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <x-input-label for="assessment_type" :value="__('Assessment Type')" />
                            <select id="assessment_type" name="assessment_type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                <option value="mental_health">Mental Health</option>
                                <option value="stress">Stress</option>
                                <option value="burnout">Burnout</option>
                                <option value="general">General</option>
                            </select>
                        </div>
                        <div>
                            <x-input-label for="assessment_date" :value="__('Assessment Date')" />
                            <x-text-input id="assessment_date" name="assessment_date" type="date" class="mt-1 block w-full" required />
                        </div>
                        <div>
                            <x-input-label for="stress_score" :value="__('Stress Score (0-100)')" />
                            <x-text-input id="stress_score" name="stress_score" type="number" min="0" max="100" class="mt-1 block w-full" />
                        </div>
                        <div>
                            <x-input-label for="risk_level" :value="__('Risk Level')" />
                            <select id="risk_level" name="risk_level" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">-- None --</option>
                                <option value="low">Low</option>
                                <option value="moderate">Moderate</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                        <div>
                            <label class="inline-flex items-center mt-6">
                                <input type="checkbox" name="referral_needed" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm">
                                <span class="ml-2 text-sm text-gray-600">Referral Needed</span>
                            </label>
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="notes" :value="__('Notes')" />
                            <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                        </div>
                        <div>
                            <x-input-label for="assessed_by_user_id" :value="__('Assessed By')" />
                            <select id="assessed_by_user_id" name="assessed_by_user_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">-- Select --</option>
                                @foreach($officers as $officer)
                                    <option value="{{ $officer->id }}">{{ $officer->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mt-6 text-right">
                        <button type="submit" class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700">
                            Save Assessment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>