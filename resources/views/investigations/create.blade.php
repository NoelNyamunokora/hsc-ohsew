<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('New Investigation') }} — {{ $incident->incident_number }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('investigations.store', $incident) }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="start_date" value="Start Date" />
                            <x-text-input id="start_date" name="start_date" type="date" class="mt-1 block w-full" required />
                        </div>
                        <div>
                            <x-input-label for="completion_date" value="Completion Date" />
                            <x-text-input id="completion_date" name="completion_date" type="date" class="mt-1 block w-full" />
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="scope" value="Scope" />
                            <textarea id="scope" name="scope" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                        </div>
                        <div>
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="witnesses_interviewed" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm" />
                                <span class="ml-2 text-sm text-gray-600">Witnesses Interviewed</span>
                            </label>
                        </div>
                        <div>
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="site_visit_conducted" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm" id="site_visit_checkbox" />
                                <span class="ml-2 text-sm text-gray-600">Site Visit Conducted</span>
                            </label>
                        </div>
                        <div id="site_visit_findings" style="display:none;" class="md:col-span-2">
                            <x-input-label for="site_visit_findings" value="Site Visit Findings" />
                            <textarea id="site_visit_findings" name="site_visit_findings" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                        </div>
                        <div>
                            <x-input-label for="safety_protocols_followed" value="Safety Protocols Followed?" />
                            <select id="safety_protocols_followed" name="safety_protocols_followed" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">-- Select --</option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <div>
                            <x-input-label for="protocol_violations" value="Protocol Violations" />
                            <textarea id="protocol_violations" name="protocol_violations" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="root_cause_analysis" value="Root Cause Analysis" />
                            <textarea id="root_cause_analysis" name="root_cause_analysis" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required></textarea>
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="contributing_factors" value="Contributing Factors" />
                            <select id="contributing_factors" name="contributing_factors[]" multiple class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="Equipment failure">Equipment failure</option>
                                <option value="Human error">Human error</option>
                                <option value="Lack of training">Lack of training</option>
                                <option value="Unsafe conditions">Unsafe conditions</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div>
                            <x-input-label for="injury_work_related" value="Injury Work-Related?" />
                            <select id="injury_work_related" name="injury_work_related" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <div>
                            <x-input-label for="negligence_finding" value="Negligence Finding" />
                            <select id="negligence_finding" name="negligence_finding" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">None</option>
                                <option value="worker">Worker</option>
                                <option value="employer">Employer</option>
                                <option value="both">Both</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="recommendations" value="Recommendations" />
                            <textarea id="recommendations" name="recommendations" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required></textarea>
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="preventive_measures" value="Preventive Measures" />
                            <textarea id="preventive_measures" name="preventive_measures" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="conclusion" value="Conclusion" />
                            <textarea id="conclusion" name="conclusion" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required></textarea>
                        </div>
                    </div>
                    <div class="mt-6 text-right">
                        <button type="submit" class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700">
                            Submit Investigation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @push('scripts')
    <script>
        document.getElementById('site_visit_checkbox').addEventListener('change', function() {
            document.getElementById('site_visit_findings').style.display = this.checked ? 'block' : 'none';
        });
    </script>
    @endpush
</x-app-layout>