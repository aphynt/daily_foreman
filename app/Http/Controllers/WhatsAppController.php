<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class WhatsAppController extends Controller
{


    public function sendMessage($number, $message)
    {
        $apiKey = 'whatspp-ok';
        $url = 'https://wa2.ahmadfadillah.my.id/api/wa/send-text';

        try {
            $response = Http::timeout(60)
                ->withHeaders([
                    'X-API-Key' => $apiKey,
                ])
                ->post($url, [
                    'number' => $number,
                    'message' => $message,
                ]);

            if ($response->successful()) {
                return $response->json();
            }

            return [
                'status' => 'error',
                'message' => 'Gagal mengirim pesan WhatsApp',
                'http_code' => $response->status(),
                'details' => $response->body(),
            ];

        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menghubungi WA-Blast API',
                'error' => $e->getMessage(),
            ];
        }
    }



    public function sendMessageImage($number, $message, $image)
    {
        $apiKey = 'whatspp-ok';
        $url = 'https://wa2.ahmadfadillah.my.id/api/wa/send-image';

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
