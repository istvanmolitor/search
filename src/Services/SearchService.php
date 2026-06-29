<?php

namespace Molitor\Search\Services;

use Molitor\Search\Contracts\SearcherInterface;
use Molitor\Search\Data\SearchParams;

class SearchService
{
    public function search(SearchParams $params, ?string $modelClass = null): array
    {
        return $this->resolveSearcher($modelClass)->search($params);
    }

    private function resolveSearcher(?string $modelClass): SearcherInterface
    {
        $searchers = config('search.searchers', []);

        $searcherClass = ($modelClass && isset($searchers[$modelClass]))
            ? $searchers[$modelClass]
            : config('search.default');

        return app($searcherClass);
    }
}
