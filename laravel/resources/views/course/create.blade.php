<x-layouts.app title="Create Course">

    <div class="max-w-2xl mx-auto bg-white border border-gray-200 rounded-lg shadow-sm p-6">

        <h1 class="text-2xl font-bold text-gray-800 mb-6">
            Create Course
        </h1>

        <form action="{{ route('courses.store') }}" method="POST">
            @csrf

            @include('course._form')

            <div class="flex flex-wrap items-center gap-3 mt-6">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded cursor-pointer">
                    Create Course
                </button>

                <a href="{{ route('courses.index') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded">
                    Cancel
                </a>
            </div>
        </form>

    </div>

</x-layouts.app>
