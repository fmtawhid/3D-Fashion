<section>
    <header>
        <p class="text-[10px] font-semibold uppercase tracking-[.2em] text-[#73786f]">Security</p>
        <h2 class="mt-2 text-2xl font-medium tracking-tight text-[#171b1a]">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-2 text-sm leading-6 text-[#626762]">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-7 grid gap-5">
        @csrf
        @method('put')

        <div class="grid gap-2">
            <label for="update_password_current_password" class="text-xs font-semibold tracking-wide text-[#171b1a]">{{ __('Current Password') }}</label>
            <input id="update_password_current_password" name="current_password" type="password" class="min-h-12 w-full rounded-sm border border-[#171b1a35] bg-[#fffdfa] px-4 py-3 text-sm text-[#171b1a] outline-none transition focus:border-[#171b1a] focus:ring-2 focus:ring-[#d8ff76]/60" autocomplete="current-password">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div class="grid gap-2">
            <label for="update_password_password" class="text-xs font-semibold tracking-wide text-[#171b1a]">{{ __('New Password') }}</label>
            <input id="update_password_password" name="password" type="password" class="min-h-12 w-full rounded-sm border border-[#171b1a35] bg-[#fffdfa] px-4 py-3 text-sm text-[#171b1a] outline-none transition focus:border-[#171b1a] focus:ring-2 focus:ring-[#d8ff76]/60" autocomplete="new-password">
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div class="grid gap-2">
            <label for="update_password_password_confirmation" class="text-xs font-semibold tracking-wide text-[#171b1a]">{{ __('Confirm Password') }}</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="min-h-12 w-full rounded-sm border border-[#171b1a35] bg-[#fffdfa] px-4 py-3 text-sm text-[#171b1a] outline-none transition focus:border-[#171b1a] focus:ring-2 focus:ring-[#d8ff76]/60" autocomplete="new-password">
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex flex-wrap items-center gap-4">
            <button type="submit" class="inline-flex min-h-12 items-center justify-center rounded-full bg-[#171b1a] px-6 text-xs font-semibold uppercase tracking-[.12em] text-[#f5f2eb] transition hover:bg-[#303733] focus:outline-none focus:ring-2 focus:ring-[#d8ff76] focus:ring-offset-2">
                {{ __('Update password') }}
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-medium text-[#46573d]"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
