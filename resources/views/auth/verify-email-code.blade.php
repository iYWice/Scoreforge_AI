<x-guest-layout>
    <div class="mb-5 text-center">
        <h1 class="text-2xl font-black text-slate-950">Verify your email</h1>
        <p class="mt-2 text-sm text-slate-600">
            Enter the 6-digit code sent to <strong>{{ auth()->user()->email }}</strong>.
        </p>
    </div>

    @if (session('status') === 'verification-code-sent')
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">
            A new verification code was sent. It expires in 15 minutes.
        </div>
    @endif

    @if ($errors->has('code'))
        <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            {{ $errors->first('code') }}
        </div>
    @endif

    <form method="POST" action="{{ route('verification.code.verify') }}" class="space-y-5">
        @csrf

        <div>
            <label for="code" class="mb-2 block text-center text-xs font-extrabold uppercase tracking-[0.16em] text-slate-500">
                6-Digit Verification Code
            </label>
            <input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code"
                maxlength="6" pattern="[0-9]{6}" required autofocus
                value="{{ old('code') }}"
                class="block w-full rounded-xl border-slate-300 px-4 py-4 text-center font-mono text-2xl font-black tracking-[0.35em] text-slate-950 focus:border-indigo-500 focus:ring-indigo-500">
        </div>

        <button type="submit"
            class="w-full rounded-xl bg-indigo-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-200 transition hover:bg-indigo-700">
            Verify Email
        </button>
    </form>

    <form method="POST" action="{{ route('verification.code.send') }}" class="mt-4">
        @csrf
        <button type="submit" class="w-full rounded-xl border border-slate-300 px-5 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
            Resend verification code
        </button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="mt-3 text-center">
        @csrf
        <button type="submit" class="text-sm font-semibold text-slate-500 hover:text-slate-800">Log out</button>
    </form>
</x-guest-layout>
