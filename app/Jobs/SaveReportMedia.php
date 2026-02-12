<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\reportImages;

class SaveReportMedia implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $reportID, public array $filePaths)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        foreach ($this->filePaths as $storedPath) {
            reportImages::create([
                'beneficiariesReportID' => $this->reportID,
                'reportAttachmentLink' => $storedPath,
            ]);
        }
    }
}
