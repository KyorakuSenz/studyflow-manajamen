<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyFlow — Courses</title>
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
        $totalCredits = $courses->sum('credits');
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
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-2.5 px-2.5 py-2 text-[13px] font-medium text-slate-600 hover:bg-slate-100/70 hover:text-slate-900 rounded-lg transition">
                    <i class="fa-regular fa-circle-check w-4 text-center text-slate-400"></i>
                    <span>Tasks</span>
                </a>
                <a href="{{ route('calendar.index') }}" class="flex items-center space-x-2.5 px-2.5 py-2 text-[13px] font-medium text-slate-600 hover:bg-slate-100/70 hover:text-slate-900 rounded-lg transition">
                    <i class="fa-regular fa-calendar w-4 text-center text-slate-400"></i>
                    <span>Calendar</span>
                </a>
                <a href="{{ route('courses.index') }}" class="flex items-center justify-between px-2.5 py-2 text-[13px] font-medium text-blue-700 bg-blue-50/90 rounded-lg">
                    <div class="flex items-center space-x-2.5">
                        <i class="fa-solid fa-book-open w-4 text-center text-blue-600 text-xs"></i>
                        <span>Courses</span>
                    </div>
                    <span class="text-[11px] font-semibold bg-blue-100/80 text-blue-700 px-1.5 py-0.5 rounded-md tabular-nums">{{ $courses->count() }}</span>
                </a>
                <a href="{{ route('focus.index') }}" class="flex items-center space-x-2.5 px-2.5 py-2 text-[13px] font-medium text-slate-600 hover:bg-slate-100/70 hover:text-slate-900 rounded-lg transition">
                    <i class="fa-regular fa-clock w-4 text-center text-slate-400"></i>
                    <span>Focus</span>
                </a>
            </nav>

            <!-- Ringkasan SKS -->
            <div class="pt-4 border-t border-slate-100 px-2.5 space-y-2">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Academic Load</span>
                <div class="bg-slate-50 border border-slate-200/70 rounded-lg p-3 space-y-1">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500">Total Mata Kuliah</span>
                        <span class="font-semibold text-slate-800 tabular-nums">{{ $courses->count() }} MK</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500">Total Beban</span>
                        <span class="font-semibold text-blue-600 tabular-nums">{{ $totalCredits }} SKS</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-slate-100">
           <div class="flex items-center justify-between gap-2">
            <a href="{{ route('profile.edit') }}" title="Pengaturan Profil"
                class="flex items-center space-x-2.5 min-w-0 flex-1 hover:bg-slate-100/80 rounded-lg p-1.5 -ml-1.5 transition cursor-pointer">
                    <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 font-semibold flex items-center justify-center text-[11px] flex-shrink-0">
                    {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 2)) }}
                </div>
                    <p class="font-medium text-xs text-slate-700 truncate">{{ Auth::user()->name ?? 'Student' }}</p>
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
                    <h1 class="text-sm font-semibold text-slate-800">Registered Courses</h1>
                    <span class="text-xs text-slate-400 hidden sm:inline">{{ $totalCredits }} SKS terdaftar</span>
                </div>
            </div>

            <div class="flex items-center space-x-2">
                <a href="{{ route('dashboard') }}"
                    class="border border-slate-200 hover:border-slate-300 bg-white hover:bg-slate-50 text-slate-600 font-medium text-xs px-3 py-1.5 rounded-lg flex items-center space-x-1.5 transition">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i>
                    <span class="hidden sm:inline">Tasks</span>
                </a>
                <button onclick="document.getElementById('addCourseModal').classList.remove('hidden')"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium text-xs px-3.5 py-1.5 rounded-lg flex items-center space-x-1.5 shadow-xs transition">
                    <i class="fa-solid fa-plus text-[10px]"></i>
                    <span>Add Course</span>
                </button>
            </div>
        </header>

        <!-- Body -->
        <div class="flex-1 overflow-y-auto px-4 md:px-8 py-6 md:py-8">
            <div class="max-w-5xl mx-auto space-y-5 pb-16">

                <!-- Flash Alerts -->
                @if(session('success'))
                    <div id="flashAlert" class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-2.5 rounded-lg text-xs font-medium flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <i class="fa-solid fa-circle-check text-emerald-600"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button onclick="document.getElementById('flashAlert').remove()" class="text-emerald-600 hover:text-emerald-800 ml-4">✕</button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-2.5 rounded-lg text-xs space-y-1">
                        @foreach($errors->all() as $error)
                            <p>• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <!-- Course Cards Grid -->
                @if($courses->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($courses as $course)
                            @php
                                $cColor       = $course->color_hex ?? '#2563EB';
                                $pendingCount = $course->tasks->where('status', '!=', 'done')->count();
                            @endphp
                            <div class="group bg-white border border-slate-200/80 hover:border-slate-300/90 rounded-xl p-5 shadow-[0_1px_3px_rgba(15,23,42,0.03)] transition flex flex-col justify-between space-y-4">

                                <!-- Card Top: Badge & CRUD Actions -->
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-center space-x-3 min-w-0">
                                        <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white font-bold text-xs flex-shrink-0 shadow-2xs"
                                             @style(["background-color: {$cColor}"])>
                                            {{ substr($course->course_code, 0, 3) }}
                                        </div>
                                        <div class="min-w-0">
                                            <div class="flex items-center space-x-2">
                                                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-md"
                                                      @style(["background-color: {$cColor}15", "color: {$cColor}"])>
                                                    {{ $course->course_code }}
                                                </span>
                                                <span class="text-[11px] font-medium text-slate-400">{{ $course->credits }} SKS</span>
                                            </div>
                                            <h3 class="font-semibold text-[14px] text-slate-800 truncate mt-1">{{ $course->course_name }}</h3>
                                        </div>
                                    </div>

                                    <!-- Edit & Delete Buttons -->
                                    <div class="flex items-center space-x-1 flex-shrink-0">
                                        <button type="button"
                                            onclick="openEditCourseModal(
                                                {{ $course->id }},
                                                {{ json_encode($course->course_code) }},
                                                {{ json_encode($course->course_name) }},
                                                {{ json_encode($course->lecturer_name) }},
                                                {{ json_encode($course->room ?? '-') }},
                                                {{ json_encode($course->schedule_time ?? '') }},
                                                {{ $course->credits }},
                                                {{ json_encode($cColor) }}
                                            )"
                                            title="Edit mata kuliah"
                                            class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-md transition">
                                            <i class="fa-regular fa-pen-to-square text-xs"></i>
                                        </button>
                                        <form action="{{ route('courses.destroy', $course->id) }}" method="POST"
                                              data-name="{{ $course->course_name }}"
                                              onsubmit="return confirm('Hapus mata kuliah ' + this.dataset.name + '? Semua tugas di dalamnya juga akan terhapus.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus mata kuliah"
                                                class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-md transition">
                                                <i class="fa-regular fa-trash-can text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <!-- Card Middle: Metadata Box -->
                                <div class="bg-[#F7F9FC] border border-slate-100 rounded-lg p-3.5 grid grid-cols-2 gap-3 text-xs">
                                    <div>
                                        <span class="block text-[10px] font-semibold uppercase tracking-wider text-slate-400">Dosen</span>
                                        <span class="font-medium text-slate-700 truncate block mt-0.5">{{ $course->lecturer_name }}</span>
                                    </div>
                                    <div>
                                        <span class="block text-[10px] font-semibold uppercase tracking-wider text-slate-400">Ruang</span>
                                        <span class="font-medium text-slate-700 truncate block mt-0.5">{{ $course->room ?? '-' }}</span>
                                    </div>
                                    <div class="col-span-2 pt-2 border-t border-slate-200/60 flex items-center justify-between">
                                        <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Jadwal</span>
                                        <span class="font-medium text-blue-600 flex items-center space-x-1.5">
                                            <i class="fa-regular fa-calendar text-[10px]"></i>
                                            <span>{{ $course->schedule_time }}</span>
                                        </span>
                                    </div>
                                </div>

                                <!-- Card Bottom -->
                                <div class="pt-1 flex items-center justify-between text-xs">
                                    <span class="text-slate-500">
                                        Active Tasks: <strong class="text-slate-800 font-semibold">{{ $pendingCount }} pending</strong>
                                    </span>
                                    <a href="{{ route('dashboard') }}" class="text-blue-600 hover:text-blue-700 font-medium inline-flex items-center space-x-1 transition">
                                        <span>View tasks</span>
                                        <span>→</span>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-white border border-slate-200/80 rounded-xl py-16 text-center space-y-2">
                        <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mx-auto mb-2">
                            <i class="fa-solid fa-book-open text-xs"></i>
                        </div>
                        <p class="text-sm font-medium text-slate-700">Belum ada mata kuliah terdaftar</p>
                        <p class="text-xs text-slate-400">Klik "+ Add Course" atau minta Study Assistant mencatat tugas beserta mata kuliahnya.</p>
                    </div>
                @endif

            </div>
        </div>
    </main>

    <!-- 3. MODAL ADD COURSE -->
    <div id="addCourseModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-[1px] flex items-center justify-center hidden z-50 p-4">
        <div class="bg-white rounded-xl w-full max-w-md p-6 shadow-xl border border-slate-200">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-sm text-slate-800">Add Course</h3>
                <button onclick="document.getElementById('addCourseModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 text-xs">✕</button>
            </div>
            <form action="{{ route('courses.store') }}" method="POST" class="space-y-3.5">
                @csrf
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Kode MK</label>
                        <input type="text" name="course_code" maxlength="20" required placeholder="IF401"
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-500">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs font-medium text-slate-600 mb-1">Nama Mata Kuliah</label>
                        <input type="text" name="course_name" required placeholder="Contoh: Jaringan Komputer"
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-500">
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div class="col-span-2">
                        <label class="block text-xs font-medium text-slate-600 mb-1">Dosen Pengampu</label>
                        <input type="text" name="lecturer_name" required placeholder="Nama dosen"
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">SKS</label>
                        <input type="number" name="credits" min="1" max="6" value="3" required
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-500">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Hari</label>
                        <select name="day" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-500 bg-white">
                            <option value="Monday">Senin (Monday)</option>
                            <option value="Tuesday">Selasa (Tuesday)</option>
                            <option value="Wednesday">Rabu (Wednesday)</option>
                            <option value="Thursday">Kamis (Thursday)</option>
                            <option value="Friday">Jumat (Friday)</option>
                            <option value="Saturday">Sabtu (Saturday)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Jam Kuliah</label>
                        <input type="text" name="time" required placeholder="08:00 - 10:00"
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-500">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Ruangan</label>
                        <input type="text" name="room" placeholder="Lab Komputer 1"
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Warna Label</label>
                        <select name="color_hex" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-500 bg-white">
                            <option value="#2563EB">Biru (Blue)</option>
                            <option value="#0EA5E9">Biru Langit (Sky)</option>
                            <option value="#059669">Hijau (Emerald)</option>
                            <option value="#D97706">Kuning Hangat (Amber)</option>
                            <option value="#E11D48">Merah Mawar (Rose)</option>
                            <option value="#475569">Abu Slate</option>
                        </select>
                    </div>
                </div>
                <div class="pt-2 flex justify-end space-x-2">
                    <button type="button" onclick="document.getElementById('addCourseModal').classList.add('hidden')" class="px-3.5 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-100 rounded-lg">Batal</button>
                    <button type="submit" class="px-3.5 py-1.5 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-xs">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- 4. MODAL EDIT COURSE -->
    <div id="editCourseModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-[1px] flex items-center justify-center hidden z-50 p-4">
        <div class="bg-white rounded-xl w-full max-w-md p-6 shadow-xl border border-slate-200">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-sm text-slate-800">Edit Course</h3>
                <button onclick="document.getElementById('editCourseModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 text-xs">✕</button>
            </div>
            <form id="editCourseForm" method="POST" class="space-y-3.5">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Kode MK</label>
                        <input type="text" name="course_code" id="editCourseCode" maxlength="20" required
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-500">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs font-medium text-slate-600 mb-1">Nama Mata Kuliah</label>
                        <input type="text" name="course_name" id="editCourseName" required
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-500">
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div class="col-span-2">
                        <label class="block text-xs font-medium text-slate-600 mb-1">Dosen Pengampu</label>
                        <input type="text" name="lecturer_name" id="editLecturerName" required
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">SKS</label>
                        <input type="number" name="credits" id="editCredits" min="1" max="6" required
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-500">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Hari</label>
                        <select name="day" id="editCourseDay" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-500 bg-white">
                            <option value="Monday">Senin (Monday)</option>
                            <option value="Tuesday">Selasa (Tuesday)</option>
                            <option value="Wednesday">Rabu (Wednesday)</option>
                            <option value="Thursday">Kamis (Thursday)</option>
                            <option value="Friday">Jumat (Friday)</option>
                            <option value="Saturday">Sabtu (Saturday)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Jam Kuliah</label>
                        <input type="text" name="time" id="editCourseTime" required placeholder="08:00 - 10:00"
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-500">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Ruangan</label>
                        <input type="text" name="room" id="editCourseRoom"
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Warna Label</label>
                        <select name="color_hex" id="editCourseColor" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-500 bg-white">
                            <option value="#2563EB">Biru (Blue)</option>
                            <option value="#0EA5E9">Biru Langit (Sky)</option>
                            <option value="#059669">Hijau (Emerald)</option>
                            <option value="#D97706">Kuning Hangat (Amber)</option>
                            <option value="#E11D48">Merah Mawar (Rose)</option>
                            <option value="#475569">Abu Slate</option>
                        </select>
                    </div>
                </div>
                <div class="pt-2 flex justify-end space-x-2">
                    <button type="button" onclick="document.getElementById('editCourseModal').classList.add('hidden')" class="px-3.5 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-100 rounded-lg">Batal</button>
                    <button type="submit" class="px-3.5 py-1.5 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-xs">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('mainSidebar').classList.toggle('-translate-x-full');
            document.getElementById('mobileSidebarBackdrop').classList.toggle('hidden');
        }

        function openEditCourseModal(id, code, name, lecturer, room, scheduleTime, credits, colorHex) {
            document.getElementById('editCourseForm').action = `/courses/${id}`;
            document.getElementById('editCourseCode').value = code;
            document.getElementById('editCourseName').value = name;
            document.getElementById('editLecturerName').value = lecturer;
            document.getElementById('editCourseRoom').value = room === '-' ? '' : room;
            document.getElementById('editCredits').value = credits;

            let day = 'Monday';
            let time = '08:00 - 10:00';
            if (scheduleTime && scheduleTime.includes('·')) {
                const parts = scheduleTime.split('·');
                day = parts[0].trim();
                time = parts[1].trim();
            } else if (scheduleTime && scheduleTime !== 'TBA') {
                time = scheduleTime;
            }
            document.getElementById('editCourseDay').value = day;
            document.getElementById('editCourseTime').value = time;

            const colorSelect = document.getElementById('editCourseColor');
            const hasOption = Array.from(colorSelect.options).some(opt => opt.value.toLowerCase() === (colorHex || '').toLowerCase());
            colorSelect.value = hasOption ? colorHex.toUpperCase() : '#2563EB';

            document.getElementById('editCourseModal').classList.remove('hidden');
        }
    </script>
</body>
</html>