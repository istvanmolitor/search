<?php

namespace Molitor\Search\Data;

class SearchParams
{
    public function __construct(
        public readonly ?string $search,
        public readonly int $page,
        public readonly int $perPage,
        public readonly ?string $sort,
        public readonly string $direction,
    ) {}
}
