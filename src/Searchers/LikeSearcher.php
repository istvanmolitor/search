<?php

namespace Molitor\Search\Searchers;

use Illuminate\Database\Eloquent\Builder;
use Molitor\Search\Data\SearchParams;

abstract class LikeSearcher extends BaseSearcher
{
    /** @return string[] */
    abstract protected function getColumns(): array;

    protected function applySearch(Builder $query, SearchParams $params): Builder
    {
        if (!$params->search) {
            return $query;
        }

        $search = $params->search;

        return $query->where(function ($q) use ($search) {
            foreach ($this->getColumns() as $index => $field) {
                if ($index === 0) {
                    $q->where($field, 'like', "%{$search}%");
                } else {
                    $q->orWhere($field, 'like', "%{$search}%");
                }
            }
        });
    }
}
