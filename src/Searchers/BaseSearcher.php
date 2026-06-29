<?php

namespace Molitor\Search\Searchers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Molitor\Search\Data\SearchParams;

abstract class BaseSearcher
{
    abstract protected function getModelClass(): string;

    abstract protected function applySearch(Builder $query, SearchParams $params): Builder;

    public function search(SearchParams $params): LengthAwarePaginator
    {
        $query = $this->getBaseQuery();

        $query = $this->applySearch($query, $params);

        if ($params->sort) {
            $query->orderBy($params->sort, $params->direction);
        }

        return $query->paginate($params->perPage, page: $params->page);
    }

    protected function getBaseQuery(): Builder
    {
        return app($this->getModelClass())->newQuery();
    }
}
