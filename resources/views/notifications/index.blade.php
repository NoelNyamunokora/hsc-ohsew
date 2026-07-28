<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Notifications') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if($notifications->isEmpty())
                    <p class="text-gray-500">No notifications.</p>
                @else
                    <div class="mb-4">
                        <a href="{{ route('notifications.markAllAsRead') }}" class="text-sm text-indigo-600 hover:text-indigo-900">
                            Mark all as read
                        </a>
                    </div>
                    <ul class="divide-y divide-gray-200">
                        @foreach($notifications as $notification)
                            <li class="py-4 flex justify-between items-start {{ $notification->read_at ? 'opacity-50' : '' }}">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ $notification->data['message'] ?? 'Notification' }}
                                    </p>
                                    <p class="text-xs text-gray-500">{{ $notification->created_at->diffForHumans() }}</p>
                                </div>
                                @unless($notification->read_at)
                                    <a href="{{ route('notifications.markAsRead', $notification->id) }}" class="text-xs text-indigo-600 hover:text-indigo-900">
                                        Mark read
                                    </a>
                                @endunless
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-4">
                        {{ $notifications->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>