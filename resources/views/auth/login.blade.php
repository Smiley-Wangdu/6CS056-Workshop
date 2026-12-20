<x-layouts.app title="Login">

    <div class="max-w-md mx-auto mt-8 bg-white border border-gray-200 rounded-lg shadow-sm p-6 sm:p-8">

        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Login
            </h1>

            <p class="text-gray-500 mt-2">
                Sign in to your account.
            </p>
        </div>

        <form method="POST" action="/login">
            @csrf

            <div class="mb-4">
                <label for="email"
                       class="block text-sm font-medium text-gray-700 mb-1">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    class="w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            <div class="mb-4">
                <label for="password"
                       class="block text-sm font-medium text-gray-700 mb-1">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    class="w-full rounded-md border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                >
            </div>

            @error('email')
                <p class="mb-4 text-sm text-red-600">{{ $message }}</p>
            @enderror

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md cursor-pointer">
                Login
            </button>

        </form>

    </div>

</x-layouts.app>
