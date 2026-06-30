<?php

namespace App\Models\Adaptors;

use Illuminate\Database\Eloquent\Model;

class ModelFillAdaptor extends Adaptor
{


    public function __construct(array $data, private Model $model)
    {
        parent::__construct($data);
    }

    protected function modify(array $data): array
    {
        $fillable = array_flip($this->model->getFillable());
        if ($this->model->exists) {
            $modelData = $this->model->toArray();
            // $modelData = data_fill($modelData, '*', NULL);
            $modelData = array_intersect_key($modelData, $fillable);
        } else {
            $modelData = data_set($fillable, '*', NULL);
        }

        $data = arrayHelper($modelData)
            ->merge($data)
            ->intersectKey($modelData)
            ->all();

        return $data;
    }
}
