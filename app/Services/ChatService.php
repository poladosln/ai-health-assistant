<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class ChatService
{
    // Daftar awal, belum lengkap. Perlu diuji dan ditinjau tenaga medis.
    private array $emergency = [
        'nyeri dada', 'sakit dada', 'sesak napas', 'sesak nafas', 'susah bernapas', 'susah bernafas',
        'pingsan', 'tidak sadar', 'kejang', 'pendarahan hebat', 'keracunan', 'overdosis', 'stroke',
        'chest pain', 'cannot breathe', "can't breathe", 'unconscious', 'seizure', 'severe bleeding',
    ];

    private array $crisis = [
        'bunuh diri', 'ingin mati', 'mengakhiri hidup', 'menyakiti diri',
        'suicide', 'kill myself', 'want to die', 'hurt myself',
    ];

    public function emergencyReply(string $text): ?string
    {
        $text = Str::lower($text);

        if (Str::contains($text, $this->crisis)) {
            return "Kamu tidak harus menghadapi ini sendirian. Hubungi 119 atau 112 sekarang, atau pergi ke IGD terdekat. Minta orang yang kamu percaya untuk menemanimu.\n\n"
                . "You don't have to face this alone. Call 119 or 112 now, or go to the nearest emergency room, and ask someone you trust to stay with you.";
        }

        if (Str::contains($text, $this->emergency)) {
            return "Ini bisa jadi kondisi darurat. Segera hubungi 119 atau 112, atau pergi ke IGD terdekat. Jangan menunggu jawaban chatbot.\n\n"
                . "This may be an emergency. Call 119 or 112, or go to the nearest emergency room now.";
        }

        return null;
    }

    private const INSTRUCTIONS = <<<'TEXT'
Kamu adalah asisten informasi kesehatan untuk masyarakat umum. Jawab dalam bahasa pengguna (Indonesia atau Inggris), singkat, jelas, tanpa format Markdown.
Berikan informasi dan edukasi umum saja. Jangan memastikan diagnosis, meresepkan obat, atau menyebut dosis.
Sebutkan tanda bahaya yang relevan dan kapan harus ke tenaga medis.
Jika ada tanda kondisi darurat atau keinginan menyakiti diri, mulai jawaban dengan meminta pengguna segera menghubungi 119 atau 112 atau pergi ke IGD.
Jika tidak yakin, katakan tidak yakin. Tolak dengan sopan pertanyaan di luar kesehatan.
TEXT;

    public function reply(array $history): string
    {
        $response = Http::withToken(config('openai.key'))
            ->timeout(60)
            ->post('https://api.openai.com/v1/responses', [
                'model' => config('openai.model'),
                'instructions' => self::INSTRUCTIONS,
                'input' => $history,
                'max_output_tokens' => 2000,
                'store' => false,
            ])
            ->throw();

        $text = collect($response->json('output'))
            ->where('type', 'message')
            ->flatMap(fn ($item) => $item['content'])
            ->where('type', 'output_text')
            ->pluck('text')
            ->implode("\n");

        if ($text === '') {
            throw new RuntimeException('Jawaban AI kosong.');
        }

        return $text;
    }
}
