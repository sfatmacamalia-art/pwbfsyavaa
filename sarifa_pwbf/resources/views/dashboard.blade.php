
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body{
            font-family:'Plus Jakarta Sans',sans-serif;
        }
    </style>
</head>
<body class="bg-gray-950 text-white min-h-screen">

<div class="p-6">
    <div class="max-w-7xl mx-auto">

        <!-- Header -->
        <div class="flex justify-between items-center border-b border-gray-800 pb-4 mb-6">
            <h1 class="text-2xl font-bold">
                Dashboard <span class="text-purple-500">User</span>
            </h1>

            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-purple-600 flex items-center justify-center font-bold">
                    {{ strtoupper(substr(auth()->user()->name,0,2)) }}
                </div>

                <span class="text-gray-300">
                    {{ auth()->user()->name }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">

            <!-- Sidebar -->
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-4 h-fit">

                <h3 class="text-purple-400 font-semibold mb-4">
                    Menu Sidebar
                </h3>

                <div class="space-y-2">

                    <a href="{{ route('dashboard') }}"
                       class="block px-4 py-3 rounded-lg bg-purple-600 text-white font-medium">
                        Dashboard
                    </a>

                    <a href="{{ route('profile.edit') }}"
                       class="block px-4 py-3 rounded-lg bg-gray-800 hover:bg-gray-700 transition">
                        Profil
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                                class="w-full text-left px-4 py-3 rounded-lg bg-red-900/30 text-red-400 hover:bg-red-900/50 transition">
                            Logout
                        </button>
                    </form>

                </div>
            </div>

            <!-- Content -->
            <div class="md:col-span-3">

                <!-- Welcome Card -->
                <div class="bg-gradient-to-r from-purple-700 to-indigo-700 rounded-xl p-6 mb-6">
                    <h2 class="text-2xl font-bold">
                        Selamat Datang, {{ auth()->user()->name }}
                    </h2>

                    <p class="mt-2 text-purple-100">
                        Anda berhasil login sebagai User.
                    </p>
                </div>

                <!-- Informasi User -->
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">

                    <h3 class="text-lg font-semibold text-purple-400 mb-4">
                        Informasi Akun
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div class="bg-gray-950 border border-gray-800 rounded-lg p-4">
                            <p class="text-sm text-gray-500">Nama Lengkap</p>
                            <p>{{ auth()->user()->name }}</p>
                        </div>

                        <div class="bg-gray-950 border border-gray-800 rounded-lg p-4">
                            <p class="text-sm text-gray-500">Nama Panggilan</p>
                            <p>{{ auth()->user()->nickname ?? '-' }}</p>
                        </div>

                        <div class="bg-gray-950 border border-gray-800 rounded-lg p-4">
                            <p class="text-sm text-gray-500">Email</p>
                            <p>{{ auth()->user()->email }}</p>
                        </div>

                        <div class="bg-gray-950 border border-gray-800 rounded-lg p-4">
                            <p class="text-sm text-gray-500">Nomor Telepon</p>
                            <p>{{ auth()->user()->phone ?? '-' }}</p>
                        </div>

                    </div>

                    <div class="mt-4">
                        <span class="px-3 py-1 rounded-full bg-purple-500/20 text-purple-400 text-sm">
                            Role : {{ ucfirst(auth()->user()->role) }}
                        </span>
                    </div>

                </div>

            </div>

        </div>

    </div>
</div>

</body>
</html>
