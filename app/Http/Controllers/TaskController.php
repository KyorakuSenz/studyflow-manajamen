<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;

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
            'course_id'   => [
                'required',
                Rule::exists('courses', 'id')->where('user_id', $request->user()->id),
            ],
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
            'course_id'   => [
                'required',
                Rule::exists('courses', 'id')->where('user_id', $request->user()->id),
            ],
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

        $user   = $request->user();
        $apiKey = config('services.gemini.key');

        if (!$apiKey) {
            return response()->json([
                'status' => 'error',
                'reply'  => 'Gemini API Key belum terkonfigurasi di server.',
                'time'   => now()->format('H:i'),
            ]);
        }

        $activeTasks = $user->tasks()->whereIn('status', ['todo', 'in_progress'])->with('course')->get();
        $courses     = Course::where('user_id', $user->id)->get();

        $taskSummary = "Daftar Tugas Aktif (gunakan ID untuk update/complete/delete):\n";
        foreach ($activeTasks as $t) {
            $dueLabel = $t->due_date ? $t->due_date->format('Y-m-d') : '-';
            $taskSummary .= "- [ID:{$t->id}] {$t->title} | MK: " . ($t->course->course_name ?? '-') . " | Deadline: {$dueLabel} | Prioritas: {$t->priority}\n";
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
            . "   {\"type\":\"create_course\",\"course_code\":\"KODE_MK\",\"course_name\":\"Nama MK\",\"lecturer_name\":\"Dosen\",\"day\":\"Monday\",\"schedule_time\":\"08:00 - 10:00\",\"credits\":3,\"room\":\"-\"}\n"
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
            $http = Http::withHeaders([
                'Content-Type'   => 'application/json',
                'x-goog-api-key' => $apiKey,
            ])->timeout(20);

            if (app()->isLocal()) {
                $http = $http->withoutVerifying();
            }

            $response = $http->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent', [
                'contents' => [
                    [
                        'role'  => 'user',
                        'parts' => [
                            ['text' => $systemInstruction . "\n\nPerintah user: " . $request->message],
                        ],
                    ],
                ],
            ]);

            if ($response->successful()) {
                $result    = $response->json();
                $replyText = $result['candidates'][0]['content']['parts'][0]['text'] ?? 'Maaf, belum ada tanggapan.';
                $reload    = false;

                if (preg_match('/\[ACTIONS\](.*?)\[\/ACTIONS\]/s', $replyText, $matches)) {
                    $actions   = json_decode(trim($matches[1]), true);
                    $replyText = trim(preg_replace('/\[ACTIONS\].*?\[\/ACTIONS\]/s', '', $replyText));

                    if (json_last_error() === JSON_ERROR_NONE && is_array($actions)) {
                        $palette = ['#2563EB', '#0EA5E9', '#059669', '#D97706', '#E11D48', '#475569'];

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
                                    $dueDate = (!empty($act['due_date']) && strtotime($act['due_date']) !== false)
                                        ? $act['due_date']
                                        : now()->addDays(3)->format('Y-m-d');

                                    $user->tasks()->create([
                                        'title'       => $act['title'] ?? 'Tugas Baru',
                                        'course_id'   => $courseId,
                                        'due_date'    => $dueDate,
                                        'priority'    => in_array($act['priority'] ?? '', ['low', 'medium', 'high'], true) ? $act['priority'] : 'medium',
                                        'description' => $act['description'] ?? 'Dicatat oleh Study Assistant',
                                        'status'      => 'todo',
                                    ]);
                                    $reload = true;
                                }
                            } elseif ($type === 'create_course') {
                                $rawCode      = trim((string) ($act['course_code'] ?? ''));
                                $courseCode   = $rawCode !== '' ? substr($rawCode, 0, 20) : (string) rand(100, 999);
                                $day          = trim((string) ($act['day'] ?? 'Monday'));
                                $rawTime      = trim((string) ($act['schedule_time'] ?? '08:00 - 10:00'));
                                $scheduleTime = str_contains($rawTime, '·') ? $rawTime : "{$day} · {$rawTime}";

                                Course::create([
                                    'user_id'       => $user->id,
                                    'course_code'   => $courseCode,
                                    'course_name'   => $act['course_name'] ?? 'Mata Kuliah Baru',
                                    'lecturer_name' => $act['lecturer_name'] ?? 'Dosen Pengampu',
                                    'schedule_time' => $scheduleTime,
                                    'credits'       => max(1, min(6, (int) ($act['credits'] ?? 3))),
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
                                    $updates = [];
                                    if (!empty($act['title']) && $act['title'] !== 'null') {
                                        $updates['title'] = $act['title'];
                                    }
                                    if (!empty($act['due_date']) && $act['due_date'] !== 'null' && strtotime($act['due_date']) !== false) {
                                        $updates['due_date'] = $act['due_date'];
                                    }
                                    if (!empty($act['priority']) && in_array($act['priority'], ['low', 'medium', 'high'], true)) {
                                        $updates['priority'] = $act['priority'];
                                    }
                                    if (!empty($updates)) {
                                        $task->update($updates);
                                        $reload = true;
                                    }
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
                    'time'   => now()->format('H:i'),
                ]);
            }

            logger()->warning('Gemini API error', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            $err = $response->json();
            $msg = config('app.debug')
                ? 'Respon Gemini API: ' . ($err['error']['message'] ?? ('HTTP ' . $response->status()))
                : 'Layanan AI lagi sibuk atau nggak merespons. Coba lagi sebentar ya.';

            return response()->json([
                'status' => 'error',
                'reply'  => $msg,
                'time'   => now()->format('H:i'),
            ]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'status' => 'error',
                'reply'  => config('app.debug')
                    ? 'Kendala Server: ' . $e->getMessage()
                    : 'Terjadi kendala saat menghubungi server AI. Coba lagi sebentar ya.',
                'time'   => now()->format('H:i'),
            ]);
        }
    }
}