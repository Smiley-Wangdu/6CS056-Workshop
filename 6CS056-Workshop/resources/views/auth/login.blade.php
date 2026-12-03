<x-layouts.app title="Login" :narrow="true">
    <div class="card">
        <div class="card-body">
            <div class="auth-header">
                <div class="auth-badge">TI</div>
                <h1 class="auth-title">Welcome back</h1>
                <p class="auth-subtitle">Sign in to access your courses and student records</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <x-form-input name="email" label="Email Address" type="email" placeholder="name@institute.edu.np" required />
                <x-form-input name="password" label="Password" type="password" placeholder="Enter your password" required />

                <button type="submit" class="btn btn-primary btn-block">Sign In</button>
            </form>

            <div class="auth-footer">
                Don't have an account? <a href="{{ route('register') }}">Create an account</a>
            </div>
        </div>
    </div>
</x-layouts.app>