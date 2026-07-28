<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Role') }} — {{ $role->name }}
        </h2>
    </x-slot>

    <style>
        :root {
            --brand: #059669;
        }

        .form-card {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            font-weight: 600;
            font-size: 0.875rem;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }

        input[type="text"],
        textarea {
            width: 100%;
            border: 1.5px solid #d1d5db;
            border-radius: 8px;
            padding: 0.75rem;
            font-size: 0.875rem;
            transition: all 0.2s;
        }

        input[type="text"]:focus,
        textarea:focus {
            border-color: var(--brand);
            outline: none;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1);
        }

        .permissions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 1.5rem;
        }

        .permission-group {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 1rem;
        }

        .permission-group-title {
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #e5e7eb;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.05em;
        }

        .permission-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
        }

        .permission-item:last-child {
            margin-bottom: 0;
        }

        input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: var(--brand);
        }

        .permission-label {
            font-size: 0.875rem;
            color: #475569;
            cursor: pointer;
            flex: 1;
        }

        .button-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-primary {
            background: var(--brand);
            color: white;
        }

        .btn-primary:hover {
            background: #047857;
        }

        .btn-secondary {
            background: #f3f4f6;
            color: #374151;
            border: 1px solid #e5e7eb;
        }

        .btn-secondary:hover {
            background: #e5e7eb;
        }

        .error-list {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .error-list li {
            margin-bottom: 0.5rem;
        }
    </style>

    <div class="py-12" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); min-height: 100vh;">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if($errors->any())
                <div class="error-list">
                    <strong>Please fix the following errors:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.roles.update', $role) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-card">
                    <div class="form-group">
                        <label>Role Name *</label>
                        <input type="text" name="name" value="{{ old('name', $role->name) }}" required
                            style="border-color: {{ $errors->has('name') ? '#ef4444' : '#d1d5db' }}">
                        @error('name')
                            <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="3">{{ old('description', $role->description) }}</textarea>
                        @error('description')
                            <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</p>
                        @enderror
                    </div>

                    <h3 style="font-size: 1.125rem; font-weight: 700; color: #0f172a; margin-top: 2rem; margin-bottom: 1rem;">
                        Assign Permissions
                    </h3>

                    <div class="permissions-grid">
                        @foreach($permissions as $category => $permissionList)
                            <div class="permission-group">
                                <div class="permission-group-title">
                                    {{ $category }}
                                </div>
                                @foreach($permissionList as $permission)
                                    <div class="permission-item">
                                        <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                            id="permission-{{ $permission->id }}"
                                            {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                                        <label class="permission-label" for="permission-{{ $permission->id }}">
                                            {{ $permission->name }}
                                            @if($permission->description)
                                                <br><span style="font-size: 0.75rem; color: #94a3b8;">{{ $permission->description }}</span>
                                            @endif
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="button-group" style="margin-top: 2rem;">
                    <button type="submit" class="btn btn-primary">
                        Update Role
                    </button>
                    <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary" style="text-decoration: none; display: inline-flex; align-items: center;">
                        Cancel
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
