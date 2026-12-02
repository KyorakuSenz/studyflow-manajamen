<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $tasks = $user->tasks()->with('course')->orderBy('due_date', 'asc')->get();

        // Kelompokkan gaya Google Tasks: Aktif (todo + in_progress) vs Selesai (done)
        $activeTasks = $tasks->whereIn('status', ['todo', 'in_progress']);
        $doneTasks   = $tasks->where('status', 'done');

        // Tetap kirim variabel lama agar kompatibel jika masih dipakai bagian lain
        $todoTasks       = $tasks->where('status', 'todo');
        $inProgressTasks = $tasks->where('status', 'in_progress');

        $courses = Course::where('user_id', $user->id)->get();

        return view('dashboard', compact(
            'tasks', 'activeTasks', 'todoTasks', 'inProgressTasks', 'doneTasks', 'courses'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'course_id'   => 'required|exists:courses,id',
            'due_date'    => 'required|date',
            'priority'    => 'nullable|in:low,medium,high',
            'description' => 'nullable|string',
        ]);

        $request->user()->tasks()->create([
            'title'       => $validated['title'],
            'course_id'   => $validated['course_id'],
            'due_date'    => $validated['due_date'],
            'priority'    => $validated['priority'] ?? 'medium',
            'description' => $validated['description'] ?? null,
            'status'      => 'todo',
        ]);

        return redirect()->route('dashboard')->with('success', 'Tugas berhasil ditambahkan!');
    }

    public function update(Request $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id, 403, 'Akses tidak diizinkan.');

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'course_id'   => 'required|exists:courses,id',
            'due_date'    => 'required|date',
            'priority'    => 'nullable|in:low,medium,high',
            'description' => 'nullable|string',
            'status'      => 'nullable|in:todo,in_progress,done',
        ]);

        $task->update([
            'title'       => $validated['title'],
            'course_id'   => $validated['course_id'],
            'due_date'    => $validated['due_date'],
            'priority'    => $validated['priority'] ?? $task->priority,
            'description' => $validated['description'] ?? null,
            'status'      => $validated['status'] ?? $task->status,
        ]);

        return redirect()->route('dashboard')->with('success', 'Tugas berhasil diperbarui!');
    }

    public function updateStatus(Request $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id, 403, 'Akses tidak diizinkan.');

        $validated = $request->validate([
            'status' => 'required|in:todo,in_progress,done',
        ]);

        $task->update(['status' => $validated['status']]);

        return redirect()->route('dashboard')->with('success', 'Status tugas diperbarui!');
    }

    public function destroy(Request $request, Task $task)
    {
        abort_unless($task->user_id === $request->user()->id, 403, 'Akses tidak diizinkan.');

        $task->delete();

        return redirect()->route('dashboard')->with('success', 'Tugas berhasil dihapus!');
    }

    public function aiChat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1500',
        ]);

        $user = $request->user();
        $apiKey = env('GEMINI_API_KEY') ?: config('services.gemini.key');

        if (!$apiKey) {
            return response()->json([
                'status' => 'error',
                'reply'  => 'Gemini API Key belum terdeteksi di .env!',
                'time'   => now()->format('H:i')
            ]);
        }

        $activeTasks = $user->tasks()->whereIn('status', ['todo', 'in_progress'])->with('course')->get();
        $courses     = Course::where('user_id', $user->id)->get();

        $taskSummary = "Daftar Tugas Aktif (gunakan ID untuk update/complete/delete):\n";
        foreach ($activeTasks as $t) {
            $taskSummary .= "- [ID:{$t->id}] {$t->title} | MK: " . ($t->course->course_name ?? '-') . " | Deadline: {$t->due_date} | Prioritas: {$t->priority}\n";
        }

        $courseSummary = "Mata Kuliah Terdaftar:\n";
        foreach ($courses as $c) {
            $courseSummary .= "- [ID:{$c->id}] {$c->course_code} - {$c->course_name}\n";
        }

        $today = now()->format('Y-m-d');

        $systemInstruction = "Kamu adalah pusat kendali AI di aplikasi StudyFlow untuk {$user->name}. Hari ini: {$today}.\n"
            . "Semua pengelolaan tugas & mata kuliah dilakukan lewat perintahmu. Jika user memberi perintah aksi database, WAJIB sertakan blok [ACTIONS] berisi JSON array di akhir balasan.\n\n"
            . "FORMAT JSON ARRAY YANG DIDUKUNG:\n"
            . "1. Tambah tugas (bisa lebih dari 1 item sekaligus dalam array):\n"
            . "   {\"type\":\"create_task\",\"title\":\"Judul\",\"course_id\":ID_ATAU_NULL,\"new_course_name\":\"Nama MK jika belum ada di daftar\",\"due_date\":\"YYYY-MM-DD\",\"priority\":\"low|medium|high\",\"description\":\"catatan\"}\n"
            . "2. Tambah mata kuliah:\n"
            . "   {\"type\":\"create_course\",\"course_code\":\"KODE_ANGKA\",\"course_name\":\"Nama MK\",\"lecturer_name\":\"Dosen\",\"day\":\"Monday\",\"schedule_time\":\"08:00 - 10:00\",\"credits\":3,\"room\":\"-\"}\n"
            . "3. Tandai tugas selesai:\n"
            . "   {\"type\":\"complete_task\",\"task_id\":ID_TUGAS}\n"
            . "4. Ubah detail/deadline tugas:\n"
            . "   {\"type\":\"update_task\",\"task_id\":ID_TUGAS,\"title\":\"Judul baru atau null\",\"due_date\":\"YYYY-MM-DD atau null\",\"priority\":\"low|medium|high atau null\"}\n"
            . "5. Hapus tugas:\n"
            . "   {\"type\":\"delete_task\",\"task_id\":ID_TUGAS}\n\n"
            . "Contoh penulisan di akhir respons:\n"
            . "[ACTIONS][{\"type\":\"create_task\",\"title\":\"Kuis Basis Data\",\"course_id\":null,\"new_course_name\":\"Basis Data\",\"due_date\":\"{$today}\",\"priority\":\"high\",\"description\":\"-\"}][/ACTIONS]\n\n"
            . "Jika user hanya bertanya/diskusi, JANGAN tulis blok [ACTIONS].\n\n"
            . "{$courseSummary}\n{$taskSummary}";

        try {
            $response = Http::withoutVerifying()
                ->withHeaders(['Content-Type' => 'application/json'])
                ->timeout(25)
                ->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent?key={$apiKey}", [
                    'contents' => [
                        [
                            'role' => 'user',
                            'parts' => [
                                ['text' => $systemInstruction . "\n\nPerintah user: " . $request->message]
                            ]
                        ]
                    ]
                ]);

            if ($response->successful()) {
                $result    = $response->json();
                $replyText = $result['candidates'][0]['content']['parts'][0]['text'] ?? 'Maaf, belum ada tanggapan.';
                $reload    = false;

                if (preg_match('/\[ACTIONS\](.*?)\[\/ACTIONS\]/s', $replyText, $matches)) {
                    $actions   = json_decode(trim($matches[1]), true);
                    $replyText = trim(preg_replace('/\[ACTIONS\].*?\[\/ACTIONS\]/s', '', $replyText));

                    if (is_array($actions)) {
                        $palette = ['#4F46E5', '#0EA5E9', '#10B981', '#F59E0B', '#EC4899', '#8B5CF6'];

                        foreach ($actions as $act) {
                            $type = $act['type'] ?? '';

                            if ($type === 'create_task') {
                                $courseId = $act['course_id'] ?? null;

                                if ((!$courseId || !Course::where('id', $courseId)->where('user_id', $user->id)->exists()) && !empty($act['new_course_name'])) {
                                    $existingCourse = Course::where('user_id', $user->id)
                                        ->where('course_name', 'like', '%' . $act['new_course_name'] . '%')
                                        ->first();

                                    if ($existingCourse) {
                                        $courseId = $existingCourse->id;
                                    } else {
                                        $newCourse = Course::create([
                                            'user_id'       => $user->id,
                                            'course_code'   => (string) rand(100, 999),
                                            'course_name'   => $act['new_course_name'],
                                            'lecturer_name' => 'Dosen Pengampu',
                                            'schedule_time' => 'TBA',
                                            'credits'       => 3,
                                            'room'          => '-',
                                            'color_hex'     => $palette[array_rand($palette)],
                                        ]);
                                        $courseId = $newCourse->id;
                                    }
                                } elseif (!$courseId) {
                                    $courseId = Course::where('user_id', $user->id)->first()->id ?? null;
                                }

                                if ($courseId) {
                                    $user->tasks()->create([
                                        'title'       => $act['title'] ?? 'Tugas Baru',
                                        'course_id'   => $courseId,
                                        'due_date'    => $act['due_date'] ?? now()->addDays(3)->format('Y-m-d'),
                                        'priority'    => in_array($act['priority'] ?? '', ['low', 'medium', 'high']) ? $act['priority'] : 'medium',
                                        'description' => $act['description'] ?? 'Dicatat oleh Study Assistant',
                                        'status'      => 'todo',
                                    ]);
                                    $reload = true;
                                }
                            } elseif ($type === 'create_course') {
                                Course::create([
                                    'user_id'       => $user->id,
                                    'course_code'   => preg_replace('/[^0-9]/', '', (string)($act['course_code'] ?? rand(100, 999))),
                                    'course_name'   => $act['course_name'] ?? 'Mata Kuliah Baru',
                                    'lecturer_name' => $act['lecturer_name'] ?? 'Dosen Pengampu',
                                    'day'           => $act['day'] ?? 'Monday',
                                    'schedule_time' => $act['schedule_time'] ?? '08:00 - 10:00',
                                    'credits'       => (int)($act['credits'] ?? 3),
                                    'room'          => $act['room'] ?? '-',
                                    'color_hex'     => $palette[array_rand($palette)],
                                ]);
                                $reload = true;
                            } elseif ($type === 'complete_task' && !empty($act['task_id'])) {
                                $task = Task::where('id', $act['task_id'])->where('user_id', $user->id)->first();
                                if ($task) {
                                    $task->update(['status' => 'done']);
                                    $reload = true;
                                }
                            } elseif ($type === 'update_task' && !empty($act['task_id'])) {
                                $task = Task::where('id', $act['task_id'])->where('user_id', $user->id)->first();
                                if ($task) {
                                    $task->update(array_filter([
                                        'title'    => $act['title'] ?? null,
                                        'due_date' => $act['due_date'] ?? null,
                                        'priority' => $act['priority'] ?? null,
                                    ]));
                                    $reload = true;
                                }
                            } elseif ($type === 'delete_task' && !empty($act['task_id'])) {
                                $task = Task::where('id', $act['task_id'])->where('user_id', $user->id)->first();
                                if ($task) {
                                    $task->delete();
                                    $reload = true;
                                }
                            }
                        }
                    }
                }

                return response()->json([
                    'status' => 'success',
                    'reply'  => nl2br(e($replyText)),
                    'reload' => $reload,
                    'time'   => now()->format('H:i')
                ]);
            }

            $err = $response->json();
            return response()->json([
                'status' => 'error',
                'reply'  => 'Respon Gemini API: ' . ($err['error']['message'] ?? ('HTTP ' . $response->status())),
                'time'   => now()->format('H:i')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'reply'  => 'Kendala Server: ' . $e->getMessage(),
                'time'   => now()->format('H:i')
            ]);
        }
    }
}