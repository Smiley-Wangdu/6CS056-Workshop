<x-layouts.app title="Course Details">

    <div class="max-w-2xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Course Details
            </h1>

            <p class="text-gray-500 mt-1">
                View the course information.
            </p>
        </div>

        <div class="divide-y divide-gray-200">

            <div class="py-3">
                <p class="text-sm text-gray-500">ID</p>
                <p class="font-medium text-gray-800">{{ $course->id }}</p>
            </div>

            <div class="py-3">
                <p class="text-sm text-gray-500">Name</p>
                <p class="font-medium text-gray-800">{{ $course->name }}</p>
            </div>

            <div class="py-3">
                <p class="text-sm text-gray-500">Description</p>
                <p class="font-medium text-gray-800">{{ $course->description }}</p>
            </div>

            <div class="py-3">
                <p class="text-sm text-gray-500">Duration</p>
                <p class="font-medium text-gray-800">
                    {{ $course->duration }} weeks
                </p>
            </div>

            <div class="py-3">
                <p class="text-sm text-gray-500">Fee</p>
                <p class="font-medium text-gray-800">
                    {{ number_format($course->fee, 2) }}
                </p>
            </div>

            <div class="py-3">
                <p class="text-sm text-gray-500">Difficulty</p>
                <p class="font-medium text-gray-800">{{ $course->difficulty }}</p>
            </div>

            <div class="py-3">
                <p class="text-sm text-gray-500">Active</p>
                <p class="font-medium {{ $course->is_active ? 'text-green-600' : 'text-red-600' }}">
                    {{ $course->is_active ? 'Yes' : 'No' }}
                </p>
            </div>

        </div>

        <div class="flex flex-wrap items-center gap-3 mt-6">

            <a href="{{ route('courses.edit', $course) }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}"
               class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded">
                Back to Courses
            </a>

        </div>

    </div>

</x-layouts.app>
