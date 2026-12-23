<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyFlow — Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; }
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="bg-[#F7F9FC] text-slate-800 antialiased flex flex-col md:flex-row min-h-screen md:h-screen md:overflow-hidden text-sm">

    @php
        $user          = $user ?? Auth::user();
        $courseCount   = $user->courses()->count();
        $activeCount   = $user->tasks()->whereIn('status', ['todo', 'in_progress'])->count();
        $doneCount     = $user->tasks()->where('status', 'done')->count();
        $initials      = strtoupper(substr($user->name ?? 'U', 0, 2));
        $joinedLabel   = $user->created_at ? $user->created_at->format('j M Y') : '-';
    @endphp

    <!-- MOBILE SIDEBAR BACKDROP -->
    <div id="mobileSidebarBackdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/30 z-30 hidden md:hidden"></div>

    <!-- 1. LEFT SIDEBAR -->
    <aside id="mainSidebar" class="fixed inset-y-0 left-0 z-40 w-60 bg-white border-r border-slate-200/80 flex flex-col justify-between transform -translate-x-full transition-transform duration-200 ease-out md:relative md:translate-x-0 md:flex-shrink-0">
        <div class="p-4 space-y-6 overflow-y-auto">
            <!-- Brand -->
            <div class="flex items-center justify-between px-2 pt-1">
                <div class="flex items-center space-x-2.5">
                    <div class="w-7 h-7 bg-blue-600 rounded-lg flex items-center justify-center text-white text-xs font-bold shadow-xs">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <span class="text-[15px] font-semibold text-slate-800 tracking-tight">StudyFlow</span>
                </div>
                <button onclick="toggleSidebar()" class="md:hidden text-slate-400 hover:text-slate-700 p-1">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Primary Nav -->
            <nav class="space-y-1">
                <a href="{{ route('dashboard') }}" class="flex items-center justify-between px-2.5 py-2 text-[13px] font-medium text-slate-600 hover:bg-slate-100/70 hover:text-slate-900 rounded-lg transition">
                    <div class="flex items-center space-x-2.5">
                        <i class="fa-regular fa-circle-check w-4 text-center text-slate-400"></i>
                        <span>Tasks</span>
                    </div>
                    <span class="text-[11px] text-slate-400 tabular-nums">{{ $activeCount }}</span>
                </a>
                <a href="{{ route('calendar.index') }}" class="flex items-center space-x-2.5 px-2.5 py-2 text-[13px] font-medium text-slate-600 hover:bg-slate-100/70 hover:text-slate-900 rounded-lg transition">
                    <i class="fa-regular fa-calendar w-4 text-center text-slate-400"></i>
                    <span>Calendar</span>
                </a>
                <a href="{{ route('courses.index') }}" class="flex items-center justify-between px-2.5 py-2 text-[13px] font-medium text-slate-600 hover:bg-slate-100/70 hover:text-slate-900 rounded-lg transition">
                    <div class="flex items-center space-x-2.5">
                        <i class="fa-solid fa-book-open w-4 text-center text-slate-400 text-xs"></i>
                        <span>Courses</span>
                    </div>
                    <span class="text-[11px] text-slate-400 tabular-nums">{{ $courseCount }}</span>
                </a>
                <a href="{{ route('focus.index') }}" class="flex items-center space-x-2.5 px-2.5 py-2 text-[13px] font-medium text-slate-600 hover:bg-slate-100/70 hover:text-slate-900 rounded-lg transition">
                    <i class="fa-regular fa-clock w-4 text-center text-slate-400"></i>
                    <span>Focus</span>
                </a>
            </nav>

            <!-- Ringkasan Akun -->
            <div class="pt-4 border-t border-slate-100 px-2.5 space-y-2">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Ringkasan Akun</span>
                <div class="bg-slate-50 border border-slate-200/70 rounded-lg p-3 space-y-1.5 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Mata Kuliah</span>
                        <span class="font-semibold text-slate-800 tabular-nums">{{ $courseCount }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Tugas Aktif</span>
                        <span class="font-semibold text-blue-600 tabular-nums">{{ $activeCount }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Tugas Selesai</span>
                        <span class="font-semibold text-emerald-600 tabular-nums">{{ $doneCount }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Footer (Active Profile) -->
        <div class="p-4 border-t border-slate-100">
            <div class="flex items-center justify-between gap-2">
                <a href="{{ route('profile.edit') }}" class="flex items-center space-x-2.5 min-w-0 flex-1 bg-blue-50/90 text-blue-700 rounded-lg p-1.5 -ml-1.5 transition" title="Pengaturan Profil">
                    <div class="w-7 h-7 rounded-full bg-blue-600 text-white font-semibold flex items-center justify-center text-[11px] flex-shrink-0">
                        {{ $initials }}
                    </div>
                    <p class="font-medium text-xs truncate">{{ $user->name }}</p>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Keluar" class="text-slate-400 hover:text-rose-600 p-1.5 rounded-md hover:bg-rose-50 transition">
                        <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- 2. MAIN WORKSPACE -->
    <main class="flex-1 flex flex-col min-w-0 bg-[#F7F9FC]">
        <!-- Header -->
        <header class="h-14 bg-white border-b border-slate-200/80 px-4 md:px-8 flex items-center justify-between flex-shrink-0">
            <div class="flex items-center space-x-3">
                <button onclick="toggleSidebar()" class="md:hidden w-8 h-8 rounded-lg border border-slate-200 flex items-center justify-center text-slate-600 hover:bg-slate-50">
                    <i class="fa-solid fa-bars text-xs"></i>
                </button>
                <div class="flex items-baseline space-x-2.5">
                    <h1 class="text-sm font-semibold text-slate-800">Profile Settings</h1>
                    <span class="text-xs text-slate-400 hidden sm:inline">Kelola akun dan keamanan</span>
                </div>
            </div>

            <a href="{{ route('dashboard') }}"
                class="border border-slate-200 hover:border-slate-300 bg-white hover:bg-slate-50 text-slate-600 font-medium text-xs px-3 py-1.5 rounded-lg flex items-center space-x-1.5 transition">
                <i class="fa-solid fa-arrow-left text-[10px]"></i>
                <span class="hidden sm:inline">Tasks</span>
            </a>
        </header>

        <!-- Content -->
        <div class="flex-1 overflow-y-auto px-4 md:px-8 py-6 md:py-8">
            <div class="max-w-3xl mx-auto space-y-5 pb-16">

                <!-- Flash Alerts -->
                @if (session('status') === 'profile-updated')
                    <div id="flashProfile" class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-2.5 rounded-lg text-xs font-medium flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <i class="fa-solid fa-circle-check text-emerald-600"></i>
                            <span>Profil berhasil diperbarui.</span>
                        </div>
                        <button onclick="document.getElementById('flashProfile').remove()" class="text-emerald-600 hover:text-emerald-800 ml-4">✕</button>
                    </div>
                @endif

                @if (session('status') === 'password-updated')
                    <div id="flashPassword" class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-2.5 rounded-lg text-xs font-medium flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <i class="fa-solid fa-circle-check text-emerald-600"></i>
                            <span>Kata sandi berhasil diganti.</span>
                        </div>
                        <button onclick="document.getElementById('flashPassword').remove()" class="text-emerald-600 hover:text-emerald-800 ml-4">✕</button>
                    </div>
                @endif

                <!-- Identity Card -->
                <div class="bg-white border border-slate-200/80 rounded-xl p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center space-x-4 min-w-0">
                        <div class="w-12 h-12 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-base flex-shrink-0">
                            {{ $initials }}
                        </div>
                        <div class="min-w-0">
                            <h2 class="text-[15px] font-semibold text-slate-800 truncate">{{ $user->name }}</h2>
                            <p class="text-xs text-slate-500 truncate">{{ $user->email }}</p>
                        </div>
                    </div>
                    <div class="text-xs text-slate-400 sm:text-right flex-shrink-0">
                        <span class="block text-[10px] font-semibold uppercase tracking-wider text-slate-400">Bergabung</span>
                        <span class="font-medium text-slate-600">{{ $joinedLabel }}</span>
                    </div>
                </div>

                <!-- Form 1: Informasi Profil -->
                <div class="bg-white border border-slate-200/80 rounded-xl p-5 sm:p-6 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
                    <div class="mb-4">
                        <h3 class="text-sm font-semibold text-slate-800">Informasi Profil</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Ubah nama tampilan dan alamat email akun kamu.</p>
                    </div>

                    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                        @csrf
                    </form>

                    <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
                        @csrf
                        @method('patch')

                        <div>
                            <label for="name" class="block text-xs font-medium text-slate-600 mb-1">Nama Lengkap</label>
                            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name"
                                class="w-full max-w-md border border-slate-200 rounded-lg px-3 py-2 text-xs text-slate-800 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition">
                            @error('name')
                                <p class="mt-1 text-[11px] text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-medium text-slate-600 mb-1">Alamat Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username"
                                class="w-full max-w-md border border-slate-200 rounded-lg px-3 py-2 text-xs text-slate-800 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition">
                            @error('email')
                                <p class="mt-1 text-[11px] text-rose-600">{{ $message }}</p>
                            @enderror

                            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                                <div class="mt-2 text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2 max-w-md">
                                    Email belum terverifikasi.
                                    <button form="send-verification" class="underline font-medium hover:text-amber-900 ml-1">
                                        Kirim ulang link verifikasi
                                    </button>
                                </div>
                                @if (session('status') === 'verification-link-sent')
                                    <p class="mt-1.5 text-[11px] font-medium text-emerald-600">
                                        Link verifikasi baru udah dikirim ke email kamu.
                                    </p>
                                @endif
                            @endif
                        </div>

                        <div class="pt-1">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium text-xs px-4 py-2 rounded-lg shadow-xs transition">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Form 2: Ganti Kata Sandi -->
                <div class="bg-white border border-slate-200/80 rounded-xl p-5 sm:p-6 shadow-[0_1px_3px_rgba(15,23,42,0.03)]">
                    <div class="mb-4">
                        <h3 class="text-sm font-semibold text-slate-800">Ganti Kata Sandi</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Pakai kata sandi yang cukup panjang dan unik biar akun tetap aman.</p>
                    </div>

                    <form method="post" action="{{ route('password.update') }}" class="space-y-4">
                        @csrf
                        @method('put')

                        <div>
                            <label for="update_password_current_password" class="block text-xs font-medium text-slate-600 mb-1">Kata Sandi Saat Ini</label>
                            <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password"
                                class="w-full max-w-md border border-slate-200 rounded-lg px-3 py-2 text-xs text-slate-800 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition">
                            @foreach ($errors->updatePassword->get('current_password') as $message)
                                <p class="mt-1 text-[11px] text-rose-600">{{ $message }}</p>
                            @endforeach
                        </div>

                        <div>
                            <label for="update_password_password" class="block text-xs font-medium text-slate-600 mb-1">Kata Sandi Baru</label>
                            <input id="update_password_password" name="password" type="password" autocomplete="new-password"
                                class="w-full max-w-md border border-slate-200 rounded-lg px-3 py-2 text-xs text-slate-800 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition">
                            @foreach ($errors->updatePassword->get('password') as $message)
                                <p class="mt-1 text-[11px] text-rose-600">{{ $message }}</p>
                            @endforeach
                        </div>

                        <div>
                            <label for="update_password_password_confirmation" class="block text-xs font-medium text-slate-600 mb-1">Konfirmasi Kata Sandi Baru</label>
                            <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                                class="w-full max-w-md border border-slate-200 rounded-lg px-3 py-2 text-xs text-slate-800 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10 transition">
                            @foreach ($errors->updatePassword->get('password_confirmation') as $message)
                                <p class="mt-1 text-[11px] text-rose-600">{{ $message }}</p>
                            @endforeach
                        </div>

                        <div class="pt-1">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium text-xs px-4 py-2 rounded-lg shadow-xs transition">
                                Update Sandi
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Card 3: Hapus Akun -->
                <div class="bg-white border border-rose-200/80 rounded-xl p-5 sm:p-6 shadow-[0_1px_3px_rgba(15,23,42,0.03)] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-0.5 max-w-lg">
                        <h3 class="text-sm font-semibold text-rose-700">Hapus Akun</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Akun yang udah dihapus nggak bisa dibalikin lagi. Pastiin nggak ada data tugas penting yang masih dibutuhin.</p>
                    </div>
                    <button type="button" onclick="openDeleteModal()"
                        class="bg-rose-600 hover:bg-rose-700 text-white font-medium text-xs px-4 py-2 rounded-lg shadow-xs transition flex-shrink-0">
                        Hapus Akun
                    </button>
                </div>

            </div>
        </div>
    </main>

    <!-- 3. MODAL KONFIRMASI HAPUS AKUN -->
    <div id="deleteAccountModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-[1px] flex items-center justify-center {{ $errors->userDeletion->isNotEmpty() ? '' : 'hidden' }} z-50 p-4">
        <div class="bg-white rounded-xl w-full max-w-md p-6 shadow-xl border border-slate-200">
            <div class="flex justify-between items-center mb-3">
                <h3 class="font-semibold text-sm text-rose-700">Konfirmasi Hapus Akun</h3>
                <button type="button" onclick="closeDeleteModal()" class="text-slate-400 hover:text-slate-700 text-xs">✕</button>
            </div>
            <p class="text-xs text-slate-500 leading-relaxed mb-4">
                Masukin kata sandi akun kamu buat konfirmasi penghapusan akun permanen.
            </p>
            <form method="post" action="{{ route('profile.destroy') }}" class="space-y-4">
                @csrf
                @method('delete')
                <div>
                    <label for="delete_password" class="block text-xs font-medium text-slate-600 mb-1">Kata Sandi</label>
                    <input id="delete_password" name="password" type="password" required placeholder="Masukkan kata sandi"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs text-slate-800 focus:outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/10 transition">
                    @foreach ($errors->userDeletion->get('password') as $message)
                        <p class="mt-1 text-[11px] text-rose-600">{{ $message }}</p>
                    @endforeach
                </div>
                <div class="flex justify-end space-x-2 pt-1">
                    <button type="button" onclick="closeDeleteModal()" class="px-3.5 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-100 rounded-lg transition">
                        Batal
                    </button>
                    <button type="submit" class="px-3.5 py-1.5 text-xs font-medium text-white bg-rose-600 hover:bg-rose-700 rounded-lg shadow-xs transition">
                        Ya, Hapus Akun
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('mainSidebar').classList.toggle('-translate-x-full');
            document.getElementById('mobileSidebarBackdrop').classList.toggle('hidden');
        }

        function openDeleteModal() {
            document.getElementById('deleteAccountModal').classList.remove('hidden');
            document.getElementById('delete_password').focus();
        }

        function closeDeleteModal() {
            document.getElementById('deleteAccountModal').classList.add('hidden');
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeDeleteModal();
            }
        });
    </script>
</body>
</html>