<x-layouts.dashboard :connected="$connected" :error="$error">
    <x-slot:title>Profiles</x-slot:title>

    <!-- Header -->
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Student Profiles</h1>
            <p class="mt-1 text-sm text-gray-600">Viewing student data from your FlutterFlow app.</p>
        </div>

        <div class="flex items-center gap-3">
            <!-- Refresh Button -->
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                </svg>
                Refresh
            </a>

            <!-- Search -->
            <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search students..."
                       class="rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-indigo-500 focus:ring-indigo-500 w-64">
                <button type="submit" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                    Search
                </button>
                @if(request('search'))
                    <a href="{{ route('dashboard') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Clear
                    </a>
                @endif
            </form>
        </div>
    </div>

    <!-- Stats -->
    <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-3">
        <div class="overflow-hidden rounded-xl bg-white shadow ring-1 ring-gray-200 p-5">
            <div class="flex items-center gap-4">
                <div class="rounded-full bg-indigo-100 p-3">
                    <svg class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Students</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalStudents }}</p>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl bg-white shadow ring-1 ring-gray-200 p-5">
            <div class="flex items-center gap-4">
                <div class="rounded-full bg-green-100 p-3">
                    <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Courses</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalCourses }}</p>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl bg-white shadow ring-1 ring-gray-200 p-5">
            <div class="flex items-center gap-4">
                <div class="rounded-full bg-purple-100 p-3">
                    <svg class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Year Levels</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalYears }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Cards Grid -->
    @if(count($students) > 0)
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($students as $student)
                <div class="overflow-hidden rounded-xl bg-white shadow ring-1 ring-gray-200 hover:shadow-lg transition-shadow">
                    <!-- Profile Header -->
                    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-6 py-8 text-center">
                        @if(!empty($student->photoURL))
                            <img src="{{ $student->photoURL }}" alt="{{ $student->firstname }}"
                                 class="mx-auto h-20 w-20 rounded-full object-cover ring-4 ring-white/30">
                        @else
                            <div class="mx-auto h-20 w-20 rounded-full bg-white/20 flex items-center justify-center text-white text-2xl font-bold ring-4 ring-white/30">
                                {{ strtoupper(substr($student->firstname ?? '?', 0, 1)) }}{{ strtoupper(substr($student->lastname ?? '?', 0, 1)) }}
                            </div>
                        @endif
                        <h3 class="mt-4 text-lg font-semibold text-white">
                            {{ $student->firstname ?? '' }} {{ $student->middlename ?? '' }} {{ $student->lastname ?? '' }}
                        </h3>
                        <p class="text-sm text-indigo-100">ID: {{ $student->id ?? 'N/A' }}</p>
                    </div>

                    <!-- Profile Details -->
                    <div class="px-6 py-4">
                        <dl class="space-y-3">
                            <div class="flex items-center justify-between">
                                <dt class="text-sm text-gray-500 flex items-center gap-2">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                                    </svg>
                                    Course
                                </dt>
                                <dd class="text-sm font-medium text-gray-900">{{ $student->course ?? 'N/A' }}</dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="text-sm text-gray-500 flex items-center gap-2">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                    </svg>
                                    Year
                                </dt>
                                <dd class="text-sm font-medium text-gray-900">{{ $student->year ?? 'N/A' }}</dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Profile Footer -->
                    <div class="border-t border-gray-100 px-6 py-3 bg-gray-50">
                        <a href="{{ route('dashboard.profile', $student->id) }}"
                           class="text-sm font-medium text-indigo-600 hover:text-indigo-800 flex items-center justify-center gap-1">
                            View Full Profile
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($pagination['last_page'] > 1)
            <div class="mt-8 flex items-center justify-between">
                <p class="text-sm text-gray-700">
                    Showing <span class="font-medium">{{ ($pagination['current_page'] - 1) * $pagination['per_page'] + 1 }}</span>
                    to <span class="font-medium">{{ min($pagination['current_page'] * $pagination['per_page'], $pagination['total']) }}</span>
                    of <span class="font-medium">{{ $pagination['total'] }}</span> students
                </p>
                <nav class="flex items-center gap-2">
                    @if($pagination['current_page'] > 1)
                        <a href="?page={{ $pagination['current_page'] - 1 }}&search={{ request('search') }}"
                           class="rounded-lg border border-gray-300 px-4 py-2 text-sm hover:bg-gray-50">Previous</a>
                    @endif
                    @if($pagination['current_page'] < $pagination['last_page'])
                        <a href="?page={{ $pagination['current_page'] + 1 }}&search={{ request('search') }}"
                           class="rounded-lg border border-gray-300 px-4 py-2 text-sm hover:bg-gray-50">Next</a>
                    @endif
                </nav>
            </div>
        @endif
    @else
        <div class="rounded-xl bg-white shadow ring-1 ring-gray-200 p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
            </svg>
            <h3 class="mt-2 text-sm font-semibold text-gray-900">No students found</h3>
            <p class="mt-1 text-sm text-gray-500">
                @if(request('search'))
                    No results for "{{ request('search') }}". Try a different search.
                @else
                    Connect your Supabase and add students from your FlutterFlow app.
                @endif
            </p>
        </div>
    @endif
</x-layouts.dashboard>
