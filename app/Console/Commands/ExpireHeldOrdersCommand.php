<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\SalesOrder;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Log;

class ExpireHeldOrdersCommand extends Command
{
    protected $signature = 'orders:expire-held {--hours=48 : Threshold hours on hold before expiration}';
    protected $description = 'Automatically reject orders that have been on CREDIT_HOLD for more than 48 hours';

    public function handle(): int
    {
        $hours = (int)$this->option('hours');
        $cutoffTime = now()->subHours($hours);

        $heldOrders = SalesOrder::where('status', 'CREDIT_HOLD')
            ->where(function ($query) use ($cutoffTime) {
                $query->where('held_at', '<=', $cutoffTime)
                    ->orWhere(function ($q) use ($cutoffTime) {
                        $q->whereNull('held_at')
                          ->where('created_at', '<=', $cutoffTime);
                    });
            })
            ->get();

        $count = $heldOrders->count();
        $this->info("Found {$count} order(s) on CREDIT_HOLD for more than {$hours} hours.");

        foreach ($heldOrders as $order) {
            $fromStatus = $order->status;
            $order->status = 'REJECTED';
            $order->reject_reason = "Automatically rejected: on CREDIT_HOLD for more than {$hours} hours.";
            $order->rejected_at = now();
            $order->save();

            AuditLog::log(
                'sales_order',
                $order->id,
                $fromStatus,
                'REJECTED',
                "System: Automatically rejected after exceeding {$hours} hours on credit hold.",
                null
            );

            // Log notification to Sales Executive
            Log::info("Notification sent to Sales Executive for rejected order #{$order->order_number}: Held order expired after {$hours} hours.", [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'created_by' => $order->created_by,
                'held_at' => $order->held_at,
            ]);

            $this->line("Rejected order {$order->order_number}");
        }

        $this->info("Completed expiring held orders.");
        return Command::SUCCESS;
    }
}
