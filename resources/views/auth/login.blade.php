<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Portfolio Seni</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-amber-50 via-orange-100 to-stone-200">

    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-8">

        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-amber-900">
                Portfolio Seni
            </h1>
            <p class="text-amber-700 mt-2">
                Login Admin
            </p>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 text-red-600 p-3 rounded-lg mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-amber-900 mb-2">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    class="w-full p-3 border border-amber-300 rounded-xl bg-amber-50 focus:outline-none focus:ring-2 focus:ring-amber-500"
                    placeholder="Masukkan Email"
                    required>
            </div>

            <div class="mb-6">
                <label class="block text-amber-900 mb-2">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="w-full p-3 border border-amber-300 rounded-xl bg-amber-50 focus:outline-none focus:ring-2 focus:ring-amber-500"
                    placeholder="Masukkan Password"
                    required>
            </div>

            <button
                type="submit"
                class="w-full bg-amber-700 hover:bg-amber-800 text-white py-3 rounded-xl font-semibold">
                Login
            </button>
        </form>

        <div class="text-center mt-6 text-sm text-amber-700">
            © {{ date('Y') }} Portfolio Seni
        </div>

    </div>

</body>
</html>