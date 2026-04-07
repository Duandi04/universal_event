<x-guest-layout>
    <div class="mb-4 text-center">
        <h4 class="fw-bold text-dark">Selamat Datang</h4>
        <p class="text-secondary small">Masuk ke akun SI-MEP UVERS Anda</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success border-0 shadow-sm small fw-bold mb-4">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-3">
            <label for="email" class="form-label small fw-bold text-uppercase text-secondary tracking-wider" style="font-size: 0.7rem;">Email Akademik</label>
            <div class="input-group shadow-sm">
                <span class="input-group-text bg-white border-end-0 text-secondary">
                    <i class="bi bi-envelope"></i>
                </span>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                    class="form-control border-start-0 ps-0 @error('email') is-invalid @enderror" placeholder="nama@uvers.ac.id">
            </div>
            @error('email')
                <div class="invalid-feedback d-block mt-2 small fw-bold">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <label for="password" class="form-label small fw-bold text-uppercase text-secondary tracking-wider mb-0" style="font-size: 0.7rem;">Password</label>
                @if (Route::has('password.request'))
                    <a class="text-decoration-none small fw-bold" href="{{ route('password.request') }}" style="font-size: 0.7rem;">
                        Lupa Password?
                    </a>
                @endif
            </div>
            <div class="input-group shadow-sm">
                <span class="input-group-text bg-white border-end-0 text-secondary">
                    <i class="bi bi-shield-lock"></i>
                </span>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    class="form-control border-start-0 ps-0 @error('password') is-invalid @enderror" placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;">
            </div>
            @error('password')
                <div class="invalid-feedback d-block mt-2 small fw-bold">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="form-check mb-4">
            <input id="remember_me" type="checkbox" name="remember" class="form-check-input">
            <label for="remember_me" class="form-check-label small fw-bold text-secondary">Ingat Sesi Saya</label>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-primary btn-lg shadow-sm fw-bold">
                Masuk Sekarang
            </button>
        </div>
    </form>
</x-guest-layout>
