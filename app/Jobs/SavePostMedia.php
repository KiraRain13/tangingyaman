<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\PostAttachments;

class SavePostMedia implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $postID, public array $filePaths)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        foreach ($this->filePaths as $storedPath) {
            PostAttachments::create([
                'postID' => $this->postID,
                'attachmentLink' => $storedPath,
            ]);
        }
    }
}
