<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Counseling Session Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><dt class="text-sm font-medium text-gray-500">Worker</dt><dd class="text-sm">{{ $session->user->full_name ?? 'N/A' }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Counselor</dt><dd class="text-sm">{{ $session->counselor->full_name ?? 'N/A' }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Type</dt><dd class="text-sm">{{ $session->session_type }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Date</dt><dd class="text-sm">{{ $session->session_date->format('d M Y H:i') }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Follow-up Needed</dt><dd class="text-sm">{{ $session->follow_up_needed ? 'Yes' : 'No' }}</dd></div>
                    @if($session->next_session_date)
                    <div><dt class="text-sm font-medium text-gray-500">Next Session</dt><dd class="text-sm">{{ $session->next_session_date->format('d M Y') }}</dd></div>
                    @endif
                    @if($session->notes)
                    <div class="md:col-span-2"><dt class="text-sm font-medium text-gray-500">Notes</dt><dd class="text-sm">{{ $session->notes }}</dd></div>
                    @endif
                    @if($session->outcome)
                    <div class="md:col-span-2"><dt class="text-sm font-medium text-gray-500">Outcome</dt><dd class="text-sm">{{ $session->outcome }}</dd></div>
                    @endif
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>