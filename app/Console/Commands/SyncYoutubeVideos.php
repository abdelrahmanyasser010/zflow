<?php

namespace App\Console\Commands;

use App\Services\YoutubeService;
use Illuminate\Console\Command;

class SyncYoutubeVideos extends Command
{
    protected $signature = 'youtube:sync';

    protected $description = 'Cache latest videos from @ZFlow.Solutions';

    public function handle(YoutubeService $yt): int
    {
        $this->info($yt->sync().' videos synced');

        return 0;
    }
}
