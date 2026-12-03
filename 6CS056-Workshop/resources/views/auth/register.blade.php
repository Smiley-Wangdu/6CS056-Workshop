<x-layouts.app title="Register" :narrow="true">
    <div class="card">
        <div class="card-body">
            <div class="auth-header">
                <div class="auth-badge">TI</div>
                <h1 class="auth-title">Create your account</h1>
                <p class="auth-subtitle">Join the Training Institute portal to manage courses & students</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <x-form-input name="name" label="Full Name" placeholder="e.g. Rijan Maharjan" required />
                <x-form-input name="email" label="Email Address" type="email" placeholder="name@institute.edu.np" required />
                <x-form-input name="password" label="Password" type="password" placeholder="Minimum 8 characters" required />
                <x-form-input name="password_confirmation" label="Confirm Password" type="password" placeholder="Re-enter password" required />

                <button type="submit" class="btn btn-primary btn-block">Create Account</button>
            </form>

            <div class="auth-footer">
                Already have an account? <a href="{{ route('login') }}">Sign in</a>
            </div>
        </div>
    </div>
</x-layouts.app>