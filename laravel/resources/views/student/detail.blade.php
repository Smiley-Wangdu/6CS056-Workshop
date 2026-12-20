<x-layouts.app title="Student Details">

    <div class="max-w-2xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Student Details
            </h1>

            <p class="text-gray-500 mt-1">
                View the student's information.
            </p>
        </div>

        <div class="divide-y divide-gray-200">

            <div class="py-3">
                <p class="text-sm text-gray-500">ID</p>
                <p class="font-medium text-gray-800">{{ $student->id }}</p>
            </div>

            <div class="py-3">
                <p class="text-sm text-gray-500">Name</p>
                <p class="font-medium text-gray-800">{{ $student->name }}</p>
            </div>

            <div class="py-3">
                <p class="text-sm text-gray-500">Email</p>
                <p class="font-medium text-gray-800">{{ $student->email }}</p>
            </div>

            <div class="py-3">
                <p class="text-sm text-gray-500">Phone</p>
                <p class="font-medium text-gray-800">{{ $student->phone }}</p>
            </div>

            <div class="py-3">
                <p class="text-sm text-gray-500">Address</p>
                <p class="font-medium text-gray-800">{{ $student->address }}</p>
            </div>

            <div class="py-3">
                <p class="text-sm text-gray-500">Date of Birth</p>
                <p class="font-medium text-gray-800">
                    {{ $student->date_of_birth?->format('d M Y') ?? 'Not available' }}
                </p>
            </div>

            <div class="py-3">
                <p class="text-sm text-gray-500">Age</p>
                <p class="font-medium text-gray-800">
                    {{ $student->age ?? 'Not available' }}
                </p>
            </div>

        </div>

        <div class="flex flex-wrap items-center gap-3 mt-6">

            <a href="{{ route('students.edit', $student) }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}"
               class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded">
                Back to Students
            </a>

        </div>

    </div>

</x-layouts.app>
