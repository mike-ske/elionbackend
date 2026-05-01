<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class CloudinaryService
{
    public function upload(UploadedFile $file, string $folder = 'teslainvest', ?string $publicId = null): array
    {
        $config = config('services.cloudinary');

        if (empty($config['cloud_name'])) {
            throw new RuntimeException('Cloudinary cloud name is not configured.');
        }

        $url = sprintf(
            'https://api.cloudinary.com/v1_1/%s/auto/upload',
            $config['cloud_name']
        );

        $payload = [
            'folder' => $folder,
        ];

        if (!empty($publicId)) {
            $payload['public_id'] = $publicId;
        }

        if (!empty($config['upload_preset'])) {
            $payload['upload_preset'] = $config['upload_preset'];
        } elseif (!empty($config['api_key']) && !empty($config['api_secret'])) {
            $payload['timestamp'] = time();
            $payload['api_key'] = $config['api_key'];

            $signatureParts = Arr::only($payload, ['folder', 'public_id', 'timestamp']);
            ksort($signatureParts);

            $signatureBase = collect($signatureParts)
                ->map(fn ($value, $key) => $key . '=' . $value)
                ->implode('&');

            $payload['signature'] = sha1($signatureBase . $config['api_secret']);
        }

        $response = Http::timeout(60)
            ->attach('file', file_get_contents($file->getRealPath()), $file->getClientOriginalName())
            ->post($url, $payload);

        if (!$response->successful()) {
            throw new RuntimeException($response->json('error.message') ?? 'Cloudinary upload failed.');
        }

        $data = $response->json();

        return [
            'provider' => 'cloudinary',
            'public_id' => $data['public_id'] ?? ($publicId ?? Str::random(24)),
            'secure_url' => $data['secure_url'] ?? null,
            'url' => $data['url'] ?? ($data['secure_url'] ?? null),
            'format' => $data['format'] ?? $file->getClientOriginalExtension(),
            'resource_type' => $data['resource_type'] ?? 'auto',
            'bytes' => $data['bytes'] ?? $file->getSize(),
            'width' => $data['width'] ?? null,
            'height' => $data['height'] ?? null,
            'raw' => $data,
        ];
    }
}