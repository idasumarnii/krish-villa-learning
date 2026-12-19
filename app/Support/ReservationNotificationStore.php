<?php

namespace App\Support;

use App\Models\Reservation;
use Illuminate\Support\Collection;

class ReservationNotificationStore
{
    private const MAX_TRACKED_IDS = 50;

    public static function recordNew(Reservation $reservation): void
    {
        self::mutateIds(function (array $ids) use ($reservation): array {
            $id = (int) $reservation->id;
            $ids = array_values(array_filter($ids, fn ($existing) => (int) $existing !== $id));
            array_unshift($ids, $id);

            return array_slice($ids, 0, self::MAX_TRACKED_IDS);
        });
    }

    public static function markRead(int $reservationId): void
    {
        self::mutateIds(function (array $ids) use ($reservationId): array {
            return array_values(array_filter(
                $ids,
                fn ($existing) => (int) $existing !== $reservationId
            ));
        });
    }

    public static function markAllRead(): void
    {
        self::mutateIds(fn (): array => []);
    }

    /**
     * @return array<int, int>
     */
    public static function getUnreadIds(): array
    {
        $ids = self::readIds();

        if (empty($ids)) {
            return [];
        }

        $validIds = Reservation::whereIn('id', $ids)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        if (count($validIds) !== count($ids)) {
            $validLookup = array_flip($validIds);
            $filtered = array_values(array_filter(
                $ids,
                fn ($id) => isset($validLookup[$id])
            ));
            self::mutateIds(fn (): array => $filtered);

            return $filtered;
        }

        return $ids;
    }

    public static function getUnreadCount(): int
    {
        return count(self::getUnreadIds());
    }

    public static function getUnreadReservations(int $limit = 10): Collection
    {
        $ids = self::getUnreadIds();

        if (empty($ids)) {
            return collect();
        }

        return Reservation::with(['guest', 'room.roomType'])
            ->whereIn('id', $ids)
            ->latest('id')
            ->take($limit)
            ->get();
    }

    /**
     * @return array<int, int>
     */
    private static function readIds(): array
    {
        $path = self::filePath();

        if (!is_file($path)) {
            return [];
        }

        $contents = @file_get_contents($path);

        if ($contents === false || $contents === '') {
            return [];
        }

        $decoded = json_decode($contents, true);

        if (!is_array($decoded) || !isset($decoded['unread_ids']) || !is_array($decoded['unread_ids'])) {
            return [];
        }

        return array_values(array_unique(array_map('intval', $decoded['unread_ids'])));
    }

    /**
     * @param callable(array<int, int>): array<int, int> $mutator
     */
    private static function mutateIds(callable $mutator): void
    {
        $path = self::filePath();
        $dir = dirname($path);

        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        $handle = @fopen($path, 'c+');

        if ($handle === false) {
            return;
        }

        try {
            if (!flock($handle, LOCK_EX)) {
                return;
            }

            rewind($handle);
            $raw = stream_get_contents($handle);
            $decoded = $raw ? json_decode($raw, true) : null;

            $currentIds = (is_array($decoded) && isset($decoded['unread_ids']) && is_array($decoded['unread_ids']))
                ? array_values(array_unique(array_map('intval', $decoded['unread_ids'])))
                : [];

            $nextIds = array_values(array_unique(array_map('intval', $mutator($currentIds))));

            ftruncate($handle, 0);
            rewind($handle);
            fwrite($handle, json_encode(['unread_ids' => $nextIds], JSON_PRETTY_PRINT));
            fflush($handle);
            flock($handle, LOCK_UN);
        } finally {
            fclose($handle);
        }
    }

    private static function filePath(): string
    {
        return storage_path('app/private/reservation-notifications.json');
    }
}
