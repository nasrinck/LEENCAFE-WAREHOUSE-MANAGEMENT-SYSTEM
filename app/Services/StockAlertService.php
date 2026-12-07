<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockBatch;
use App\Models\User;
use App\Notifications\StockAlertNotification;
use Illuminate\Support\Facades\DB;

class StockAlertService
{
    /**
     * Check minimum stock for a product.
     */
    public static function checkMinimumStock(Product $product): void
    {
        $availableStock = (float) StockBatch::where(
            'product_id',
            $product->id
        )->sum('quantity_remaining');

        $minimumStock = (float) $product->minimum_stock;

        $alertKey = 'minimum_stock_' . $product->id;

        // If stock is above the minimum, close previous unread alerts.
        if ($availableStock > $minimumStock) {

            self::markAlertAsRead($alertKey);

            return;
        }

        // Do not create another unread notification for the same alert.
        if (self::hasUnreadAlert($alertKey)) {
            return;
        }

        $message = $product->product_name .
            ' has reached or fallen below its minimum stock level.';

        self::notifyUsers([
            'alert_key' => $alertKey,
            'alert_type' => 'minimum_stock',
            'title' => 'Minimum Stock Alert',
            'message' => $message,
            'product_id' => $product->id,
            'product_name' => $product->product_name,
            'available_stock' => $availableStock,
            'minimum_stock' => $minimumStock,
            'created_at' => now()->toDateTimeString(),
        ]);
    }


    /**
     * Check expired stock batches.
     */
    /**
 * Check stock batches expiring within the next 30 days.
 */
public static function checkExpiredStock(): void
{
    $batches = StockBatch::with('product')
        ->whereNotNull('expiry_date')
        ->whereDate('expiry_date', '>=', today())
        ->whereDate('expiry_date', '<=', today()->addDays(30))
        ->where('quantity_remaining', '>', 0)
        ->get();

    foreach ($batches as $batch) {

        $alertKey = 'expiring_batch_' . $batch->id;

        // Avoid duplicate notifications for the same batch.
        if (self::hasAnyAlert($alertKey)) {
            continue;
        }

        $productName = $batch->product->product_name ?? 'Unknown Product';

        self::notifyUsers([
            'alert_key' => $alertKey,
            'alert_type' => 'expiring_product',
            'title' => 'Product Expiry Alert',

            'message' => $productName .
    ' will expire on ' .
    \Carbon\Carbon::parse($batch->expiry_date)->format('d F Y') .
    '. Remaining quantity: ' .
    $batch->quantity_remaining,

            'product_id' => $batch->product_id,
            'product_name' => $productName,
            'batch_id' => $batch->id,
            'expiry_date' => $batch->expiry_date,
            'remaining_quantity' => $batch->quantity_remaining,
            'created_at' => now()->toDateTimeString(),
        ]);
    }
}


    /**
     * Send notification to all admin users.
     */
   /**
 * Send database and desktop push notifications to all users.
 */
private static function notifyUsers(array $data): void
{
    // Add the warehouse site name to every notification title
    $data['title'] = 'CAFE LEEN Warehouse - ' . $data['title'];

    User::query()->each(function ($user) use ($data) {

        // Save notification in Laravel database
        $user->notify(new StockAlertNotification($data));

        // Send desktop push notification
        try {
            WebPushService::sendToUser($user, [
                'title' => $data['title'],
                'message' => $data['message'],
                'url' => '/dashboard',
            ]);

        } catch (\Throwable $e) {
            \Log::error('Stock alert push notification failed: ' . $e->getMessage());
        }
    });
}

    /**
     * Check whether an unread alert already exists.
     */
    private static function hasUnreadAlert(string $alertKey): bool
    {
        return DB::table('notifications')
            ->where('type', StockAlertNotification::class)
            ->where('data->alert_key', $alertKey)
            ->whereNull('read_at')
            ->exists();
    }


    /**
     * Check whether an alert has ever been created.
     */
    private static function hasAnyAlert(string $alertKey): bool
    {
        return DB::table('notifications')
            ->where('type', StockAlertNotification::class)
            ->where('data->alert_key', $alertKey)
            ->exists();
    }


    /**
     * Mark an existing unread alert as read.
     */
    private static function markAlertAsRead(string $alertKey): void
    {
        DB::table('notifications')
            ->where('type', StockAlertNotification::class)
            ->where('data->alert_key', $alertKey)
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
            ]);
    }
}