<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Permission</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .bg-gradient-to-br {
            background-image: linear-gradient(to bottom right, #f1f5f9, #e2e8f0);
        }
        /* Smooth transitions */
        * {
            transition: all 0.3s ease;
        }
        /* Scrollbar styling */
        ::-webkit-scrollbar {
            height: 8px;
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>
<body>

<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 py-6 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.permissions.index') }}" class="text-gray-600 hover:text-gray-900 text-sm">
                        <i class="fa-solid fa-arrow-left"></i>
                    </a>
                    <div>
                        <h1 class="text-sm font-bold text-gray-900">EDIT PERMISSION</h1>
                        <p class="text-[11px] text-gray-500 mt-0.5">{{ $permission->name }}</p>
                    </div>
                </div>
                <!-- Back to Home Button -->
                <a href="http://127.0.0.1:8000/national/dashboard" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-200 hover:bg-gray-300 text-gray-700 text-xs font-medium rounded-lg shadow transition">
                    <i class="fa-solid fa-home text-[10px]"></i> Back to Home
                </a>
            </div>
        </div>

        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 rounded-lg p-3">
                <p class="font-semibold text-red-900 text-sm mb-1.5">Please fix these errors:</p>
                <ul class="list-disc list-inside text-red-700 text-xs space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Card -->
        <form action="{{ route('admin.permissions.update', $permission) }}" method="POST" class="bg-white rounded-lg shadow-md border border-gray-200 p-4">
            @csrf
            @method('PUT')

            <!-- Permission Name -->
            <div class="mb-4">
                <label class="block text-[11px] font-semibold text-gray-900 mb-1">
                    Permission Name <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    name="name" 
                    value="{{ old('name', $permission->name) }}" 
                    required
                    class="w-full px-3 py-1.5 text-sm border {{ $errors->has('name') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                >
                <p class="text-[10px] text-gray-500 mt-1.5">
                    <i class="fa-solid fa-lightbulb mr-1 text-[9px]"></i>
                    Use format: category.action (e.g., incidents.create, users.edit, reports.view)
                </p>
                @error('name')
                    <p class="text-red-500 text-xs mt-1.5"><i class="fa-solid fa-exclamation-circle"></i> {{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div class="mb-4">
                <label class="block text-[11px] font-semibold text-gray-900 mb-1">
                    Description
                </label>
                <textarea 
                    name="description" 
                    rows="2"
                    placeholder="Describe what this permission allows..."
                    class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                >{{ old('description', $permission->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-xs mt-1.5"><i class="fa-solid fa-exclamation-circle"></i> {{ $message }}</p>
                @enderror
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-wrap gap-2 pt-4 border-t border-gray-200">
                <button 
                    type="submit" 
                    class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-emerald-600 text-white text-xs font-medium rounded-lg hover:bg-emerald-700 transition-colors"
                >
                    <i class="fa-solid fa-save text-[10px]"></i>
                    Update Permission
                </button>
                <a 
                    href="{{ route('admin.permissions.index') }}" 
                    class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-gray-200 text-gray-900 text-xs font-medium rounded-lg hover:bg-gray-300 transition-colors"
                >
                    <i class="fa-solid fa-times text-[10px]"></i>
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

</body>
</html>