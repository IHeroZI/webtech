<?php

namespace App\Console\Commands;

use App\Events\DinnerVoteUpdated;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Broadcast;

class TestBroadcast extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:broadcast
                                {--event--}
                                {--channel=}
                                {--message=}
                                ';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $data = $this->option('data');
        $data = json_decode($data);
        $data = collect($data)->toArray();
        Broadcast::on($this->option('channel'))
            ->as($this->option('event'))
            ->with($this->option('data'))
            ->sendNow();
    }
}