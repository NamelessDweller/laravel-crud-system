<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- Page Header --}}
        <x-slot name="header">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Companies') }}
            </h2>
        </x-slot>

        {{-- Create New Company Button --}}
        <div class="header-flex mb-6">
            <a href="{{ route('companies.create') }}" class="button-green">
                Create New Company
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

        {{-- Companies Table --}}
        <div class="table-container">
            <table class="table-base">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="th-cell">Name</th>
                        <th class="th-cell">Email</th>
                        <th class="th-cell">Logo</th>
                        <th class="th-cell">Website</th>
                        <th class="th-cell">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($companies as $company)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="td-cell">{{ $company->name }}</td>
                            <td class="td-cell">
                                @if ($company->email)
                                    {{ $company->email }}
                                @else
                                    <span class="text-gray-400 italic">No email provided.</span>
                                @endif
                            </td>
                            <td class="td-cell">
                                @if ($company->logo)
                                    <img src="{{ asset('storage/' . $company->logo) }}" alt="Logo" class="w-16 h-16 object-cover rounded-md shadow-sm">
                                @else
                                    <span class="text-gray-400 italic">No logo</span>
                                @endif
                            </td>
                            <td class="td-cell break-words">
                                @if ($company->website)
                                    <a href="{{ $company->website }}" target="_blank" class="text-blue-600 hover:underline break-words">
                                        {{ $company->website }}
                                    </a>
                                @else
                                    <span class="text-gray-400 italic">N/A</span>
                                @endif
                            </td>
                            <td class="td-cell flex gap-2">
                                <a href="{{ route('companies.edit', $company) }}" class="button-blue">Edit</a>
                                <form action="{{ route('companies.destroy', $company) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="button-red"
                                        onclick="confirmDelete('{{ route('companies.destroy', $company) }}', '{{ $company->name }}')">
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
            {{ $companies->links('pagination::tailwind') }}
        </div>
        
    </div>
</x-app-layout>
