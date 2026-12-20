
<x-layouts.app>
    <h1>Login</h1>

    <form method="POST" action="/login">
        @csrf

        <div>
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
            >
        </div>

        <div>
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                required
            >
        </div>

        @error('email')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Login</button>
    </form>
</x-layouts.app>