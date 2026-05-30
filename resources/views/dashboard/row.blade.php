<x-layouts.dashboard :connected="true" :error="$error">
    <x-slot:title>{{ $table }} - Row Detail</x-slot:title>

    <!-- Breadcrumb -->
    <nav class="mb-6 flex" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 text-sm">
            <li><a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-700">Dashboard</a></li>
            <li class="flex items-center">
                <svg class="h-4 w-4 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                </svg>
                <a href="{{ route('dashboard.table', $table) }}" class="ml-1 text-gray-500 hover:text-gray-700">{{ $table }}</a>
            </li>
            <li class="flex items-center">
                <svg class="h-4 w-4 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                </svg>
                <span class="ml-1 font-medium text-gray-900">Row Detail</span>
            </li>
        </ol>
    </nav>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Row Detail</h1>
        <p class="mt-1 text-sm text-gray-600">Viewing a single record from <strong>{{ $table }}</strong>.</p>
    </div>

    @if($row)
        <div class="overflow-hidden rounded-xl bg-white shadow ring-1 ring-gray-200">
            <dl class="divide-y divide-gray-200">
                @foreach($columns as $column)
                    <div class="px-6 py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">
                            {{ $column->column_name }}
                            <span class="block text-xs text-gray-400">{{ $column->data_type }}</span>
                        </dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0 break-all">
                            @php
                                $value = $row->{$column->column_name} ?? null;
                            @endphp
                            @if(is_null($value))
                                <span class="text-gray-400 italic">null</span>
                            @elseif(is_array($value) || is_object($value))
                                <pre class="bg-gray-50 rounded p-2 text-xs overflow-x-auto">{{ json_encode($value, JSON_PRETTY_PRINT) }}</pre>
                            @elseif(Str::isJson((string) $value))
                                <pre class="bg-gray-50 rounded p-2 text-xs overflow-x-auto">{{ json_encode(json_decode($value), JSON_PRETTY_PRINT) }}</pre>
                            @else
                                {{ $value }}
                            @endif
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div>
    @else
        <div class="rounded-xl bg-white shadow ring-1 ring-gray-200 p-12 text-center">
            <p class="text-gray-500">Row not found.</p>
        </div>
    @endif

    <div class="mt-6">
        <a href="{{ route('dashboard.table', $table) }}"
           class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
            </svg>
            Back to {{ $table }}
        </a>
    </div>
</x-layouts.dashboard>
