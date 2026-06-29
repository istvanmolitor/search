<?php

namespace Molitor\Search\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Molitor\Search\Data\SearchParams;

class SearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search'    => ['nullable', 'string', 'max:255'],
            'page'      => ['nullable', 'integer', 'min:1'],
            'per_page'  => ['nullable', 'integer', 'min:1', 'max:100'],
            'sort'      => ['nullable', 'string', 'max:64'],
            'direction' => ['nullable', 'string', 'in:asc,desc'],
        ];
    }

    public function getSearch(): ?string
    {
        return $this->string('search')->toString() ?: null;
    }

    public function getPage(): int
    {
        return (int) $this->input('page', 1);
    }

    public function getPerPage(): int
    {
        return (int) $this->input('per_page', 10);
    }

    public function getSort(): ?string
    {
        return $this->input('sort');
    }

    public function getDirection(): string
    {
        return $this->input('direction', 'asc');
    }

    public function toSearchParams(): SearchParams
    {
        return new SearchParams(
            search: $this->getSearch(),
            page: $this->getPage(),
            perPage: $this->getPerPage(),
            sort: $this->getSort(),
            direction: $this->getDirection(),
        );
    }
}
