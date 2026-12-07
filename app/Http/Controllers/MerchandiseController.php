<?php

namespace App\Http\Controllers;

use Illuminate\Support\Carbon;
use Illuminate\View\View;

class MerchandiseController extends Controller
{
    public function index(): View
    {
        $now = Carbon::now('Asia/Jakarta');

        $items = array_values(array_map(function (array $item) use ($now): array {
            $rawOrderUrl = trim((string) ($item['order_url'] ?? ''));
            $poStart = trim((string) ($item['po_start'] ?? ''));
            $poEnd = trim((string) ($item['po_end'] ?? ''));

            if ($poStart !== '' && $poEnd !== '') {
                $startAt = Carbon::createFromFormat('!Y-m-d', $poStart, 'Asia/Jakarta')->startOfDay();
                $endAt = Carbon::createFromFormat('!Y-m-d', $poEnd, 'Asia/Jakarta')->endOfDay();

                if ($now->lt($startAt)) {
                    $statusKey = 'planned';
                    $statusLabel = 'Segera dibuka';
                    $canOrder = false;
                    $resolvedNotice = (string) ($item['notice'] ?? ('Pre-order segera dibuka mulai '.$startAt->copy()->locale('id')->translatedFormat('d F Y').'.'));
                } elseif ($now->betweenIncluded($startAt, $endAt)) {
                    $statusKey = 'open';
                    $statusLabel = 'Pre-order dibuka';
                    $canOrder = $rawOrderUrl !== '';
                    $resolvedNotice = $canOrder ? null : (string) ($item['notice'] ?? 'Informasi pemesanan menyusul.');
                } else {
                    $statusKey = 'archive';
                    $statusLabel = 'Pre-order ditutup';
                    $canOrder = false;
                    $resolvedNotice = 'Pemesanan pre-order ditutup pada '.$endAt->copy()->locale('id')->translatedFormat('d F Y').'.';
                }
            } elseif ($rawOrderUrl !== '') {
                $statusKey = ! empty($item['period']) ? 'open' : 'planned';
                $statusLabel = (string) ($item['badge'] ?? ($statusKey === 'open' ? 'Pre-order dibuka' : 'Katalog resmi'));
                $canOrder = true;
                $resolvedNotice = null;
            } else {
                $statusKey = 'planned';
                $statusLabel = (string) ($item['badge'] ?? 'Katalog resmi');
                $canOrder = false;
                $resolvedNotice = (string) ($item['notice'] ?? 'Informasi pemesanan menyusul.');
            }

            $isExternal = str_starts_with($rawOrderUrl, 'http');
            $resolvedUrl = ($canOrder && $rawOrderUrl !== '')
                ? ($isExternal ? $rawOrderUrl : url($rawOrderUrl))
                : null;

            return [
                ...$item,
                'status_key' => $statusKey,
                'status_label' => $statusLabel,
                'can_order' => $canOrder && $resolvedUrl !== null,
                'resolved_order_url' => $resolvedUrl,
                'is_external_order' => $isExternal,
                'resolved_notice' => $resolvedNotice,
            ];
        }, array_filter(
            (array) config('merchandise.items', []),
            fn ($item): bool => is_array($item) && ! empty($item['name'])
        )));

        abort_if($items === [], 404);

        return view('pages.merchandise', compact('items'));
    }
}
