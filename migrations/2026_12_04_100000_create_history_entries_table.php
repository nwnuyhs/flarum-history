<?php

/*
 * This file is part of nwnuyhs/flarum-history.
 *
 * For detailed copyright and license information, please view the
 * LICENSE file that was distributed with this source code.
 */

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\Builder;

// One row per member and discussion: when they last opened it (src/History).
return [
    'up' => function (Builder $schema) {
        if ($schema->hasTable('history_entries')) {
            return;
        }

        $schema->create('history_entries', function (Blueprint $table) {
            $table->unsignedInteger('user_id');
            $table->unsignedInteger('discussion_id');
            $table->dateTime('viewed_at');

            $table->primary(['user_id', 'discussion_id']);
            $table->index(['user_id', 'viewed_at']);
            $table->index('viewed_at');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('discussion_id')->references('id')->on('discussions')->cascadeOnDelete();
        });
    },

    'down' => function (Builder $schema) {
        $schema->dropIfExists('history_entries');
    },
];
