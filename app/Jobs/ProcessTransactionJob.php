<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProcessTransactionJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * @param string $userEmail
     * @param string $type
     * @param int $amount
     * @param string $description
     */
    public function __construct(readonly string $userEmail, readonly string $type, readonly int $amount, readonly string $description)
    {
    }

    /**
     * @return void
     */
    public function handle(): void
    {
        try {
            /** @var User $user */
            $user = User::query()->firstWhere('email', $this->userEmail);

            if (!$user) {
                Log::error("User not found for transaction: {$this->userEmail}");
                return;
            }

            $balance = $user->balance;

            if (!$balance) {
                Log::error("User balance not found for: {$this->userEmail}");
                return;
            }

            if ($this->type === 'debit' && $balance->amount < $this->amount) {
                Log::error("Insufficient balance for user: {$this->userEmail}");
                return;
            }

            // Process transaction in database transaction
            DB::transaction(function () use ($user, $balance) {
                // Update balance
                if ($this->type === 'credit') {
                    $balance->amount += $this->amount;
                } else {
                    $balance->amount -= $this->amount;
                }
                $balance->save();

                // Create transaction record
                Transaction::query()->create([
                    'user_id' => $user->id,
                    'type' => $this->type,
                    'amount' => $this->amount,
                    'description' => $this->description,
                    'balance_after' => $balance->amount,
                ]);
            });

            Log::info("Transaction processed successfully for user: {$this->userEmail}, New balance: {$balance->fresh()->amount}");
        } catch (\Exception $e) {
            Log::error("Error processing transaction for user {$this->userEmail}: " . $e->getMessage());
        }
    }
}
