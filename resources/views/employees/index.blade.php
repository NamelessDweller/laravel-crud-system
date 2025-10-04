<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- Page Header --}}
        <x-slot name="header">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Employees') }}
            </h2>
        </x-slot>

        {{-- Add New Employee Button --}}
        <div class="header-flex mb-6">
            <a href="{{ route('employees.create') }}" class="button-green">
                Add New Employee
            </a>
        </div>

        {{-- Flash Messages --}}
        @if (session('success'))
            <div class="mb-6">
                <div class="rounded-lg bg-green-50 p-4 border border-green-200">
                    <p class="text-green-800 font-medium">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        {{-- Employees Table --}}
        <div class="table-container">
            <table class="table-base">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="th-cell">First Name</th>
                        <th class="th-cell">Last Name</th>
                        <th class="th-cell">Company</th>
                        <th class="th-cell">Email</th>
                        <th class="th-cell">Phone</th>
                        <th class="th-cell">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($employees as $employee)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="td-cell">{{ $employee->first_name }}</td>
                            <td class="td-cell">{{ $employee->last_name }}</td>
                            <td class="td-cell">{{ $employee->company->name }}</td>
                            <td class="td-cell">
                                @if ($employee->email)
                                    {{ $employee->email }}
                                @else
                                    <span class="text-gray-400 italic">No email provided.</span>
                                @endif
                            </td>
                            <td class="td-cell">
                                @if ($employee->phone)
                                    {{ $employee->phone }}
                                @else
                                    <span class="text-gray-400 italic">No phone number provided.</span>
                                @endif
                            </td>
                            <td class="td-cell flex gap-2">
                                <a href="{{ route('employees.edit', $employee) }}" class="button-blue">Edit</a>
                                <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="button-red"
                                        onclick="confirmDelete('{{ route('employees.destroy', $employee) }}', '{{ $employee->first_name }} {{ $employee->last_name }}')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $employees->links('pagination::tailwind') }}
        </div>

    </div>
</x-app-layout>
