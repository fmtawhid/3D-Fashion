<section class="space-y-6">
    <header>
        <p class="text-[10px] font-semibold uppercase tracking-[.2em] text-[#9a4032]">Danger zone</p>
        <h2 class="mt-2 text-2xl font-medium tracking-tight text-[#171b1a]">
            {{ __('Delete Account') }}
        </h2>

        <p class="mt-2 text-sm leading-6 text-[#626762]">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    <button
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="inline-flex min-h-11 items-center justify-center rounded-full border border-[#9a4032]/40 px-5 text-xs font-semibold uppercase tracking-[.12em] text-[#9a4032] transition hover:bg-[#9a4032] hover:text-white focus:outline-none focus:ring-2 focus:ring-[#9a4032]/50 focus:ring-offset-2"
    >{{ __('Delete account') }}</button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 sm:p-8">
            @csrf
            @method('delete')

            <h2 class="text-xl font-medium tracking-tight text-[#171b1a]">
                {{ __('Are you sure you want to delete your account?') }}
            </h2>

            <p class="mt-3 text-sm leading-6 text-[#626762]">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
            </p>

            <div class="mt-6 grid gap-2">
                <label for="password" class="text-xs font-semibold tracking-wide text-[#171b1a]">{{ __('Password') }}</label>
                <input id="password" name="password" type="password" class="min-h-12 w-full rounded-sm border border-[#171b1a35] bg-[#fffdfa] px-4 py-3 text-sm text-[#171b1a] outline-none transition focus:border-[#171b1a] focus:ring-2 focus:ring-[#d8ff76]/60" placeholder="{{ __('Password') }}" required autocomplete="current-password">

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-7 flex flex-wrap justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close')" class="inline-flex min-h-11 items-center justify-center rounded-full border border-[#171b1a35] px-5 text-xs font-semibold uppercase tracking-[.1em] text-[#171b1a] transition hover:bg-[#e9e5dc] focus:outline-none focus:ring-2 focus:ring-[#171b1a]/30">
                    {{ __('Cancel') }}
                </button>

                <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-full bg-[#9a4032] px-5 text-xs font-semibold uppercase tracking-[.1em] text-white transition hover:bg-[#7f3025] focus:outline-none focus:ring-2 focus:ring-[#9a4032]/50 focus:ring-offset-2">
                    {{ __('Delete Account') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
