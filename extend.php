<?php

/*
 * This file is part of nwnuyhs/flarum-history.
 *
 * For detailed copyright and license information, please view the
 * LICENSE file that was distributed with this source code.
 */

namespace Nwnuyhs\History;

use Flarum\Api\Endpoint;
use Flarum\Api\Resource\DiscussionResource;
use Flarum\Discussion\Search\DiscussionSearcher;
use Flarum\Extend;
use Flarum\Search\Database\DatabaseSearchDriver;

return [
    (new Extend\Frontend('forum'))
        ->js(__DIR__.'/js/dist/forum.js')
        ->css(__DIR__.'/less/forum.less')
        ->route('/history', 'nwnuyhs-history'),

    new Extend\Locales(__DIR__.'/locale'),

    // opening a discussion puts it at the top of the member's history
    (new Extend\ApiResource(DiscussionResource::class))
        ->endpoint(Endpoint\Show::class, fn (Endpoint\Show $endpoint) => $endpoint->after(RecordView::class)),

    // the history page: GET /api/discussions?filter[viewed]=1, newest first
    (new Extend\SearchDriver(DatabaseSearchDriver::class))
        ->addFilter(DiscussionSearcher::class, Search\ViewedFilter::class)
        ->addMutator(DiscussionSearcher::class, Search\OrderByViewedAt::class),

    (new Extend\Routes('api'))
        ->delete('/history', 'nwnuyhs-history.clear', Api\ClearHistoryController::class)
        ->delete('/history/{id}', 'nwnuyhs-history.remove', Api\ClearHistoryController::class),

    (new Extend\User())
        ->registerPreference(Preferences::PAUSED, 'boolval', false),
];
