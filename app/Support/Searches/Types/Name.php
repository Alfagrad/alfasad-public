<?php

namespace App\Support\Searches\Types;

use Illuminate\Contracts\Database\Eloquent\Builder;

class Name implements Searchable
{
    public static function search(Builder $builder, array $keywords): Builder
    {
        if (empty($keywords)) {
            return $builder;
        }

        $builder->orWhere(function (Builder $query) use ($keywords, $builder) {
            $firstWord = array_shift($keywords);
            $query->where(
                $builder->getModel()->getTable() . '.' . strtolower(class_basename(__CLASS__)), 
                "LIKE", 
                "%" . $firstWord . "%"
            );

            if (count($keywords) > 0) {          
                foreach ($keywords as $word) {
                    $query->where(
                        $builder->getModel()->getTable() . '.' . strtolower(class_basename(__CLASS__)), 
                        "LIKE", 
                        "%" . $word . "%"
                    );
                }
            }
        });

        return $builder;
    }
}
