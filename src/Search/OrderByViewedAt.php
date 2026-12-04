<?php

/*
 * This file is part of nwnuyhs/flarum-history.
 *
 * For detailed copyright and license information, please view the
 * LICENSE file that was distributed with this source code.
 */

namespace Nwnuyhs\History\Search;

use Flarum\Search\Database\DatabaseSearchState;
use Flarum\Search\SearchCriteria;
use Illuminate\Database\Query\Builder;
use Nwnuyhs\History\History;

/**
 * A history list (the `viewed` filter, not negated) is ordered by when the
 * actor last opened each discussion, newest first, whatever sort was asked:
 * that order is what makes it a history.
 */
class OrderByViewedAt
{
    public function __invoke(DatabaseSearchState $state, SearchCriteria $criteria): void
    {
        $actor = $criteria->actor;

        if ($actor->isGuest() || ! $this->wantsHistory($criteria->filters)) {
            return;
        }

        $query = $state->getQuery()->getQuery();
        $query->orders = null;
        $query->bindings['order'] = [];

        $query->orderByDesc(function (Builder $sub) use ($actor) {
            $sub->select('viewed_at')
                ->from(History::TABLE)
                ->whereColumn(History::TABLE.'.discussion_id', 'discussions.id')
                ->where(History::TABLE.'.user_id', $actor->id)
                ->limit(1);
        });
    }

    private function wantsHistory(array $filters): bool
    {
        return array_key_exists(ViewedFilter::KEY, $filters) && ! array_key_exists('-'.ViewedFilter::KEY, $filters);
    }
}
