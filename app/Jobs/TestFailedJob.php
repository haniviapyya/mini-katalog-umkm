<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class TestFailedJob implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        Log::error('TestFailedJob gagal diproses!');

        throw new RuntimeException(
            'Simulasi kegagalan TestFailedJob'
        );
    }
}