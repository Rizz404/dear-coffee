<x-layouts.guest title="Admin Login">
    <div class="bg-primary p-6 text-on-primary">
        <h1 class="font-display text-3xl font-black tracking-tight">{{ config('app.name') }}</h1>
        <p class="mt-2 text-sm">Cafe admin. Sign in to manage your cafe's AI Barista.</p>
    </div>

    <div class="bg-surface p-6">
        @if ($errors->any())
            <x-ui.alert tone="danger" class="mb-4">{{ $errors->first() }}</x-ui.alert>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-4">
            @csrf
            <x-ui.input name="email" type="email" label="Email" :value="old('email')" required autofocus />
            <x-ui.input name="password" type="password" label="Password" required />
            <x-ui.checkbox name="remember" label="Remember me" />
            <x-ui.button type="submit" class="w-full">Sign in</x-ui.button>
        </form>
    </div>
</x-layouts.guest>
