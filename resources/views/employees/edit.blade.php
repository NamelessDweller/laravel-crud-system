<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Page Header --}}
        <div class="header-flex mb-6">
            <h1 class="text-3xl font-extrabold text-gray-900">Edit Employee</h1>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <form action="{{ route('employees.update', $employee) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- First Name --}}
                    <div class="mb-4">
                        <label for="first_name" class="block font-medium text-sm text-gray-700">First Name *</label>
                        <input type="text" name="first_name" id="first_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" value="{{ old('first_name', $employee->first_name) }}" required>
                        @error('first_name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>

                    {{-- Last Name --}}
                    <div class="mb-4">
                        <label for="last_name" class="block font-medium text-sm text-gray-700">Last Name *</label>
                        <input type="text" name="last_name" id="last_name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" value="{{ old('last_name', $employee->last_name) }}" required>
                        @error('last_name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>

                    {{-- Company --}}
                    <div class="mb-4">
                        <label for="company_id" class="block font-medium text-sm text-gray-700">Company *</label>
                        <select name="company_id" id="company_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" required>
                            <option value="">Select Company</option>
                            @foreach ($companies as $company)
                                <option value="{{ $company->id }}" {{ old('company_id', $employee->company_id) == $company->id ? 'selected' : '' }}>
                                    {{ $company->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('company_id')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-4">
                        <label for="email" class="block font-medium text-sm text-gray-700">Email</label>
                        <input type="email" name="email" id="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" value="{{ old('email', $employee->email) }}">
                        @error('email')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>

                    {{-- Phone --}}
                    <div class="mb-4">
                        <label for="phone" class="block font-medium text-sm text-gray-700">Phone</label>
                        <input type="text" name="phone" id="phone" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" value="{{ old('phone', $employee->phone) }}">
                        @error('phone')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>

                    {{-- Buttons --}}
                    <div class="flex items-center gap-4">
                        <button type="submit" class="button-green">Update</button>
                        <a href="{{ route('employees.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Cancel</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
