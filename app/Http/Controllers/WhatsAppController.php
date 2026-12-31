<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class WhatsAppController extends Controller
{


    public function sendMessage($number, $message)
    {
        try {
            $response = $this->waClient()->post($this->waUrl('send-message'), [
                'number'  => $number,
                'message' => $message,
            ]);

            return $this->waResult($response, 'Gagal mengirim pesan WhatsApp');
        } catch (\Throwable $e) {
            return [
                'status'  => 'error',
                'message' => 'Terjadi kesalahan saat menghubungi WA Gateway',
                'error'   => $e->getMessage(),
            ];
        }
    }

    public function sendMessageImage($number, $message, $image)
    {
        try {
            if (empty($image)) {
                return ['status' => 'error', 'message' => 'URL gambar tidak tersedia'];
            }

            $imagePath = rawurldecode((string) parse_url($image, PHP_URL_PATH));
            $imagePath = preg_replace('#^/storage/#', '', $imagePath);

            $disk = Storage::disk('production_public');

            if (!$disk->exists($imagePath)) {
                return [
                    'status'  => 'error',
                    'message' => 'File gambar tidak ditemukan di Storage',
                    'path'    => $imagePath,
                ];
            }

            $response = $this->waClient()
                ->attach('image', $disk->get($imagePath), basename($imagePath))
                ->post($this->waUrl('send-image'), [
                    'number'  => $number,
                    'caption' => $message ?? '',
                ]);

            return $this->waResult($response, 'Gagal mengirim gambar');
        } catch (\Throwable $e) {
            return [
                'status'  => 'error',
                'message' => 'Terjadi kesalahan saat menghubungi WA Gateway',
                'error'   => $e->getMessage(),
            ];
        }
    }

    private function waClient()
    {
        return Http::timeout(120)->withHeaders([
            'x-api-key' => config('services.wa.key'),
        ]);
    }

    private function waUrl(string $endpoint): string
    {
        return rtrim(config('services.wa.url'), '/') . '/' . $endpoint;
    }


    private function waResult($response, string $errorMessage): array
    {
        $body = $response->json();

        if (
            $response->successful() &&
            is_array($body) &&
            ($body['success'] ?? false) === true
        ) {
            return ['status' => true] + $body;
        }

        Log::error('WhatsApp Gateway Error', [
            'http_code' => $response->status(),
            'response'  => $response->body(),
        ]);

        return [
            'status'    => 'error',
            'message'   => $errorMessage,
            'http_code' => $response->status(),
            'details'   => $response->body(),
        ];
    }

}
