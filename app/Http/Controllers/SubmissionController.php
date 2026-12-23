<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SubmissionController extends Controller
{
    private const STORAGE_DIR = 'submissions';

    public function create(): View
    {
        return view('submissions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'min:2', 'max:100'],
            'email'   => ['required', 'email:rfc', 'max:150'],
            'topic'   => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'name.required'    => 'Укажите имя.',
            'email.required'   => 'Укажите корректный e-mail.',
            'email.email'      => 'Неверный формат e-mail.',
            'topic.required'   => 'Укажите тему обращения.',
            'message.required' => 'Введите текст сообщения.',
            'message.min'      => 'Сообщение должно содержать минимум 10 символов.',
        ]);

        $payload = [
            'id'           => (string) Str::uuid(),
            'submitted_at' => now()->toIso8601String(),
            ...$validated,
        ];

        $filename = sprintf(
            '%s/%s_%s.json',
            self::STORAGE_DIR,
            now()->format('Ymd_His'),
            Str::random(8)
        );

        Storage::disk('local')->put(
            $filename,
            json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        return redirect()
            ->route('submissions.create')
            ->with('status', "Заявка сохранена (файл: {$filename}).");
    }

    public function index(): View
    {
        $files = Storage::disk('local')->exists(self::STORAGE_DIR)
            ? collect(Storage::disk('local')->files(self::STORAGE_DIR))
                ->filter(fn (string $path) => str_ends_with($path, '.json'))
                ->sortDesc()
            : collect();

        $submissions = $files->map(function (string $path) {
            $raw = Storage::disk('local')->get($path);
            $data = json_decode($raw, true);

            if (!is_array($data)) {
                return null;
            }

            $data['_file'] = basename($path);
            return $data;
        })->filter()->values();

        return view('submissions.index', [
            'submissions' => $submissions,
        ]);
    }
}
