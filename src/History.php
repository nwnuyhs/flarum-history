<?php

/*
 * This file is part of nwnuyhs/flarum-history.
 *
 * For detailed copyright and license information, please view the
 * LICENSE file that was distributed with this source code.
 */

namespace Nwnuyhs\History;

use Carbon\Carbon;
use Illuminate\Database\ConnectionInterface;

/**
 * Each member's browsing history: one row per discussion they opened, with
 * the last time they opened it. Only the newest KEEP_ENTRIES per member and
 * nothing older than KEEP_DAYS are kept; that is tidied now and then.
 */
class History
{
    public const TABLE = 'history_entries';
    public const KEEP_DAYS = 180;
    public const KEEP_ENTRIES = 1000;

    public function __construct(private readonly ConnectionInterface $db)
    {
    }

    public function record(int $userId, int $discussionId): void
    {
        $now = Carbon::now();

        $this->db->table(self::TABLE)->upsert(
            [['user_id' => $userId, 'discussion_id' => $discussionId, 'viewed_at' => $now]],
            ['user_id', 'discussion_id'],
            ['viewed_at']
        );

        if (mt_rand(1, 50) === 1) {
            $this->tidy($userId, $now);
        }
    }

    public function remove(int $userId, int $discussionId): void
    {
        $this->db->table(self::TABLE)->where('user_id', $userId)->where('discussion_id', $discussionId)->delete();
    }

    public function clear(int $userId): void
    {
        $this->db->table(self::TABLE)->where('user_id', $userId)->delete();
    }

    private function tidy(int $userId, Carbon $now): void
    {
        $this->db->table(self::TABLE)->where('viewed_at', '<', $now->copy()->subDays(self::KEEP_DAYS))->delete();

        $oldestKept = $this->db->table(self::TABLE)
            ->where('user_id', $userId)
            ->orderByDesc('viewed_at')
            ->offset(self::KEEP_ENTRIES - 1)
            ->limit(1)
            ->value('viewed_at');

        if ($oldestKept !== null) {
            $this->db->table(self::TABLE)->where('user_id', $userId)->where('viewed_at', '<', $oldestKept)->delete();
        }
    }
}
