<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Counseling Session') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('oh.wellness.counseling.update', $session) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="user_id" :value="__('Health Worker')" />
                            <select id="user_id" name="user_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                @foreach($workers as $worker)
                                    <option value="{{ $worker->id }}" {{ $session->user_id == $worker->id ? 'selected' : '' }}>{{ $worker->full_name }}</option>
                                @endforeach
                            </select>
                            @error('user_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <x-input-label for="counselor_user_id" :value="__('Counselor')" />
                            <select id="counselor_user_id" name="counselor_user_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                @foreach($counselors as $c)
                                    <option value="{{ $c->id }}" {{ $session->counselor_user_id == $c->id ? 'selected' : '' }}>{{ $c->full_name }}</option>
                                @endforeach
                            </select>
                            @error('counselor_user_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <x-input-label for="session_date" :value="__('Session Date & Time')" />
                            <x-text-input id="session_date" name="session_date" type="datetime-local" class="mt-1 block w-full" value="{{ $session->session_date->format('Y-m-d\TH:i') }}" required />
                        </div>
                        <div>
                            <x-input-label for="session_type" :value="__('Session Type')" />
                            <select id="session_type" name="session_type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                <option value="individual" {{ $session->session_type == 'individual' ? 'selected' : '' }}>Individual</option>
                                <option value="group" {{ $session->session_type == 'group' ? 'selected' : '' }}>Group</option>
                                <option value="crisis" {{ $session->session_type == 'crisis' ? 'selected' : '' }}>Crisis</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="notes" :value="__('Notes')" />
                            <textarea id="notes" name="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ $session->notes }}</textarea>
                        </div>
                        <div>
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="follow_up_needed" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm" {{ $session->follow_up_needed ? 'checked' : '' }}>
                                <span class="ml-2 text-sm text-gray-600">Follow-up Needed</span>
                            </label>
                        </div>
                        <div>
                            <x-input-label for="next_session_date" :value="__('Next Session Date')" />
                            <x-text-input id="next_session_date" name="next_session_date" type="date" class="mt-1 block w-full" value="{{ optional($session->next_session_date)->format('Y-m-d') }}" />
                        </div>
                    </div>
                    <div class="mt-6 text-right">
                        <button type="submit" class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700">
                            Update Session
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>