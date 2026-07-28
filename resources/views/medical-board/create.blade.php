<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Medical Board Assessment') }} — {{ $incident->incident_number }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('medical-board.store', $incident) }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-input-label for="board_date" :value="__('Board Date')" />
                            <x-text-input id="board_date" name="board_date" type="date" class="mt-1 block w-full" required />
                            @error('board_date') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <x-input-label for="disablement_percentage" :value="__('Disablement %')" />
                            <x-text-input id="disablement_percentage" name="disablement_percentage" type="number" step="0.01" min="0" max="100" class="mt-1 block w-full" required />
                            @error('disablement_percentage') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <x-input-label for="fitness_for_duty" :value="__('Fitness for Duty')" />
                            <select id="fitness_for_duty" name="fitness_for_duty" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                <option value="">-- Select --</option>
                                <option value="fit">Fit</option>
                                <option value="temporarily_unfit">Temporarily Unfit</option>
                                <option value="permanently_unfit">Permanently Unfit</option>
                                <option value="retired">Retired</option>
                            </select>
                            @error('fitness_for_duty') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                        </div>
                        <div class="flex items-center">
                            <label class="inline-flex items-center mt-6">
                                <input type="checkbox" name="retirement_recommended" value="1" class="rounded border-gray-300 text-indigo-600 shadow-sm">
                                <span class="ml-2 text-sm text-gray-600">Retirement Recommended</span>
                            </label>
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="board_members" :value="__('Board Members')" />
                            <textarea id="board_members" name="board_members" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" placeholder="Names and roles of board members"></textarea>
                        </div>
                        <div class="md:col-span-2">
                            <x-input-label for="remarks" :value="__('Remarks')" />
                            <textarea id="remarks" name="remarks" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                        </div>
                    </div>
                    <div class="mt-6 text-right">
                        <button type="submit" class="px-6 py-3 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700">
                            Save Board Assessment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>