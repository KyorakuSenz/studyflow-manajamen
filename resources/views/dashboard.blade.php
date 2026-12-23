<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyFlow — Tasks</title>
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
        $activeList      = $tasks->whereIn('status', ['todo', 'in_progress']);
        $doneList        = $tasks->where('status', 'done');
        $totalAllTasks   = $tasks->count();
        $progressPercent = $totalAllTasks > 0 ? round(($doneList->count() / $totalAllTasks) * 100) : 0;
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
                <a href="{{ route('dashboard') }}" class="flex items-center justify-between px-2.5 py-2 text-[13px] font-medium text-blue-700 bg-blue-50/90 rounded-lg">
                    <div class="flex items-center space-x-2.5">
                        <i class="fa-regular fa-circle-check w-4 text-center text-blue-600"></i>
                        <span>Tasks</span>
                    </div>
                    <span class="text-[11px] font-semibold bg-blue-100/80 text-blue-700 px-1.5 py-0.5 rounded-md tabular-nums">{{ $activeList->count() }}</span>
                </a>
                <a href="{{ route('calendar.index') }}" class="flex items-center space-x-2.5 px-2.5 py-2 text-[13px] font-medium text-slate-600 hover:bg-slate-100/70 hover:text-slate-900 rounded-lg transition">
                    <i class="fa-regular fa-calendar w-4 text-center text-slate-400"></i>
                    <span>Calendar</span>
                </a>
                <a href="{{ route('courses.index') }}" class="flex items-center space-x-2.5 px-2.5 py-2 text-[13px] font-medium text-slate-600 hover:bg-slate-100/70 hover:text-slate-900 rounded-lg transition">
                    <i class="fa-solid fa-book-open w-4 text-center text-slate-400 text-xs"></i>
                    <span>Courses</span>
                </a>
                <a href="{{ route('focus.index') }}" class="flex items-center space-x-2.5 px-2.5 py-2 text-[13px] font-medium text-slate-600 hover:bg-slate-100/70 hover:text-slate-900 rounded-lg transition">
                    <i class="fa-regular fa-clock w-4 text-center text-slate-400"></i>
                    <span>Focus</span>
                </a>
            </nav>

            <!-- Course Lists -->
            <div class="pt-4 border-t border-slate-100">
                <div class="flex items-center justify-between px-2.5 mb-2">
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Courses</span>
                    <a href="{{ route('courses.index') }}" class="text-slate-400 hover:text-blue-600 transition p-0.5" title="Kelola Mata Kuliah">
                        <i class="fa-solid fa-plus text-[10px]"></i>
                    </a>
                </div>
                <div class="space-y-0.5">
                    <button type="button" onclick="filterByCourse('all', this)" class="course-filter-btn w-full flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-lg text-[13px] font-medium bg-blue-50/70 text-blue-700 transition">
                        <span class="flex items-center space-x-2.5 min-w-0">
                            <span class="w-2 h-2 rounded-full bg-blue-600 flex-shrink-0"></span>
                            <span class="truncate">Semua Tugas</span>
                        </span>
                        <span class="text-[11px] text-blue-600/80 tabular-nums flex-shrink-0">{{ $activeList->count() }}</span>
                    </button>
                    @foreach($courses as $c)
                        @php $cCount = $activeList->where('course_id', $c->id)->count(); @endphp
                        <button type="button" onclick="filterByCourse('{{ $c->id }}', this)" class="course-filter-btn w-full flex items-center justify-between gap-2 px-2.5 py-1.5 rounded-lg text-[13px] font-normal text-slate-600 hover:bg-slate-100/70 hover:text-slate-900 transition">
                            <span class="flex items-center space-x-2.5 min-w-0 truncate">
                                <span class="w-2 h-2 rounded-full flex-shrink-0" @style(["background-color: " . ($c->color_hex ?? '#2563EB')])></span>
                                <span class="truncate">{{ $c->course_name }}</span>
                            </span>
                            <span class="text-[11px] text-slate-400 tabular-nums flex-shrink-0">{{ $cCount }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-slate-100 space-y-4">
            <div class="px-1">
                <div class="flex items-center justify-between text-[11px] mb-1.5">
                    <span class="text-slate-500 font-medium">Progress</span>
                    <span class="font-semibold text-emerald-600 tabular-nums">{{ $doneList->count() }}/{{ $totalAllTasks }} ({{ $progressPercent }}%)</span>
                </div>
                <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                    <div class="bg-emerald-500 h-full rounded-full transition-all duration-300" @style(["width: {$progressPercent}%"])></div>
                </div>
            </div>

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
                    <h1 class="text-sm font-semibold text-slate-800">My Tasks</h1>
                    <span class="text-xs text-slate-400 hidden sm:inline">{{ now()->format('D, j M Y') }}</span>
                </div>
            </div>

            <div class="flex items-center space-x-2">
                <!-- Search -->
                <div class="relative hidden sm:block w-52 lg:w-64">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-[11px] text-slate-400"></i>
                    <input type="text" id="taskSearchInput" oninput="searchTasks()" placeholder="Cari tugas..."
                        class="w-full bg-slate-50 border border-slate-200 rounded-lg pl-8 pr-3 py-1.5 text-xs text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-500/10 transition">
                </div>

                <!-- Primary CTA -->
                <button onclick="document.getElementById('taskModal').classList.remove('hidden')"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium text-xs px-3.5 py-1.5 rounded-lg flex items-center space-x-1.5 shadow-xs transition">
                    <i class="fa-solid fa-plus text-[10px]"></i>
                    <span>New task</span>
                </button>
            </div>
        </header>

        <!-- Task List Content -->
        <div class="flex-1 overflow-y-auto px-4 md:px-10 py-6 md:py-8">
            <div class="max-w-3xl mx-auto space-y-5 pb-20">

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

                <!-- Task Card Container -->
                <div class="bg-white border border-slate-200/80 rounded-xl shadow-[0_1px_3px_rgba(15,23,42,0.03)] overflow-hidden">

                    <!-- Quick Add Row -->
                    <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between gap-3 bg-slate-50/40">
                        <button onclick="document.getElementById('taskModal').classList.remove('hidden')"
                            class="flex items-center space-x-2.5 text-blue-600 hover:text-blue-700 transition group">
                            <span class="w-5 h-5 rounded-full border border-blue-400 group-hover:bg-blue-600 group-hover:border-blue-600 group-hover:text-white flex items-center justify-center text-[9px] transition">
                                <i class="fa-solid fa-plus"></i>
                            </span>
                            <span class="text-[13px] font-medium">Tambah tugas baru...</span>
                        </button>
                        <button type="button" onclick="toggleChatbot()" class="text-xs text-slate-500 hover:text-blue-600 transition whitespace-nowrap">
                            atau catat lewat chat →
                        </button>
                    </div>

                    <!-- Active Tasks -->
                    <div id="activeTasksContainer" class="divide-y divide-slate-100">
                        @forelse($activeList as $task)
                            @php
                                $cColor       = $task->course->color_hex ?? '#2563EB';
                                $dueStr       = is_string($task->due_date) ? $task->due_date : $task->due_date?->format('Y-m-d');
                                $dueFormatted = is_string($task->due_date) ? \Carbon\Carbon::parse($task->due_date)->format('D, j M') : $task->due_date?->format('D, j M');
                                $isOverdue    = $dueStr && \Carbon\Carbon::parse($dueStr)->isPast() && !\Carbon\Carbon::parse($dueStr)->isToday();
                            @endphp
                            <div class="task-row group px-5 py-3.5 flex items-start justify-between gap-4 hover:bg-blue-50/25 transition"
                                 data-course="{{ $task->course_id }}"
                                 data-title="{{ strtolower($task->title) }}">

                                <div class="flex items-start space-x-3.5 min-w-0 flex-1">
                                    <!-- Checkbox -->
                                    <form action="{{ route('tasks.updateStatus', $task->id) }}" method="POST" class="mt-0.5">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="done">
                                        <button type="submit" title="Tandai selesai"
                                            class="w-[19px] h-[19px] rounded-full border-2 border-slate-300 hover:border-emerald-500 hover:bg-emerald-50 flex items-center justify-center text-transparent hover:text-emerald-600 transition">
                                            <i class="fa-solid fa-check text-[9px]"></i>
                                        </button>
                                    </form>

                                    <!-- Task Body -->
                                    <div class="min-w-0 flex-1 space-y-1">
                                        <div class="flex items-center flex-wrap gap-2">
                                            <span class="font-medium text-[13.5px] text-slate-800 leading-snug">{{ $task->title }}</span>
                                            @if($task->priority === 'high')
                                                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-rose-50 text-rose-600 border border-rose-200/70">High</span>
                                            @elseif($task->priority === 'low')
                                                <span class="text-[10px] font-medium px-2 py-0.5 rounded-full bg-slate-100 text-slate-500">Low</span>
                                            @endif
                                        </div>

                                        @if($task->description)
                                            <p class="text-xs text-slate-500 leading-relaxed">{{ $task->description }}</p>
                                        @endif

                                        <div class="flex items-center flex-wrap gap-2.5 pt-1 text-[11px]">
                                            <span class="inline-flex items-center space-x-1.5 px-2 py-0.5 rounded-md font-medium" @style(["background-color: {$cColor}12", "color: {$cColor}"])>
                                                <span class="w-1.5 h-1.5 rounded-full" @style(["background-color: {$cColor}"])></span>
                                                <span>{{ $task->course->course_name ?? 'General' }}</span>
                                            </span>
                                            <span class="inline-flex items-center space-x-1 px-2 py-0.5 rounded-md {{ $isOverdue ? 'bg-rose-50 text-rose-600 font-medium' : 'bg-slate-100/80 text-slate-500' }}">
                                                <i class="fa-regular fa-calendar text-[10px]"></i>
                                                <span>{{ $dueFormatted }}</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Hover Actions -->
                                <div class="flex items-center space-x-1 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition">
                                    <button type="button"
                                        onclick="openEditModal({{ $task->id }}, {{ json_encode($task->title) }}, {{ json_encode($task->course_id) }}, '{{ $dueStr }}', '{{ $task->priority ?? 'medium' }}', {{ json_encode($task->description ?? '') }})"
                                        title="Edit tugas"
                                        class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-md transition">
                                        <i class="fa-regular fa-pen-to-square text-xs"></i>
                                    </button>
                                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Hapus tugas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus tugas" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-md transition">
                                            <i class="fa-regular fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            @if($totalAllTasks === 0)
                                <div class="py-14 text-center space-y-1.5 px-4">
                                    <div class="w-10 h-10 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mx-auto mb-2">
                                        <i class="fa-regular fa-clipboard"></i>
                                    </div>
                                    <p class="text-sm font-medium text-slate-700">Belum ada tugas</p>
                                    <p class="text-xs text-slate-400">Klik "New task" atau buka Assistant buat mulai nyatet tugas pertama kamu.</p>
                                </div>
                            @else
                                <div class="py-14 text-center space-y-1.5 px-4">
                                    <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-2">
                                        <i class="fa-solid fa-check"></i>
                                    </div>
                                    <p class="text-sm font-medium text-slate-700">Semua tugas aktif beres</p>
                                    <p class="text-xs text-slate-400">Klik "New task" atau buka Assistant buat nambah tugas baru.</p>
                                </div>
                            @endif
                        @endforelse
                    </div>

                    <!-- Completed Section -->
                    @if($doneList->count() > 0)
                        <div class="border-t border-slate-200/70 bg-slate-50/50">
                            <button type="button" onclick="toggleCompletedSection()" class="w-full px-5 py-3 flex items-center space-x-2 text-xs font-medium text-slate-500 hover:text-slate-800 hover:bg-slate-100/50 transition">
                                <i id="completedChevron" class="fa-solid fa-chevron-down text-[9px] transition-transform"></i>
                                <span>Completed ({{ $doneList->count() }})</span>
                            </button>

                            <div id="completedTasksList" class="divide-y divide-slate-100 border-t border-slate-100">
                                @foreach($doneList as $task)
                                    <div class="task-row group px-5 py-3 flex items-center justify-between gap-3 hover:bg-white/80 transition"
                                         data-course="{{ $task->course_id }}"
                                         data-title="{{ strtolower($task->title) }}">
                                        <div class="flex items-center space-x-3.5 min-w-0 flex-1">
                                            <form action="{{ route('tasks.updateStatus', $task->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="todo">
                                                <button type="submit" title="Kembalikan ke aktif" class="w-[19px] h-[19px] rounded-full bg-emerald-500 hover:bg-emerald-600 text-white flex items-center justify-center transition">
                                                    <i class="fa-solid fa-check text-[9px]"></i>
                                                </button>
                                            </form>
                                            <div class="min-w-0 flex-1">
                                                <p class="text-[13px] text-slate-400 line-through truncate">{{ $task->title }}</p>
                                                <span class="text-[11px] text-slate-400">{{ $task->course->course_name ?? 'General' }}</span>
                                            </div>
                                        </div>

                                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Hapus tugas selesai ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-md transition">
                                                <i class="fa-regular fa-trash-can text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </main>

    <!-- 3. FLOATING ASSISTANT PANEL -->
    <button id="aiFloatingBtn" onclick="toggleChatbot()"
        class="fixed bottom-5 right-5 z-40 bg-slate-800 hover:bg-slate-900 text-white px-4 py-2.5 rounded-full shadow-lg hover:shadow-xl flex items-center space-x-2 transition">
        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
        <span class="text-xs font-medium">Assistant</span>
    </button>

    <aside id="aiAssistantSidebar"
        class="fixed bottom-20 right-4 sm:right-5 z-50 w-[calc(100vw-2rem)] sm:w-[380px] h-[520px] max-h-[75vh] bg-white border border-slate-200 rounded-xl shadow-2xl flex flex-col justify-between hidden overflow-hidden">

        <!-- Header -->
        <div class="px-4 py-3 border-b border-slate-200/80 flex items-center justify-between bg-white flex-shrink-0">
            <div class="flex items-center space-x-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <h3 class="font-semibold text-xs text-slate-800">Study Assistant</h3>
            </div>
            <button onclick="toggleChatbot()" class="text-slate-400 hover:text-slate-700 p-1 rounded-md hover:bg-slate-100 transition" title="Tutup">
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
        </div>

        <!-- Messages -->
        <div id="aiChatContainer" class="p-4 flex-1 overflow-y-auto space-y-3.5 bg-[#F7F9FC]">
            <div class="bg-white border border-slate-200/80 text-slate-700 text-xs p-3 rounded-xl leading-relaxed shadow-2xs">
                Halo {{ strtok(Auth::user()->name ?? 'Student', ' ') }}. Ketik langsung perintah untuk mencatat, mengubah deadline, menandai selesai, atau menghapus tugas.
                <div class="mt-2 pt-2 border-t border-slate-100 text-[11px] text-slate-400 space-y-0.5">
                    <p>• "Besok ada kuis Basis Data prioritas tinggi"</p>
                    <p>• "Tandai tugas RPL sudah selesai"</p>
                </div>
            </div>
        </div>

        <!-- Input Area -->
        <div class="p-3 bg-white border-t border-slate-200/80 space-y-2 flex-shrink-0">
            <div class="flex items-center space-x-1.5 overflow-x-auto pb-0.5">
                <button type="button" onclick="sendQuickPrompt('Tugas apa saja yang belum selesai dan mana prioritasnya?')"
                    class="text-[11px] font-medium bg-slate-100 hover:bg-blue-50 text-slate-600 hover:text-blue-700 px-2.5 py-1 rounded-md whitespace-nowrap transition">
                    Cek prioritas
                </button>
                <button type="button" onclick="sendQuickPrompt('Buatkan rencana belajar hari ini berdasarkan tugas saya')"
                    class="text-[11px] font-medium bg-slate-100 hover:bg-blue-50 text-slate-600 hover:text-blue-700 px-2.5 py-1 rounded-md whitespace-nowrap transition">
                    Rencana belajar
                </button>
            </div>

            <form id="aiChatForm" class="flex items-end space-x-2 bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 focus-within:border-blue-500 focus-within:bg-white focus-within:ring-2 focus-within:ring-blue-500/10 transition">
                @csrf
                <textarea id="aiMessageInput" rows="1" spellcheck="false" placeholder="Tulis perintah tugas..." required
                    class="w-full bg-transparent text-xs text-slate-800 placeholder:text-slate-400 focus:outline-none resize-none max-h-24 leading-relaxed overflow-y-auto"></textarea>
                <button type="submit" id="aiSendBtn"
                    class="bg-blue-600 hover:bg-blue-700 text-white rounded-md w-7 h-7 flex-shrink-0 flex items-center justify-center transition">
                    <i class="fa-solid fa-arrow-up text-[11px]"></i>
                </button>
            </form>
        </div>
    </aside>

    <!-- 4. MODAL ADD TASK -->
    <div id="taskModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-[1px] flex items-center justify-center hidden z-50 p-4">
        <div class="bg-white rounded-xl w-full max-w-md p-6 shadow-xl border border-slate-200">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-sm text-slate-800">New Task</h3>
                <button onclick="document.getElementById('taskModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 text-xs">✕</button>
            </div>
            @if($courses->isEmpty())
                <div class="space-y-4">
                    <div class="bg-amber-50 border border-amber-200 text-amber-800 rounded-lg p-3.5 text-xs leading-relaxed">
                        Kamu belum punya mata kuliah. Tambahin dulu di halaman Courses, atau langsung suruh Assistant buat nyatet tugas sekalian bikin matkul otomatis.
                    </div>
                    <div class="flex items-center justify-end gap-2">
                        <button type="button" onclick="document.getElementById('taskModal').classList.add('hidden'); toggleChatbot();"
                            class="px-3.5 py-1.5 text-xs font-medium text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition">
                            Pakai Assistant
                        </button>
                        <a href="{{ route('courses.index') }}"
                            class="px-3.5 py-1.5 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-xs transition">
                            Tambah Matkul
                        </a>
                    </div>
                </div>
            @else
                <form action="{{ route('tasks.store') }}" method="POST" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Judul Tugas</label>
                        <input type="text" name="title" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10" placeholder="Contoh: Membuat ERD Database">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Mata Kuliah</label>
                        <select name="course_id" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-500 bg-white">
                            @foreach($courses as $c)
                                <option value="{{ $c->id }}">{{ $c->course_code }} · {{ $c->course_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1">Deadline</label>
                            <input type="date" name="due_date" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-500" value="{{ date('Y-m-d') }}">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1">Prioritas</label>
                            <select name="priority" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-500 bg-white">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Catatan (Opsional)</label>
                        <textarea name="description" rows="2" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-500" placeholder="Catatan tambahan..."></textarea>
                    </div>
                    <div class="pt-2 flex justify-end space-x-2">
                        <button type="button" onclick="document.getElementById('taskModal').classList.add('hidden')" class="px-3.5 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-100 rounded-lg">Batal</button>
                        <button type="submit" class="px-3.5 py-1.5 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-xs">Simpan</button>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <!-- 5. MODAL EDIT TASK -->
    <div id="editTaskModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-[1px] flex items-center justify-center hidden z-50 p-4">
        <div class="bg-white rounded-xl w-full max-w-md p-6 shadow-xl border border-slate-200">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-sm text-slate-800">Edit Task</h3>
                <button onclick="document.getElementById('editTaskModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 text-xs">✕</button>
            </div>
            <form id="editTaskForm" method="POST" class="space-y-3.5">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Judul Tugas</label>
                    <input type="text" name="title" id="editTitle" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/10">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Mata Kuliah</label>
                    <select name="course_id" id="editCourseId" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-500 bg-white">
                        @foreach($courses as $c)
                            <option value="{{ $c->id }}">{{ $c->course_code }} · {{ $c->course_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Deadline</label>
                        <input type="date" name="due_date" id="editDueDate" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Prioritas</label>
                        <select name="priority" id="editPriority" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-500 bg-white">
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Catatan</label>
                    <textarea name="description" id="editDescription" rows="2" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-500"></textarea>
                </div>
                <div class="pt-2 flex justify-end space-x-2">
                    <button type="button" onclick="document.getElementById('editTaskModal').classList.add('hidden')" class="px-3.5 py-1.5 text-xs font-medium text-slate-600 hover:bg-slate-100 rounded-lg">Batal</button>
                    <button type="submit" class="px-3.5 py-1.5 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-xs">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let activeCourseFilter = 'all';

        function escapeHtml(text) {
            return String(text ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function toggleSidebar() {
            document.getElementById('mainSidebar').classList.toggle('-translate-x-full');
            document.getElementById('mobileSidebarBackdrop').classList.toggle('hidden');
        }

        function toggleChatbot() {
            const panel = document.getElementById('aiAssistantSidebar');
            panel.classList.toggle('hidden');
            if (!panel.classList.contains('hidden')) {
                document.getElementById('aiMessageInput').focus();
            }
        }

        function toggleCompletedSection() {
            document.getElementById('completedTasksList').classList.toggle('hidden');
            document.getElementById('completedChevron').classList.toggle('-rotate-90');
        }

        function openEditModal(id, title, courseId, dueDate, priority, description) {
            document.getElementById('editTaskForm').action = `/tasks/${id}`;
            document.getElementById('editTitle').value = title;
            document.getElementById('editCourseId').value = courseId ?? '';
            document.getElementById('editDueDate').value = dueDate;
            document.getElementById('editPriority').value = priority;
            document.getElementById('editDescription').value = description;
            document.getElementById('editTaskModal').classList.remove('hidden');
        }

        function applyTaskFilters() {
            const keyword = document.getElementById('taskSearchInput').value.toLowerCase();
            document.querySelectorAll('.task-row').forEach(row => {
                const matchCourse = activeCourseFilter === 'all' || row.dataset.course === activeCourseFilter;
                const matchTitle  = row.dataset.title.includes(keyword);
                row.classList.toggle('hidden', !(matchCourse && matchTitle));
            });
        }

        function filterByCourse(courseId, btn) {
            activeCourseFilter = String(courseId);
            document.querySelectorAll('.course-filter-btn').forEach(el => {
                el.classList.remove('bg-blue-50/70', 'text-blue-700', 'font-medium');
                el.classList.add('text-slate-600', 'font-normal');
            });
            btn.classList.add('bg-blue-50/70', 'text-blue-700', 'font-medium');
            btn.classList.remove('text-slate-600', 'font-normal');

            applyTaskFilters();
        }

        function searchTasks() {
            applyTaskFilters();
        }

        // Chat Assistant
        const chatForm      = document.getElementById('aiChatForm');
        const messageInput  = document.getElementById('aiMessageInput');
        const chatContainer = document.getElementById('aiChatContainer');
        const sendBtn       = document.getElementById('aiSendBtn');

        messageInput.addEventListener('input', function () {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 96) + 'px';
        });

        messageInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                chatForm.dispatchEvent(new Event('submit'));
            }
        });

        function sendQuickPrompt(promptText) {
            document.getElementById('aiAssistantSidebar').classList.remove('hidden');
            messageInput.value = promptText;
            chatForm.dispatchEvent(new Event('submit'));
        }

            function formatChatText(text) {
                const safe = text
                    .replace(/&/g, "&amp;")
                     .replace(/</g, "&lt;")
                    .replace(/>/g, "&gt;");
                    .replace(/&lt;br\s*\/?&gt;/gi, '<br>');

                return safe
                    .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                    .replace(/\*(.*?)\*/g, '<em>$1</em>')
                    .replace(/\n/g, '<br>');

            }


        chatForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            const message = messageInput.value.trim();
            if (!message) return;

            const userBubble = `
                <div class="flex justify-end">
                    <div class="bg-blue-600 text-white text-xs px-3 py-2 rounded-xl rounded-tr-xs leading-relaxed max-w-[85%] shadow-2xs">
                        ${escapeHtml(message)}
                    </div>
                </div>
            `;
            chatContainer.insertAdjacentHTML('beforeend', userBubble);
            messageInput.value = '';
            messageInput.style.height = 'auto';
            chatContainer.scrollTop = chatContainer.scrollHeight;

            sendBtn.disabled = true;
            const loadingId = 'loading-' + Date.now();
            chatContainer.insertAdjacentHTML('beforeend', `
                <div id="${loadingId}" class="flex justify-start">
                    <div class="bg-white border border-slate-200/80 text-slate-400 text-xs px-3 py-2 rounded-xl">
                        Memproses...
                    </div>
                </div>
            `);
            chatContainer.scrollTop = chatContainer.scrollHeight;

            try {
                const response = await fetch("{{ route('ai.chat') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ message: message })
                });

                const rawText = await response.text();
                let data = null;
                try {
                    data = JSON.parse(rawText);
                } catch (parseErr) {
                    data = null;
                }

                document.getElementById(loadingId)?.remove();

                if (!response.ok || !data) {
                    const errMsg = response.status === 419
                        ? 'Sesi kamu habis, coba refresh halaman dulu ya.'
                        : (data?.message || data?.reply || 'Server lagi error atau timeout. Coba lagi sebentar ya.');
                    chatContainer.insertAdjacentHTML('beforeend', `
                        <div class="text-xs text-rose-600 px-3 py-2 bg-rose-50 border border-rose-200 rounded-lg">${escapeHtml(errMsg)}</div>
                    `);
                    return;
                }

                if (data.status === 'success') {
                    chatContainer.insertAdjacentHTML('beforeend', `
                        <div class="flex justify-start">
                            <div class="bg-white border border-slate-200/80 text-slate-700 text-xs px-3 py-2.5 rounded-xl rounded-tl-xs leading-relaxed max-w-[88%] shadow-2xs">
                                ${formatChatText(data.reply)}
                                <span class="block text-[10px] text-slate-400 mt-1.5">${escapeHtml(data.time)}</span>
                            </div>
                        </div>
                    `);
                    if (data.reload) {
                        setTimeout(() => window.location.reload(), 1200);
                    }
                } else {
                    chatContainer.insertAdjacentHTML('beforeend', `
                        <div class="text-xs text-rose-600 px-3 py-2 bg-rose-50 border border-rose-200 rounded-lg">${escapeHtml(data.reply)}</div>
                    `);
                }
            } catch (err) {
                document.getElementById(loadingId)?.remove();
                chatContainer.insertAdjacentHTML('beforeend', `
                    <div class="text-xs text-rose-600 px-3 py-2 bg-rose-50 border border-rose-200 rounded-lg">Kendala koneksi ke server.</div>
                `);
            } finally {
                sendBtn.disabled = false;
                chatContainer.scrollTop = chatContainer.scrollHeight;
            }
        });
    </script>
</body>
</html>