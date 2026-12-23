<?php

namespace App\Services;

use App\Models\YoutubeVideo;
use Carbon\Carbon;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class YoutubeService
{
    public function sync(): int
    {
        $key = config('services.youtube.api_key');
        $items = $key ? $this->viaApi($key) : $this->viaRss();
        $synced = 0;

        foreach ($items as $video) {
            try {
                YoutubeVideo::updateOrCreate(['video_id' => $video['video_id']], $video);
                $synced++;
            } catch (\Throwable $e) {
                Log::error('Failed to sync YouTube video', [
                    'video_id' => $video['video_id'] ?? null,
                    'exception' => class_basename($e),
                ]);
            }
        }

        return $synced;
    }

    private function viaApi(string $key): array
    {
        $channelResponse = $this->get(
            'channels',
            'https://www.googleapis.com/youtube/v3/channels',
            [
                'part' => 'contentDetails',
                'forHandle' => config('services.youtube.handle'),
                'key' => $key,
            ]
        );
        if (! $channelResponse) {
            return [];
        }

        $channelPayload = $channelResponse->json();
        if (! is_array($channelPayload)) {
            Log::warning('YouTube API: channels response was not valid JSON');

            return [];
        }

        $uploads = $channelPayload['items'][0]['contentDetails']['relatedPlaylists']['uploads'] ?? null;
        if (! is_string($uploads) || ! $uploads) {
            Log::warning('YouTube API: uploads playlist not found');

            return [];
        }

        $playlistResponse = $this->get(
            'playlistItems',
            'https://www.googleapis.com/youtube/v3/playlistItems',
            [
                'part' => 'snippet',
                'playlistId' => $uploads,
                'maxResults' => 24,
                'key' => $key,
            ]
        );
        if (! $playlistResponse) {
            return [];
        }

        $playlistPayload = $playlistResponse->json();
        if (! is_array($playlistPayload)) {
            Log::warning('YouTube API: playlistItems response was not valid JSON');

            return [];
        }

        $items = $playlistPayload['items'] ?? [];
        if (! is_array($items)) {
            return [];
        }

        $videos = [];
        foreach ($items as $item) {
            $snippet = is_array($item) ? ($item['snippet'] ?? null) : null;
            if (! is_array($snippet)) {
                continue;
            }

            $videoId = $snippet['resourceId']['videoId'] ?? null;
            $publishedAt = $this->parsePublishedAt($snippet['publishedAt'] ?? null);
            if (! is_string($videoId) || ! $videoId || ! $publishedAt) {
                continue;
            }

            $title = is_string($snippet['title'] ?? null) ? $snippet['title'] : '';
            $description = is_string($snippet['description'] ?? null) ? $snippet['description'] : '';
            $thumbnail = is_string($snippet['thumbnails']['high']['url'] ?? null)
                ? $snippet['thumbnails']['high']['url']
                : "https://i.ytimg.com/vi/{$videoId}/hqdefault.jpg";

            $videos[] = [
                'video_id' => $videoId,
                'title' => $title,
                'description' => Str::limit($description, 300),
                'thumbnail' => $thumbnail,
                'published_at' => $publishedAt,
            ];
        }

        return $videos;
    }

    private function viaRss(): array
    {
        $channelId = config('services.youtube.channel_id');
        if (! is_string($channelId) || ! $channelId) {
            Log::warning('YouTube RSS sync skipped: channel_id not configured');

            return [];
        }

        $response = $this->get(
            'RSS',
            "https://www.youtube.com/feeds/videos.xml?channel_id={$channelId}"
        );
        if (! $response) {
            return [];
        }

        $previous = libxml_use_internal_errors(true);
        try {
            $xml = simplexml_load_string(
                $response->body(),
                \SimpleXMLElement::class,
                LIBXML_NOCDATA | LIBXML_NONET
            );
        } catch (\Throwable) {
            $xml = false;
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }

        if (! $xml) {
            Log::warning('YouTube RSS: failed to parse XML');

            return [];
        }

        $videos = [];
        foreach ($xml->entry ?? [] as $entry) {
            $videoId = trim((string) $entry->children('yt', true)->videoId);
            $publishedAt = $this->parsePublishedAt((string) $entry->published);
            if (! $videoId || ! $publishedAt) {
                continue;
            }

            $videos[] = [
                'video_id' => $videoId,
                'title' => (string) $entry->title,
                'description' => null,
                'thumbnail' => "https://i.ytimg.com/vi/{$videoId}/hqdefault.jpg",
                'published_at' => $publishedAt,
            ];
        }

        return $videos;
    }

    private function get(string $label, string $url, array $query = []): ?Response
    {
        try {
            $response = Http::timeout(10)->retry(3, 100, throw: false)->get($url, $query);
            if ($response->failed()) {
                Log::warning("YouTube {$label} request failed", ['status' => $response->status()]);

                return null;
            }

            return $response;
        } catch (\Throwable $e) {
            Log::warning("YouTube {$label} request failed", ['exception' => class_basename($e)]);

            return null;
        }
    }

    private function parsePublishedAt(mixed $value): ?Carbon
    {
        if (! is_string($value) || ! $value) {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return null;
        }
    }
}
