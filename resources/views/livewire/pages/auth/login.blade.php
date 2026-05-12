<?php

use App\Livewire\Forms\LoginForm;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Illuminate\Support\Facades\Auth;

new #[Layout("layouts.guest")] class extends Component {
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $user = Auth::user();
        $redirectPath = $user->hasRole("Admin")
            ? "/admin"
            : ($user->hasRole("Konsumen")
                ? "/home"
                : RouteServiceProvider::HOME);

        $this->redirect($redirectPath, navigate: true);
    }
};
?>

<div class="container py-5">
        <div class="card-body p-4 p-md-5">
            <h2 class="text-center mb-4 fw-bold text-primary">Masuk </h2>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form wire:submit="login" novalidate>
                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input wire:model="form.email" id="email" type="email" name="email" class="form-control" required autofocus autocomplete="username">
                    @error('form.email')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <input wire:model="form.password" id="password" type="password" name="password" class="form-control" required autocomplete="current-password">
                    @error('form.password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="form-check mb-3">
                    <input wire:model="form.remember" id="remember" type="checkbox" class="form-check-input" name="remember">
                    <label for="remember" class="form-check-label small text-muted">
                        Ingat saya
                    </label>
                </div>

                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <a href="{{ route('register') }}" wire:navigate class="small text-primary text-decoration-none">
                        Belum punya akun?
                    </a>
                    <div>
                        <a href="{{ route('welcome') }}" class="btn btn-outline-secondary me-2">
                            Kembali
                        </a>
                        <button type="submit" class="btn btn-primary px-4">
                            Masuk
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
