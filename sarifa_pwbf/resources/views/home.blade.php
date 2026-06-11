<x-guest-layout>
    <div class="text-center space-y-4">
        <div>
            <h1 class="text-3xl font-semibold text-gray-900 dark:text-gray-100">Sistem RBAC Laravel + Filament</h1>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Login sebagai Admin atau User untuk mengakses dashboard sesuai peran Anda.</p>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 justify-center max-w-md mx-auto">
            <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-md bg-indigo-600 px-4 py-3 text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                Login
            </a>
            <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-gray-800 dark:focus:ring-offset-gray-800">
                Register
            </a>
        </div>

        <div class="mt-6 text-sm text-gray-600 dark:text-gray-400 space-y-2">
            <p>Admin default: admin@example.com / password</p>
            <p>User default: test@example.com / password</p>
        </div>
    </div>
</x-guest-layout>
