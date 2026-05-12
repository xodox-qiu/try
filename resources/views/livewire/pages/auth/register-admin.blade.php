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
        $user->assignRole("Admin");

        event(new Registered($user));

        // TANPA Auth::login($user)
        $this->redirect("/login", navigate: true);
    }
};
?>

<div>
    <form wire:submit="register">
        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input wire:model="name" id="name" class="block mt-1 w-full" type="text" name="name" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="email" id="email" class="block mt-1 w-full" type="email" name="email" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Alamat -->
        <div class="mt-4">
            <x-input-label for="alamat" :value="__('Alamat')" />
            <x-text-input wire:model="alamat" id="alamat" class="block mt-1 w-full" type="text" required autocomplete="street-address" />
            <x-input-error :messages="$errors->get('alamat')" class="mt-2" />
        </div>

        <!-- Nomor Telepon -->
        <div class="mt-4">
            <x-input-label for="no_telepon" :value="__('Nomor Telepon')" />
            <x-text-input wire:model="no_telepon" id="no_telepon" class="block mt-1 w-full" type="text" required autocomplete="tel" />
            <x-input-error :messages="$errors->get('no_telepon')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input wire:model="password" id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <p style="font-size: 13.5px; color: red;">*Gunakan kombinasi karakter kapital, kecil, angka dan simbol</p>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input wire:model="password_confirmation" id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>
        <p style="font-size: 13.5px; color: red;">*Pastikan sama dengan pengisian password diatas!</p>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}" wire:navigate>
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>

            <a href="{{ route('welcome') }}" class="ms-3">Kembali</a>
        </div>
    </form>
</div>
