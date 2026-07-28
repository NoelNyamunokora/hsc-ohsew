<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('TB Exposure Management') }} — {{ $exposure->exposure_number }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <!-- Exposure Info -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Exposure Summary</h3>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><dt class="text-sm font-medium text-gray-500">Worker</dt><dd class="text-sm">{{ $exposure->exposed_first_name }} {{ $exposure->exposed_last_name }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Facility</dt><dd class="text-sm">{{ optional($exposure->facility)->name }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Exposure Date</dt><dd class="text-sm">{{ $exposure->exposure_date?->format('d M Y') }}</dd></div>
                    <div><dt class="text-sm font-medium text-gray-500">Description</dt><dd class="text-sm">{{ $exposure->description }}</dd></div>
                </dl>
            </div>

            <!-- TB Management Form -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">TB Management</h3>

                <form action="{{ route('oh.tb-exposures.update', $exposure) }}" method="POST">
                    @csrf
                    <!-- Screening -->
                    <h4 class="font-semibold text-gray-700 mb-2">Screening</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div>
                            <x-input-label for="tb_screening_date" :value="__('Date')" />
                            <x-text-input id="tb_screening_date" name="tb_screening_date" type="date" class="mt-1 block w-full"
                                value="{{ optional($exposure->tb_screening_date)->format('Y-m-d') }}" />
                        </div>
                        <div>
                            <x-input-label for="tb_screening_method" :value="__('Method')" />
                            <select id="tb_screening_method" name="tb_screening_method" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">-- Select --</option>
                                <option value="TST" {{ $exposure->tb_screening_method == 'TST' ? 'selected' : '' }}>TST</option>
                                <option value="IGRA" {{ $exposure->tb_screening_method == 'IGRA' ? 'selected' : '' }}>IGRA</option>
                            </select>
                        </div>
                        <div>
                            <x-input-label for="tb_screening_result" :value="__('Result')" />
                            <select id="tb_screening_result" name="tb_screening_result" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">-- Select --</option>
                                <option value="positive" {{ $exposure->tb_screening_result == 'positive' ? 'selected' : '' }}>Positive</option>
                                <option value="negative" {{ $exposure->tb_screening_result == 'negative' ? 'selected' : '' }}>Negative</option>
                            </select>
                        </div>
                    </div>

                    <!-- Chest X‑ray -->
                    <h4 class="font-semibold text-gray-700 mb-2">Chest X‑ray</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <x-input-label for="chest_xray_date" :value="__('Date')" />
                            <x-text-input id="chest_xray_date" name="chest_xray_date" type="date" class="mt-1 block w-full"
                                value="{{ optional($exposure->chest_xray_date)->format('Y-m-d') }}" />
                        </div>
                        <div>
                            <x-input-label for="chest_xray_result" :value="__('Result')" />
                            <select id="chest_xray_result" name="chest_xray_result" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">-- Select --</option>
                                <option value="normal" {{ $exposure->chest_xray_result == 'normal' ? 'selected' : '' }}>Normal</option>
                                <option value="abnormal" {{ $exposure->chest_xray_result == 'abnormal' ? 'selected' : '' }}>Abnormal</option>
                            </select>
                        </div>
                    </div>

                    <!-- Sputum -->
                    <h4 class="font-semibold text-gray-700 mb-2">Sputum Test</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <x-input-label for="sputum_test_date" :value="__('Date')" />
                            <x-text-input id="sputum_test_date" name="sputum_test_date" type="date" class="mt-1 block w-full"
                                value="{{ optional($exposure->sputum_test_date)->format('Y-m-d') }}" />
                        </div>
                        <div>
                            <x-input-label for="sputum_result" :value="__('Result')" />
                            <select id="sputum_result" name="sputum_result" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">-- Select --</option>
                                <option value="positive" {{ $exposure->sputum_result == 'positive' ? 'selected' : '' }}>Positive</option>
                                <option value="negative" {{ $exposure->sputum_result == 'negative' ? 'selected' : '' }}>Negative</option>
                            </select>
                        </div>
                    </div>

                    <!-- Culture -->
                    <h4 class="font-semibold text-gray-700 mb-2">Culture Test</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <x-input-label for="culture_test_date" :value="__('Date')" />
                            <x-text-input id="culture_test_date" name="culture_test_date" type="date" class="mt-1 block w-full"
                                value="{{ optional($exposure->culture_test_date)->format('Y-m-d') }}" />
                        </div>
                        <div>
                            <x-input-label for="culture_result" :value="__('Result')" />
                            <select id="culture_result" name="culture_result" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">-- Select --</option>
                                <option value="positive" {{ $exposure->culture_result == 'positive' ? 'selected' : '' }}>Positive</option>
                                <option value="negative" {{ $exposure->culture_result == 'negative' ? 'selected' : '' }}>Negative</option>
                            </select>
                        </div>
                    </div>

                    <!-- Treatment -->
                    <h4 class="font-semibold text-gray-700 mb-2">TB Treatment</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div>
                            <x-input-label for="tb_treatment_start" :value="__('Start Date')" />
                            <x-text-input id="tb_treatment_start" name="tb_treatment_start" type="date" class="mt-1 block w-full"
                                value="{{ optional($exposure->tb_treatment_start)->format('Y-m-d') }}" />
                        </div>
                        <div>
                            <x-input-label for="tb_treatment_end" :value="__('End Date')" />
                            <x-text-input id="tb_treatment_end" name="tb_treatment_end" type="date" class="mt-1 block w-full"
                                value="{{ optional($exposure->tb_treatment_end)->format('Y-m-d') }}" />
                        </div>
                        <div>
                            <x-input-label for="tb_treatment_regimen" :value="__('Regimen')" />
                            <x-text-input id="tb_treatment_regimen" name="tb_treatment_regimen" class="mt-1 block w-full"
                                value="{{ $exposure->tb_treatment_regimen }}" placeholder="e.g., 2HRZE/4HR" />
                        </div>
                    </div>

                    <!-- Clearance -->
                    <h4 class="font-semibold text-gray-700 mb-2">Clearance</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <x-input-label for="tb_clearance_date" :value="__('Clearance Date')" />
                            <x-text-input id="tb_clearance_date" name="tb_clearance_date" type="date" class="mt-1 block w-full"
                                value="{{ optional($exposure->tb_clearance_date)->format('Y-m-d') }}" />
                        </div>
                        <div>
                            <x-input-label for="tb_clearance_status" :value="__('Status')" />
                            <select id="tb_clearance_status" name="tb_clearance_status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">-- Select --</option>
                                <option value="cleared" {{ $exposure->tb_clearance_status == 'cleared' ? 'selected' : '' }}>Cleared</option>
                                <option value="not_cleared" {{ $exposure->tb_clearance_status == 'not_cleared' ? 'selected' : '' }}>Not Cleared</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-6 text-right">
                        <button type="submit" class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700">
                            Update TB Data
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>