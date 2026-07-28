@props(['items' => []])

<div class="w-full md:w-64 bg-white shadow-sm sm:rounded-lg p-6 mb-6 md:mb-0 md:mr-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-6">Quick Links</h3>
    <nav class="space-y-2">
        @forelse($items as $item)
            <a href="{{ $item['url'] }}" 
               class="block px-4 py-3 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 transition ease-in-out duration-150 text-sm font-medium border-l-4 {{ request()->is(str_replace(url('/'), '', $item['url']) . '*') ? 'border-indigo-600 bg-indigo-50 text-indigo-700' : 'border-transparent' }}">
                {{ $item['label'] }}
            </a>
        @empty
            <p class="text-gray-500 text-sm">No quick links available.</p>
        @endforelse
    </nav>
</div>
