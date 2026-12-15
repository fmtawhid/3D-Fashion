<section>
    <header>
        <p class="text-[10px] font-semibold uppercase tracking-[.2em] text-[#73786f]">Profile</p>
        <h2 class="mt-2 text-2xl font-medium tracking-tight text-[#171b1a]">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-2 text-sm leading-6 text-[#626762]">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-7 grid gap-5">
        @csrf
        @method('patch')

        <div class="grid gap-2">
            <label for="name" class="text-xs font-semibold tracking-wide text-[#171b1a]">{{ __('Name') }}</label>
            <input id="name" name="name" type="text" class="min-h-12 w-full rounded-sm border border-[#171b1a35] bg-[#fffdfa] px-4 py-3 text-sm text-[#171b1a] outline-none transition focus:border-[#171b1a] focus:ring-2 focus:ring-[#d8ff76]/60" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div class="grid gap-2">
            <label for="email" class="text-xs font-semibold tracking-wide text-[#171b1a]">{{ __('Email') }}</label>
            <input id="email" name="email" type="email" class="min-h-12 w-full rounded-sm border border-[#171b1a35] bg-[#fffdfa] px-4 py-3 text-sm text-[#171b1a] outline-none transition focus:border-[#171b1a] focus:ring-2 focus:ring-[#d8ff76]/60" value="{{ old('email', $user->email) }}" required autocomplete="username">
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="rounded-xl bg-[#e9e5dc] p-4">
                    <p class="text-sm leading-6 text-[#171b1a]">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="mt-2 text-left text-sm font-semibold text-[#171b1a] underline decoration-[#8b9086] underline-offset-4 transition hover:decoration-[#171b1a] focus:outline-none focus:ring-2 focus:ring-[#d8ff76]">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-3 text-sm font-medium text-[#46573d]">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-4">
            <button type="submit" class="inline-flex min-h-12 items-center justify-center rounded-full bg-[#171b1a] px-6 text-xs font-semibold uppercase tracking-[.12em] text-[#f5f2eb] transition hover:bg-[#303733] focus:outline-none focus:ring-2 focus:ring-[#d8ff76] focus:ring-offset-2">
                {{ __('Save changes') }}
            </button>

            @if (session('status') === 'profile-updated')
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
