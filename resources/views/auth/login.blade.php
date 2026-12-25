<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in – My Lyrics</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center p-4">
    <main class="w-full max-w-md">
        <div class="mb-6 text-center">
            <a href="{{ route('lyrics.index') }}" class="app-brand justify-center">
                <span aria-hidden="true">♫</span> My Lyrics
            </a>
            <p class="mt-2 text-sm" style="color: var(--app-muted)">Sign in to your account</p>
        </div>

        <section class="app-card">
            <header class="app-card-header">
                {{-- <h1 class="text-lg font-semibold">Welcome back</h1> --}}
            </header>
            <div class="app-card-body">
                <form action="{{ route('dashboard.login.post') }}" method="POST" class="space-y-5" novalidate>
                    @csrf
                    <div class="mb-5">
                        <label for="email" class="app-label">Email address</label>
                        <input type="email" id="email" name="email"
                               class="app-input @error('email') app-input-error @enderror"
                               value="{{ old('email') }}" placeholder="you@example.com" autocomplete="username"
                               @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                        @error('email')
                            <span id="email-error" class="app-error" role="alert">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="password" class="app-label">Password</label>
                        <input type="password" id="password" name="password"
                               class="app-input @error('password') app-input-error @enderror"
                               placeholder="Enter your password" autocomplete="current-password"
                               @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                        @error('password')
                            <span id="password-error" class="app-error" role="alert">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-6 flex items-center justify-between gap-3">
                        <label for="remember" class="flex items-center gap-2 text-sm">
                            <input type="checkbox" id="remember" name="remember"
                                   class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            Remember me
                        </label>
                        <a href="#" class="text-sm font-medium text-indigo-600 hover:text-indigo-700">Forgot password?</a>
                    </div>

                    <button type="submit" class="app-button app-button-primary w-full">Sign in</button>
                </form>
            </div>
        </section>
    </main>
</body>
</html>
