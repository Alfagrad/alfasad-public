<?php

namespace App\Models\Adaptors;

class FileAdaptor extends Adaptor
{

    private array $replace = ['category_', 'product_', 'scheme_', 'guide_'];

    public function __construct(string $data)
    {
        parent::__construct($data);
    }

    protected function modify(string $name): string
    {
        $extension = pathinfo($name, PATHINFO_EXTENSION);
        $name = str_replace($this->replace, '', $name);
        $name = trim(explode('.', $name)[0]);

        return $name && $extension ? sprintf('%s.%s', $name, $extension) : '';
    }
}
