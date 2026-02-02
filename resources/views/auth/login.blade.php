<!DOCTYPE html>
<html lang="ckb" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('app.login') }} - {{ __('app.name') }}</title>
    <link href="https://fonts.bunny.net/css?family=noto-sans-arabic:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [dir="rtl"] { font-family: 'Noto Sans Arabic', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-amber-900 flex items-center justify-center p-4" dir="rtl">
    <div class="w-full max-w-md">
        <div class="rounded-2xl bg-white/10 backdrop-blur-xl shadow-2xl border border-white/20 p-8">
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-white">{{ __('app.name') }}</h1>
                <p class="mt-2 text-amber-200/90 text-sm">{{ __('app.login_subtitle') }}</p>
            </div>
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-white/90 mb-1">{{ __('app.email') }}</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                           class="w-full rounded-lg border border-white/30 bg-white/10 px-4 py-3 text-white placeholder-white/50 focus:border-amber-400 focus:ring-2 focus:ring-amber-400/30 transition @error('email') border-red-400 @enderror">
                    @error('email')
                        <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-white/90 mb-1">{{ __('app.password') }}</label>
                    <input type="password" name="password" id="password" required
                           class="w-full rounded-lg border border-white/30 bg-white/10 px-4 py-3 text-white placeholder-white/50 focus:border-amber-400 focus:ring-2 focus:ring-amber-400/30 transition @error('password') border-red-400 @enderror">
                    @error('password')
                        <p class="mt-1 text-sm text-red-300">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="remember" id="remember" class="rounded border-white/30 bg-white/10 text-amber-500 focus:ring-amber-400">
                    <label for="remember" class="text-sm text-white/80">{{ __('app.remember') }}</label>
                </div>
                <button type="submit" class="w-full rounded-lg bg-amber-500 px-4 py-3 font-semibold text-slate-900 shadow-lg hover:bg-amber-400 focus:ring-2 focus:ring-amber-400 focus:ring-offset-2 focus:ring-offset-slate-800 transition">
                    {{ __('app.login') }}
                </button>
            </form>
        </div>
    </div>
</body>
</html>
