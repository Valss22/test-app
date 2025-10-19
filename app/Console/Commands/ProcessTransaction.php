<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Transaction;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ProcessTransaction extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'transaction:process {email} {type} {amount} {description}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process a transaction for a user by email';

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

        // Find user
        $user = User::where('email', $email)->first();
        if (!$user) {
            $this->error('User not found!');
            return 1;
        }

        // Get current balance
        $balance = $user->balance;
        if (!$balance) {
            $this->error('User balance not found!');
            return 1;
        }

        // Check if debit would result in negative balance
        if ($type === 'debit' && $balance->amount < $amount) {
            $this->error('Insufficient balance! Cannot process debit transaction.');
            return 1;
        }

        // Process transaction in database transaction
        try {
            DB::transaction(function () use ($user, $type, $amount, $description, $balance) {
                // Update balance
                if ($type === 'credit') {
                    $balance->amount += $amount;
                } else {
                    $balance->amount -= $amount;
                }
                $balance->save();

                // Create transaction record
                Transaction::create([
                    'user_id' => $user->id,
                    'type' => $type,
                    'amount' => $amount,
                    'description' => $description,
                    'balance_after' => $balance->amount,
                ]);
            });

            $this->info("Transaction processed successfully! New balance: {$balance->fresh()->amount}");
            return 0;
        } catch (\Exception $e) {
            $this->error('Error processing transaction: ' . $e->getMessage());
            return 1;
        }
    }
}
