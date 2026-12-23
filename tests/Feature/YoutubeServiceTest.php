<?php

namespace Tests\Feature;

use App\Models\YoutubeVideo;
use App\Services\YoutubeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class YoutubeServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        Config::set('services.youtube.api_key', null);
        Config::set('services.youtube.channel_id', null);
        Config::set('services.youtube.handle', '@ZFlow.Solutions');
    }

    private function fakeApi(array $items): void
    {
        Http::fake(function (Request $request) use ($items) {
            if (str_contains($request->url(), '/channels')) {
                return Http::response([
                    'items' => [[
                        'contentDetails' => [
                            'relatedPlaylists' => ['uploads' => 'UU123'],
                        ],
                    ]],
                ]);
            }

            return Http::response(['items' => $items]);
        });
    }

    private function rssXml(bool $includePublished = true): string
    {
        $published = $includePublished
            ? '<published>2026-01-02T10:00:00+00:00</published>'
            : '';

        return <<<XML
        <?xml version="1.0" encoding="UTF-8"?>
        <feed xmlns="http://www.w3.org/2005/Atom" xmlns:yt="http://www.youtube.com/xml/schemas/2015">
            <entry>
                <id>yt:video:video-123</id>
                <yt:videoId>video-123</yt:videoId>
                <title>Test video</title>
                {$published}
            </entry>
        </feed>
        XML;
    }

    public function test_successful_api_response_syncs_videos(): void
    {
        Config::set('services.youtube.api_key', 'test-key');
        $this->fakeApi([[
            'snippet' => [
                'resourceId' => ['videoId' => 'video-123'],
                'title' => 'Test video',
                'description' => 'Description',
                'publishedAt' => '2026-01-02T10:00:00Z',
            ],
        ]]);

        $synced = (new YoutubeService)->sync();

        $this->assertSame(1, $synced);
        $this->assertDatabaseHas('youtube_videos', [
            'video_id' => 'video-123',
            'title' => 'Test video',
        ]);
    }

    public function test_successful_rss_response_syncs_videos(): void
    {
        Config::set('services.youtube.channel_id', 'UC123');
        Http::fake(['www.youtube.com/feeds/*' => Http::response($this->rssXml())]);

        $synced = (new YoutubeService)->sync();

        $this->assertSame(1, $synced);
        $this->assertDatabaseHas('youtube_videos', [
            'video_id' => 'video-123',
            'title' => 'Test video',
        ]);
    }

    public function test_missing_configuration_skips_http_requests(): void
    {
        Http::fake();

        $synced = (new YoutubeService)->sync();

        $this->assertSame(0, $synced);
        $this->assertDatabaseCount('youtube_videos', 0);
        Http::assertNothingSent();
    }

    public function test_invalid_api_json_returns_no_videos(): void
    {
        Config::set('services.youtube.api_key', 'test-key');
        Http::fake([
            'www.googleapis.com/youtube/v3/channels*' => Http::response('{invalid', 200, [
                'Content-Type' => 'application/json',
            ]),
        ]);

        $synced = (new YoutubeService)->sync();

        $this->assertSame(0, $synced);
        $this->assertDatabaseCount('youtube_videos', 0);
    }

    public function test_invalid_playlist_json_returns_no_videos(): void
    {
        Config::set('services.youtube.api_key', 'test-key');
        Http::fake([
            'www.googleapis.com/youtube/v3/channels*' => Http::response([
                'items' => [[
                    'contentDetails' => [
                        'relatedPlaylists' => ['uploads' => 'UU123'],
                    ],
                ]],
            ]),
            'www.googleapis.com/youtube/v3/playlistItems*' => Http::response('{invalid', 200, [
                'Content-Type' => 'application/json',
            ]),
        ]);

        $synced = (new YoutubeService)->sync();

        $this->assertSame(0, $synced);
        $this->assertDatabaseCount('youtube_videos', 0);
    }

    public function test_api_skips_entries_missing_ids_or_published_dates(): void
    {
        Config::set('services.youtube.api_key', 'test-key');
        $this->fakeApi([
            ['snippet' => ['title' => 'Missing ID', 'publishedAt' => '2026-01-02T10:00:00Z']],
            ['snippet' => ['resourceId' => ['videoId' => 'missing-date'], 'title' => 'Missing date']],
            ['title' => 'Missing snippet'],
            [
                'snippet' => [
                    'resourceId' => ['videoId' => 'valid-video'],
                    'title' => 'Valid video',
                    'publishedAt' => '2026-01-03T10:00:00Z',
                ],
            ],
        ]);

        $synced = (new YoutubeService)->sync();

        $this->assertSame(1, $synced);
        $this->assertDatabaseHas('youtube_videos', ['video_id' => 'valid-video']);
        $this->assertDatabaseMissing('youtube_videos', ['video_id' => 'missing-date']);
    }

    public function test_malformed_rss_xml_returns_no_videos(): void
    {
        Config::set('services.youtube.channel_id', 'UC123');
        Http::fake(['www.youtube.com/feeds/*' => Http::response('<feed><entry>')]);

        $synced = (new YoutubeService)->sync();

        $this->assertSame(0, $synced);
        $this->assertDatabaseCount('youtube_videos', 0);
    }

    public function test_rss_skips_entries_missing_published_dates(): void
    {
        Config::set('services.youtube.channel_id', 'UC123');
        Http::fake(['www.youtube.com/feeds/*' => Http::response($this->rssXml(false))]);

        $synced = (new YoutubeService)->sync();

        $this->assertSame(0, $synced);
        $this->assertDatabaseCount('youtube_videos', 0);
    }

    public function test_network_failure_returns_no_videos(): void
    {
        Config::set('services.youtube.channel_id', 'UC123');
        Http::fake(fn () => throw new ConnectionException('timeout'));

        $synced = (new YoutubeService)->sync();

        $this->assertSame(0, $synced);
        $this->assertDatabaseCount('youtube_videos', 0);
    }

    public function test_rate_limit_and_server_errors_are_retried(): void
    {
        Config::set('services.youtube.api_key', 'test-key');
        $playlistAttempts = 0;

        Http::fake(function (Request $request) use (&$playlistAttempts) {
            if (str_contains($request->url(), '/channels')) {
                return Http::response([
                    'items' => [[
                        'contentDetails' => [
                            'relatedPlaylists' => ['uploads' => 'UU123'],
                        ],
                    ]],
                ]);
            }

            $playlistAttempts++;
            if ($playlistAttempts === 1) {
                return Http::response(['error' => 'rate limited'], 429);
            }
            if ($playlistAttempts === 2) {
                return Http::response(['error' => 'server error'], 500);
            }

            return Http::response(['items' => [[
                'snippet' => [
                    'resourceId' => ['videoId' => 'video-123'],
                    'title' => 'Retried video',
                    'publishedAt' => '2026-01-02T10:00:00Z',
                ],
            ]]]);
        });

        $synced = (new YoutubeService)->sync();

        $this->assertSame(1, $synced);
        $this->assertSame(3, $playlistAttempts);
        $this->assertDatabaseHas('youtube_videos', ['video_id' => 'video-123']);
    }

    public function test_existing_cached_videos_are_preserved_on_failure(): void
    {
        YoutubeVideo::create([
            'video_id' => 'cached-video',
            'title' => 'Cached video',
            'description' => null,
            'thumbnail' => 'https://example.com/cached.jpg',
            'published_at' => '2026-01-01 10:00:00',
        ]);
        Config::set('services.youtube.api_key', 'test-key');
        Http::fake(['www.googleapis.com/*' => Http::response(['error' => 'server error'], 500)]);

        $synced = (new YoutubeService)->sync();

        $this->assertSame(0, $synced);
        $this->assertDatabaseHas('youtube_videos', [
            'video_id' => 'cached-video',
            'title' => 'Cached video',
        ]);
        $this->assertDatabaseCount('youtube_videos', 1);
    }

    public function test_duplicate_video_prevention_updates_one_record(): void
    {
        Config::set('services.youtube.api_key', 'test-key');
        $this->fakeApi([[
            'snippet' => [
                'resourceId' => ['videoId' => 'video-123'],
                'title' => 'Test video',
                'publishedAt' => '2026-01-02T10:00:00Z',
            ],
        ]]);
        $service = new YoutubeService;

        $this->assertSame(1, $service->sync());
        $this->assertSame(1, $service->sync());
        $this->assertDatabaseCount('youtube_videos', 1);
        $this->assertDatabaseHas('youtube_videos', ['video_id' => 'video-123']);
    }

    public function test_sync_command_reports_synced_count(): void
    {
        Config::set('services.youtube.channel_id', 'UC123');
        Http::fake(['www.youtube.com/feeds/*' => Http::response($this->rssXml())]);

        $this->artisan('youtube:sync')
            ->expectsOutput('1 videos synced')
            ->assertExitCode(0);
    }
}
