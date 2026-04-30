<?php

namespace App\Jobs;

use App\Events\ImageId;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ImageIdJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    protected $commentDataId;
    public function __construct($commentDataId)
    {
        $this->commentDataId = $commentDataId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        event(new ImageId($this->commentDataId));
    }
}
