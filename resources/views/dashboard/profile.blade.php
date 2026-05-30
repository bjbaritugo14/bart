<x-layouts.dashboard :connected="true" :error="$error">
    <x-slot:title>{{ ($student->firstname ?? '') . ' ' . ($student->lastname ?? '') }}</x-slot:title>

    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('dashboard') }}"
           class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
            </svg>
            Back to all profiles
        </a>
    </div>

    @if($student)
        <!-- Profile Card -->
        <div class="overflow-hidden rounded-2xl bg-white shadow-lg ring-1 ring-gray-200">
            <!-- Cover / Header -->
            <div class="relative bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500 px-8 py-16 text-center">
                <div class="absolute inset-0 bg-black/10"></div>
                <div class="relative">
                    <div class="mx-auto h-28 w-28 rounded-full bg-white/20 flex items-center justify-center text-white text-4xl font-bold ring-4 ring-white/40 shadow-xl overflow-hidden">
                        @if(!empty($student->photoURL))
                            <img src="{{ $student->photoURL }}" alt="{{ $student->firstname }}"
                                 class="h-full w-full object-cover">
                        @else
                            {{ strtoupper(substr($student->firstname ?? '?', 0, 1)) }}{{ strtoupper(substr($student->lastname ?? '?', 0, 1)) }}
                        @endif
                    </div>
                    <h1 class="mt-5 text-2xl font-bold text-white">
                        {{ $student->firstname ?? '' }} {{ $student->middlename ?? '' }} {{ $student->lastname ?? '' }}
                    </h1>
                    <p class="mt-1 text-indigo-100">Student ID: {{ $student->id ?? 'N/A' }}</p>
                    <div class="mt-4 flex items-center justify-center gap-3">
                        <span class="inline-flex items-center rounded-full bg-white/20 px-3 py-1 text-sm font-medium text-white">
                            {{ $student->course ?? 'No Course' }}
                        </span>
                        <span class="inline-flex items-center rounded-full bg-white/20 px-3 py-1 text-sm font-medium text-white">
                            Year {{ $student->year ?? 'N/A' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Profile Info -->
            <div class="px-8 py-8">
                <h2 class="text-lg font-semibold text-gray-900 mb-6">Student Information</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="rounded-lg bg-gray-50 p-4">
                        <p class="text-xs font-medium uppercase tracking-wider text-gray-500">First Name</p>
                        <p class="mt-1 text-lg font-medium text-gray-900">{{ $student->firstname ?? 'N/A' }}</p>
                    </div>

                    <div class="rounded-lg bg-gray-50 p-4">
                        <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Middle Name</p>
                        <p class="mt-1 text-lg font-medium text-gray-900">{{ $student->middlename ?? 'N/A' }}</p>
                    </div>

                    <div class="rounded-lg bg-gray-50 p-4">
                        <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Last Name</p>
                        <p class="mt-1 text-lg font-medium text-gray-900">{{ $student->lastname ?? 'N/A' }}</p>
                    </div>

                    <div class="rounded-lg bg-gray-50 p-4">
                        <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Student ID</p>
                        <p class="mt-1 text-lg font-medium text-gray-900">{{ $student->id ?? 'N/A' }}</p>
                    </div>

                    <div class="rounded-lg bg-gray-50 p-4">
                        <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Course</p>
                        <p class="mt-1 text-lg font-medium text-gray-900">{{ $student->course ?? 'N/A' }}</p>
                    </div>

                    <div class="rounded-lg bg-gray-50 p-4">
                        <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Year Level</p>
                        <p class="mt-1 text-lg font-medium text-gray-900">{{ $student->year ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="rounded-xl bg-white shadow ring-1 ring-gray-200 p-12 text-center">
            <p class="text-gray-500">Student not found.</p>
        </div>
    @endif
</x-layouts.dashboard>
