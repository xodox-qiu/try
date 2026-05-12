<?php

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout("layouts.guest")] class extends Component {
    public string $name = "";
    public string $email = "";
    public string $password = "";
    public string $password_confirmation = "";
    public string $alamat = "";
    public string $no_telepon = "";
    public string $role = ""; // Untuk memilih role Admin/Konsumen

    /**
     * Handle an incoming registration request.
     */
    // public function register()
    // {
    //     $validated = $this->validate([
    //         "name" => ["required", "string", "max:255"],
    //         "email" => [
    //             "required",
    //             "string",
    //             "lowercase",
    //             "email",
    //             "max:255",
    //             "unique:" . User::class,
    //         ],
    //         "password" => [
    //             "required",
    //             "string",
    //             "confirmed",
    //             Rules\Password::defaults(),
    //         ],
    //         "role" => ["required", "in:Admin,Konsumen"], // Validasi role
    //         "alamat" => ["required", "string", "max:255"],
    //         "no_telepon" => ["required", "string", "max:20"],
    //     ]);

    //     $validated["password"] = Hash::make($validated["password"]);

    //     $user = User::create($validated);

    //     // Berikan role kepada user
    //         $user->assignRole($validated["role"]);

    //         // Event registrasi
    //         event(new Registered($user));

    //         $redirectPath = $user->hasRole("Admin")
    //             ? "/login"
    //             : ($user->hasRole("Konsumen")
    //                 ? "/login"
    //                 : true);

    //         $this->redirect($redirectPath, navigate: true);
    //     }
    //
    public function register()
    {
        $validated = $this->validate([
            "name" => ["required", "string", "max:255"],
            "email" => [
                "required",
                "string",
                "lowercase",
                "email",
                "max:255",
                "unique:" . User::class,
            ],
            "password" => [
                "required",
                "string",
                "confirmed",
                Rules\Password::defaults(),
            ],
            "alamat" => ["required", "string", "max:255"],
            "no_telepon" => ["required", "string", "max:20"],
        ]);

        $validated["password"] = Hash::make($validated["password"]);

        $user = User::create($validated);
        $user->assignRole("Konsumen");

        event(new Registered($user));

        // TANPA Auth::login($user)
        $this->redirect("/login", navigate: true);
    }
};
?>


<div class="container py-4">
        <div class="card-body p-4 p-md-5">
            <h2 class="text-center mb-4 fw-bold text-primary">Daftar Akun Baru</h2>

            <form wire:submit="register" novalidate>
                <!-- Nama -->
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                    <input wire:model="name" id="name" type="text" name="name" class="form-control" required autofocus autocomplete="name">
                    @error('name')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input wire:model="email" id="email" type="email" name="email" class="form-control" required autocomplete="username">
                    @error('email')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Alamat -->
                <div class="mb-3">
                    <label for="alamat" class="form-label fw-semibold">Alamat</label>
                    <input wire:model="alamat" id="alamat" type="text" class="form-control" required autocomplete="street-address">
                    @error('alamat')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Nomor Telepon -->
                <div class="mb-3">
                    <label for="no_telepon" class="form-label fw-semibold">Nomor Telepon</label>
                    <input wire:model="no_telepon" id="no_telepon" type="text" class="form-control" required autocomplete="tel">
                    @error('no_telepon')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <input wire:model="password" id="password" type="password" name="password" class="form-control" required autocomplete="new-password">
                    <div class="form-text text-danger small">
                        *Gunakan kombinasi huruf besar, kecil, angka, dan simbol.
                    </div>
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Konfirmasi Password -->
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password</label>
                    <input wire:model="password_confirmation" id="password_confirmation" type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
                    <div class="form-text text-danger small">
                        *Pastikan sama dengan password di atas.
                    </div>
                    @error('password_confirmation')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <a href="{{ route('login') }}" wire:navigate class="small text-primary text-decoration-none">
                        Sudah punya akun?
                    </a>
                    <div>
                        <a href="{{ route('welcome') }}" class="btn btn-outline-secondary me-2">
                            Kembali
                        </a>
                        <button type="submit" class="btn btn-primary px-4">
                            Daftar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
