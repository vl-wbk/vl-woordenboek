<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class SortToggle extends Component
{
    public bool $isActive = false;

    /** @var 'asc'|'desc'|null */
    public ?string $direction = null;

    public ?int $priority = null;

    public string $href;

    public function __construct(
        public string $field,
        public bool $descFirst = false,
    ) {
        $sorts = $this->parseSorts((string) request()->query('sort', ''));

        $foundIndex = null;
        foreach ($sorts as $index => $entry) {
            if ($entry['field'] === $this->field) {
                $this->isActive = true;
                $this->direction = $entry['direction'];
                $this->priority = $index + 1;
                $foundIndex = $index;
                break;
            }
        }

        $nextSorts = $this->buildNextSorts($sorts, $foundIndex);
        $nextQueryValue = $nextSorts->isEmpty() ? null : $nextSorts->implode(',');

        $this->href = request()->fullUrlWithQuery([
            'sort' => $nextQueryValue,
            'page' => null,
        ]);
    }

    /**
     * @return Collection<int, array{field: string, direction: 'asc'|'desc'}>
     */
    private function parseSorts(string $raw): Collection
    {
        return collect(explode(',', $raw))
            ->map(fn (string $part) => trim($part))
            ->filter(fn (string $part) => $part !== '' && $part !== '-')
            ->map(function (string $part): array {
                $isDesc = str_starts_with($part, '-');
                $field = ltrim($part, '-');

                return [
                    'field' => $field,
                    'direction' => $isDesc ? 'desc' : 'asc',
                ];
            })
            ->unique('field')
            ->values();
    }

    /**
     * @param  Collection<int, array{field: string, direction: 'asc'|'desc'}>  $sorts
     * @return Collection<int, string>
     */
    private function buildNextSorts(Collection $sorts, ?int $existingIndex): Collection
    {
        if ($existingIndex !== null) {
            $current = $sorts->get($existingIndex);
            $nextDirection = $current['direction'] === 'asc' ? 'desc' : 'asc';

            $sorts->put($existingIndex, [
                'field' => $this->field,
                'direction' => $nextDirection,
            ]);
        } else {
            $sorts->push([
                'field' => $this->field,
                'direction' => $this->descFirst ? 'desc' : 'asc',
            ]);
        }

        return $sorts->map(
            fn (array $entry) => ($entry['direction'] === 'desc' ? '-' : '').$entry['field']
        );
    }

    public function render(): View|Closure|string
    {
        return view('components.sort-toggle');
    }
}
