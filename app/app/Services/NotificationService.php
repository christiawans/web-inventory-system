<?php

namespace App\Services;

use App\Models\Item;
use App\Models\ItemBatch;
use App\Models\Notification;
use App\Models\SystemSetting;

class NotificationService
{
    public function notify(
        string $type,
        string $title,
        string $message,
        ?string $roleTarget = null,
        ?int $userId = null,
        ?string $actionUrl = null
    ): Notification {
        return Notification::create([
            'user_id' => $userId,
            'role_target' => $roleTarget,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'action_url' => $actionUrl,
            'is_read' => false,
        ]);
    }

    public function checkItemStockAndExpiry(Item $item): void
    {
        $setting = SystemSetting::query()->first();
        $lowStockEnabled = $setting ? $setting->low_stock_alert_enabled : true;
        $warningDays = $setting ? max(1, (int) $setting->expired_warning_days) : 7;

        if ($lowStockEnabled && $item->min_stock > 0 && $item->current_stock <= $item->min_stock) {
            $actionUrl = route('items.show', $item);
            $existsToday = Notification::query()
                ->where('type', 'low_stock')
                ->where('action_url', $actionUrl)
                ->where('is_read', false)
                ->whereDate('created_at', today())
                ->exists();

            if (! $existsToday) {
                $this->notify(
                    'low_stock',
                    "Stok Menipis: {$item->name}",
                    "Stok {$item->name} ({$item->sku}) saat ini {$item->current_stock}, di bawah batas minimum {$item->min_stock}.",
                    'petugas_gudang',
                    null,
                    $actionUrl
                );
            }
        }

        $expiringCount = ItemBatch::query()
            ->where('item_id', $item->id)
            ->where('remaining_qty', '>', 0)
            ->whereNotNull('expired_date')
            ->whereDate('expired_date', '<=', now()->addDays($warningDays)->toDateString())
            ->count();

        if ($expiringCount > 0) {
            $actionUrl = route('stock-movements.index', ['item_id' => $item->id]);
            $existsToday = Notification::query()
                ->where('type', 'expiring_soon')
                ->where('action_url', $actionUrl)
                ->where('is_read', false)
                ->whereDate('created_at', today())
                ->exists();

            if (! $existsToday) {
                $this->notify(
                    'expiring_soon',
                    "Mendekati Kedaluwarsa: {$item->name}",
                    "Terdapat {$expiringCount} batch {$item->name} yang kedaluwarsa dalam {$warningDays} hari ke depan atau sudah lewat.",
                    'petugas_gudang',
                    null,
                    $actionUrl
                );
            }
        }
    }
}
