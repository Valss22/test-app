<?php

namespace App\Console\Commands;

use App\Jobs\ProcessTransactionJob;
use Illuminate\Console\Command;

class ProcessTransactionQueue extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'transaction:queue {email} {type} {amount} {description}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Queue a transaction for processing';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $type = $this->argument('type');
        $amount = (float) $this->argument('amount');
        $description = $this->argument('description');

        // Validate type
        if (!in_array($type, ['credit', 'debit'])) {
            $this->error('Type must be either "credit" or "debit"');
            return 1;
        }

        // Dispatch job to queue
        ProcessTransactionJob::dispatch($email, $type, $amount, $description);

        $this->info("Transaction queued successfully for processing!");
        return 0;
    }
}
