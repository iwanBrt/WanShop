<x-guest-layout>
    <form method="POST" action="/verify-otp">
        @csrf

        <div>
            Email verifikasi telah dikirim ke alamat email yang Anda daftarkan. Silakan cek inbox Anda.
        </div>

        <div class="mt-4">
            <x-input-label for="otp" :value="__('Kode OTP')" />
            <x-text-input id="otp" class="block mt-1 w-full" type="text" name="otp" required autofocus />
            <x-input-error :messages="$errors->get('otp')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Verifikasi') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>