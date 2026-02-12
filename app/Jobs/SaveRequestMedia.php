<?php

namespace App\Jobs;

use App\Models\RequestAttachments;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SaveRequestMedia implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $requestID, public array $filePaths)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        foreach ($this->filePaths as $storedPath) {
            RequestAttachments::create([
                'requestID' => $this->requestID,
                'attachmentLink' => $storedPath
            ]);
        }
    }
}
