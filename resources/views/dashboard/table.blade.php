<x-layouts.dashboard :connected="true" :error="$error">
    <x-slot:title>{{ $table }}</x-slot:title>

    <!-- Breadcrumb -->
    <nav class="mb-6 flex" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 text-sm">
            <li><a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-700">Dashboard</a></li>
            <li class="flex items-center">
                <svg class="h-4 w-4 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                </svg>
                <span class="ml-1 font-medium text-gray-900">{{ $table }}</span>
            </li>
        </ol>
    </nav>

    <!-- Header -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $table }}</h1>
            <p class="mt-1 text-sm text-gray-600">{{ $pagination['total'] }} total rows</p>
        </div>

        <!-- Search -->
        <form method="GET" action="{{ route('dashboard.table', $table) }}" class="flex items-center gap-2">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search..."
                   class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                Search
            </button>
            @if($search)
                <a href="{{ route('dashboard.table', $table) }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Clear
                </a>
            @endif
        </form>
    </div>

    <!-- Table -->
    <div class="overflow-hidden rounded-xl bg-white shadow ring-1 ring-gray-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        @foreach($columns as $column)
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                {{ $column->column_name }}
                                <span class="block text-[10px] font-normal normal-case text-gray-400">{{ $column->data_type }}</span>
                            </th>
                        @endforeach
                        <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($rows as $row)
                        <tr class="hover:bg-gray-50">
                            @foreach($columns as $column)
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700 max-w-xs truncate">
                                    @php
                                        $value = $row->{$column->column_name} ?? '';
                                        $display = is_array($value) || is_object($value) ? json_encode($value) : (string) $value;
                                    @endphp
                                    {{ Str::limit($display, 50) }}
                                </td>
                            @endforeach
                            <td class="whitespace-nowrap px-4 py-3 text-right text-sm">
                                @php
                                    $id = $row->id ?? $row->uuid ?? null;
                                @endphp
                                @if($id)
                                    <a href="{{ route('dashboard.row', [$table, $id]) }}"
                                       class="text-indigo-600 hover:text-indigo-900 font-medium">View</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($columns) + 1 }}" class="px-4 py-12 text-center text-sm text-gray-500">
                                No data found{{ $search ? ' for "' . $search . '"' : '' }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($pagination['last_page'] > 1)
            <div class="border-t border-gray-200 bg-white px-4 py-3 sm:px-6">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-gray-700">
                        Showing <span class="font-medium">{{ ($pagination['current_page'] - 1) * $pagination['per_page'] + 1 }}</span>
                        to <span class="font-medium">{{ min($pagination['current_page'] * $pagination['per_page'], $pagination['total']) }}</span>
                        of <span class="font-medium">{{ $pagination['total'] }}</span> results
                    </p>
                    <nav class="flex items-center gap-1">
                        @if($pagination['current_page'] > 1)
                            <a href="{{ route('dashboard.table', $table) }}?page={{ $pagination['current_page'] - 1 }}&search={{ $search }}"
                               class="rounded-md border border-gray-300 px-3 py-1.5 text-sm hover:bg-gray-50">Previous</a>
                        @endif
                        @if($pagination['current_page'] < $pagination['last_page'])
                            <a href="{{ route('dashboard.table', $table) }}?page={{ $pagination['current_page'] + 1 }}&search={{ $search }}"
                               class="rounded-md border border-gray-300 px-3 py-1.5 text-sm hover:bg-gray-50">Next</a>
                        @endif
                    </nav>
                </div>
            </div>
        @endif
    </div>

    <!-- Column Schema -->
    <div class="mt-8 overflow-hidden rounded-xl bg-white shadow ring-1 ring-gray-200">
        <div class="border-b border-gray-200 px-6 py-4">
            <h2 class="text-lg font-semibold text-gray-900">Schema</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Column</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Type</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Nullable</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Default</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($columns as $column)
                        <tr>
                            <td class="px-4 py-2 text-sm font-medium text-gray-900">{{ $column->column_name }}</td>
                            <td class="px-4 py-2 text-sm text-gray-600">{{ $column->data_type }}</td>
                            <td class="px-4 py-2 text-sm text-gray-600">{{ $column->is_nullable }}</td>
                            <td class="px-4 py-2 text-sm text-gray-600 font-mono text-xs">{{ $column->column_default ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.dashboard>
