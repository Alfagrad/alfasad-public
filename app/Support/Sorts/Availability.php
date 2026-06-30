<?php

namespace App\Support\Sorts;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class Availability extends Sort implements Sortable
{
    protected array $keywords;

    public function __construct()
    {
        if (request()->has('keywords')) {
            $raw = request()->get('keywords');
            $this->keywords = collect(explode(' ', mb_strtolower($raw)))
                ->filter(fn($w) => mb_strlen(trim($w)) > 0)
                ->unique()
                ->values()
                ->toArray();
        }
    }

    public function __invoke(Builder|Collection $data, string $direction = 'desc'): Builder|Collection
    {
        $data = $this->make($data, '(amount > 0)', $direction);
        $data = $this->make($data, 'quality', $this->inverDirection($direction));

        if (!empty($this->keywords)) {
            $cases = [];

            foreach ($this->keywords as $word) {
                $word = addslashes($word);

                $countExpr = "(LENGTH(LOWER(items.name)) - LENGTH(REPLACE(LOWER(items.name), '{$word}', ''))) / LENGTH('{$word}')";

                $positionExpr = "
                    CASE 
                        WHEN LOCATE('{$word}', LOWER(items.name)) = 1 THEN 3
                        WHEN LOCATE('{$word}', LOWER(items.name)) > 1 THEN 1
                        ELSE 0
                    END
                ";

                $cases[] = "(({$countExpr}) + ({$positionExpr})) * 10";
            }
            
            $scoreSql = implode(' + ', $cases);
            
            $data = $data->orderByRaw("({$scoreSql}) DESC");
        }

        return $data;
    }
}
