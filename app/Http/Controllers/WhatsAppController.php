<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class WhatsAppController extends Controller
{

    public function sendMessage($number, $message)
    {
        $apiKey = 'DoapL3e58i7xSyX8hYG22SuQNrVjB8';
        $url = 'https://wa.ahmadfadillah.my.id/send-message';
        $params = [
            'api_key' => $apiKey,
            'sender' => config('app.senderwhatsapp'),
            'number' => $number,
            'message' => $message,
        ];

        try {
            $response = Http::post($url, $params);

            if ($response->successful()) {
                return $response->json();
            } else {
                return [
                    'status' => 'error',
                    'message' => 'Gagal mengirim pesan',
                    'details' => $response->body()
                ];
            }
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menghubungi API',
                'error' => $e->getMessage()
            ];
        }
    }

    
    public function sendMessageImage($number, $message, $image)
    {
        $apiKey = 'whatspp-ok';
        $url = 'http://124.158.168.198:3000/api/wa/send-image';

        try {

            if (empty($image)) {
                return [
                    'status' => 'error',
                    'message' => 'URL gambar tidak tersedia'
                ];
            }
            $imagePath = parse_url($image, PHP_URL_PATH);
            $imagePath = preg_replace('#^/storage/#', '', $imagePath);

            $disk = Storage::disk('production_public');

            if (!$disk->exists($imagePath)) {
                return [
                    'status' => 'error',
                    'message' => 'File gambar tidak ditemukan di Storage',
                    'path' => $imagePath
                ];
            }

            $imageContents = $disk->get($imagePath);
            $response = Http::withHeaders([
                'X-API-Key' => $apiKey,
            ])
            ->attach(
                'photo',
                $imageContents,
                basename($imagePath)
            )
            ->post($url, [
                'number' => $number,
                'caption' => $message ?? '',
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            return [
                'status' => 'error',
                'message' => 'Gagal mengirim gambar',
                'http_code' => $response->status(),
                'details' => $response->body()
            ];

        } catch (\Throwable $e) {
            return [
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menghubungi API',
                'error' => $e->getMessage()
            ];
        }
    }


}
