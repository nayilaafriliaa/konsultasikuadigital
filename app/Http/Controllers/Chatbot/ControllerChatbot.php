<?php

namespace App\Http\Controllers\Chatbot;

use App\Http\Controllers\Controller;
use App\Services\ChatbotService;
use Illuminate\Http\Request;

class ControllerChatbot extends Controller
{
    protected ChatbotService $chatbotService;

    public function __construct(ChatbotService $chatbotService)
    {
        $this->chatbotService = $chatbotService;
    }

    /**
     * Menampilkan halaman chatbot.
     */
    public function index()
    {
        return view('zonamasyarakat.chatbot.chatbot');
    }

    /**
     * Memproses pesan dari masyarakat.
     */
    public function chat(Request $request)
    {
        $request->validate([
            'pesan' => 'required|string|max:2000',
        ], [
            'pesan.required' => 'Silakan tuliskan pertanyaan Anda.',
            'pesan.string' => 'Pesan harus berupa teks.',
            'pesan.max' => 'Pertanyaan maksimal 2000 karakter.',
        ]);

        try {
            $pesan = trim($request->input('pesan'));

            $jawaban = $this->chatbotService->jawab($pesan);

            return response()->json([
                'success' => true,
                'jawaban' => $jawaban,
            ]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Maaf, chatbot sedang mengalami gangguan. Silakan coba kembali.',
            ], 500);
        }
    }
}
