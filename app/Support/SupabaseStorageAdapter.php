<?php

namespace App\Support;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use League\Flysystem\Config;
use League\Flysystem\FileAttributes;
use League\Flysystem\FilesystemAdapter;
use League\Flysystem\UnableToCopyFile;
use League\Flysystem\UnableToDeleteFile;
use League\Flysystem\UnableToMoveFile;
use League\Flysystem\UnableToReadFile;
use League\Flysystem\UnableToRetrieveMetadata;
use League\Flysystem\UnableToWriteFile;
use League\Flysystem\Visibility;

class SupabaseStorageAdapter implements FilesystemAdapter
{
    private string $baseUrl;
    private string $key;
    private string $bucket;

    public function __construct(string $url, string $key, string $bucket)
    {
        $this->baseUrl = rtrim($url, '/') . '/storage/v1';
        $this->key = $key;
        $this->bucket = $bucket;
    }

    public function getUrl(string $path): string
    {
        return "{$this->baseUrl}/object/public/{$this->bucket}/" . $this->cleanPath($path);
    }

    public function fileExists(string $path): bool
    {
        $clean = $this->cleanPath($path);
        $response = $this->client()->head("{$this->baseUrl}/object/{$this->bucket}/{$clean}");

        return $response->successful();
    }

    public function directoryExists(string $path): bool
    {
        return true;
    }

    public function write(string $path, string $contents, Config $config): void
    {
        $clean = $this->cleanPath($path);
        $mimeType = $this->detectMimeType($contents);

        $response = $this->client()
            ->withHeaders(['x-upsert' => 'true'])
            ->withBody($contents, $mimeType)
            ->post("{$this->baseUrl}/object/{$this->bucket}/{$clean}");

        if ($response->failed()) {
            \Illuminate\Support\Facades\Log::error('Supabase Storage write failed', [
                'path' => $clean,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            throw UnableToWriteFile::atLocation($path, $response->body());
        }
    }

    public function writeStream(string $path, $contents, Config $config): void
    {
        $data = stream_get_contents($contents);
        if ($data === false) {
            throw UnableToWriteFile::atLocation($path, 'Unable to read upload stream.');
        }

        $this->write($path, $data, $config);
    }

    public function read(string $path): string
    {
        $clean = $this->cleanPath($path);
        $response = $this->client()->get("{$this->baseUrl}/object/{$this->bucket}/{$clean}");

        if ($response->failed()) {
            throw UnableToReadFile::fromLocation($path, $response->body());
        }

        return $response->body();
    }

    public function readStream(string $path)
    {
        $contents = $this->read($path);
        $stream = fopen('php://temp', 'r+');
        fwrite($stream, $contents);
        rewind($stream);

        return $stream;
    }

    public function delete(string $path): void
    {
        $clean = $this->cleanPath($path);
        $response = $this->client()->delete("{$this->baseUrl}/object/{$this->bucket}", [
            'prefixes' => [$clean],
        ]);

        if ($response->failed()) {
            throw UnableToDeleteFile::atLocation($path, $response->body());
        }
    }

    public function deleteDirectory(string $path): void
    {
        // Object storage folders are virtual; no-op.
    }

    public function createDirectory(string $path, Config $config): void
    {
        // Object storage folders are virtual; no-op.
    }

    public function setVisibility(string $path, string $visibility): void
    {
        // Bucket visibility controls public access in Supabase Storage.
    }

    public function visibility(string $path): FileAttributes
    {
        return new FileAttributes($this->cleanPath($path), null, Visibility::PUBLIC);
    }

    public function mimeType(string $path): FileAttributes
    {
        return $this->fetchMetadata($path);
    }

    public function lastModified(string $path): FileAttributes
    {
        return $this->fetchMetadata($path);
    }

    public function fileSize(string $path): FileAttributes
    {
        return $this->fetchMetadata($path);
    }

    public function listContents(string $path, bool $deep): iterable
    {
        $prefix = $this->cleanPath($path);
        $response = $this->client()->post("{$this->baseUrl}/object/list/{$this->bucket}", [
            'prefix' => $prefix,
            'limit' => 100,
        ]);

        if ($response->failed() || ! is_array($response->json())) {
            return [];
        }

        $items = [];
        foreach ($response->json() as $entry) {
            if (empty($entry['name'])) {
                continue;
            }
            $itemPath = $prefix !== '' ? "{$prefix}/{$entry['name']}" : $entry['name'];
            $meta = $entry['metadata'] ?? [];
            $items[] = new FileAttributes(
                $itemPath,
                isset($meta['size']) ? (int) $meta['size'] : null,
                Visibility::PUBLIC,
                isset($entry['updated_at']) ? strtotime($entry['updated_at']) ?: null : null,
                $meta['mimetype'] ?? null,
            );
        }

        return $items;
    }

    public function move(string $source, string $destination, Config $config): void
    {
        $response = $this->client()->post("{$this->baseUrl}/object/move", [
            'bucketId' => $this->bucket,
            'sourceKey' => $this->cleanPath($source),
            'destinationKey' => $this->cleanPath($destination),
        ]);

        if ($response->failed()) {
            throw UnableToMoveFile::fromLocationTo($source, $destination);
        }
    }

    public function copy(string $source, string $destination, Config $config): void
    {
        $response = $this->client()->post("{$this->baseUrl}/object/copy", [
            'bucketId' => $this->bucket,
            'sourceKey' => $this->cleanPath($source),
            'destinationKey' => $this->cleanPath($destination),
        ]);

        if ($response->failed()) {
            throw UnableToCopyFile::fromLocationTo($source, $destination);
        }
    }

    private function fetchMetadata(string $path): FileAttributes
    {
        $clean = $this->cleanPath($path);
        $response = $this->client()->head("{$this->baseUrl}/object/{$this->bucket}/{$clean}");

        if ($response->failed()) {
            throw UnableToRetrieveMetadata::create($path, 'metadata', (string) $response->status());
        }

        $contentLength = $response->header('content-length');
        $size = is_numeric($contentLength) ? (int) $contentLength : null;
        $mimeType = $response->header('content-type') ?: null;
        $lastModifiedHeader = $response->header('last-modified');
        $lastModified = $lastModifiedHeader ? (strtotime($lastModifiedHeader) ?: null) : null;

        return new FileAttributes($clean, $size, Visibility::PUBLIC, $lastModified, $mimeType);
    }

    private function client(): PendingRequest
    {
        $headers = [
            'apikey' => $this->key,
        ];

        // Legacy service_role JWTs (eyJ...) require Bearer auth; new sb_secret_ keys only use apikey.
        if (str_starts_with($this->key, 'eyJ')) {
            $headers['Authorization'] = 'Bearer ' . $this->key;
        }

        return Http::timeout(20)->withHeaders($headers);
    }

    private function cleanPath(string $path): string
    {
        return ltrim(str_replace('\\', '/', $path), '/');
    }

    private function detectMimeType(string $contents): string
    {
        if (class_exists(\finfo::class)) {
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $detected = $finfo->buffer($contents);
            if (is_string($detected) && $detected !== '') {
                return $detected;
            }
        }

        return 'application/octet-stream';
    }
}
