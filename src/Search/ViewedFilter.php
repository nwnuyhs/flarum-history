<?php

/*
 * This file is part of nwnuyhs/flarum-history.
 *
 * For detailed copyright and license information, please view the
 * LICENSE file that was distributed with this source code.
 */

namespace Nwnuyhs\History\Search;

use Flarum\Search\Database\DatabaseSearchState;
use Flarum\Search\Filter\FilterInterface;
use Flarum\Search\SearchState;
use Illuminate\Database\Query\Builder;
use Nwnuyhs\History\History;

/**
 * GET /api/discussions?filter[viewed]=1: the discussions the actor has opened
 * (`-viewed` for the ones they haven't). Ordered by OrderByViewedAt.
 *
 * @implements FilterInterface<DatabaseSearchState>
 */
class ViewedFilter implements FilterInterface
{
    public const KEY = 'viewed';

    public function getFilterKey(): string
    {
        return self::KEY;
    }

    public function filter(SearchState $state, array|string $value, bool $negate): void
    {
        $actor = $state->getActor();

        if ($actor->isGuest()) {
            if (! $negate) {
                $state->getQuery()->whereRaw('1 = 0');
            }

            return;
        }

        $method = $negate ? 'whereNotIn' : 'whereIn';

        $state->getQuery()->$method('discussions.id', function (Builder $query) use ($actor) {
            $query->select('discussion_id')
                ->from(History::TABLE)
                ->where('user_id', $actor->id);
        });
    }
}
