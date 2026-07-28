<x-guest-layout>
    <div class="max-w-2xl mx-auto py-12 text-center">
        <div class="bg-white shadow rounded-lg p-8">
            <div class="text-green-600 text-6xl mb-4">✓</div>
            <h2 class="text-2xl font-bold">Exposure Reported Successfully</h2>
            <p class="text-lg mt-2">Reference Number:</p>
            <p class="text-3xl font-bold text-indigo-600">{{ session('exposure_number') }}</p>
            <div class="mt-6 text-left bg-gray-50 p-4 rounded">
                <h3 class="font-semibold">What happens next?</h3>
                <ol class="list-decimal list-inside text-sm text-gray-600 space-y-1">
                    <li>The Occupational Health Officer will review the exposure.</li>
                    <li>If PEP was initiated, a tracking schedule will be created.</li>
                    <li>Follow-up testing and monitoring will be arranged.</li>
                </ol>
            </div>
            <a href="/" class="mt-6 inline-block text-indigo-600 hover:underline">Return Home</a>
        </div>
    </div>
</x-guest-layout>