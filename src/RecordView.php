<?php

/*
 * This file is part of nwnuyhs/flarum-history.
 *
 * For detailed copyright and license information, please view the
 * LICENSE file that was distributed with this source code.
 */

namespace Nwnuyhs\History;

use Flarum\Api\Context;
use Flarum\Discussion\Discussion;

/**
 * After-hook of the discussions Show endpoint, which serves both opening a
 * discussion in the app and the first page load: the member opened it, so it
 * goes to the top of their history (unless they paused it).
 */
class RecordView
{
    public function __construct(private readonly History $history)
    {
    }

    public function __invoke(Context $context, mixed $discussion): mixed
    {
        $actor = $context->getActor();

        if (! $discussion instanceof Discussion || ! $discussion->exists || $actor->isGuest()) {
            return $discussion;
        }

        if ($actor->getPreference(Preferences::PAUSED)) {
            return $discussion;
        }

        try {
            $this->history->record((int) $actor->id, (int) $discussion->id);
        } catch (\Throwable $e) {
            // Keeping history must never get in the way of reading.
        }

        return $discussion;
    }
}
