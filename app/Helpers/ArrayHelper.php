<?php

namespace App\Helpers;

use Illuminate\Support\{Arr, Str};
use ReflectionFunction;

/**
 * @method self keyBy(string $keyBy)
 * @method self mapWithKeys(callable $closure)
 */
class ArrayHelper
{

    // protected array $shorts = ['arsort', 'asort', 'compact', 'count', 'current', 'end', 'extract', 'in_array', 'key', 'key_exists', 'krsort', 'ksort', 'list', 'natcasesort', 'natsort', 'next', 'pos', 'prev', 'range', 'reset', 'rsort', 'shuffle', 'sizeof', 'sort', 'uasort', 'uksort', 'usort', 'each'];
    // protected array $longs = ['change_key_case', 'chunk', 'column', 'combine', 'count_values', 'diff', 'diff_assoc', 'diff_key', 'diff_uassoc', 'diff_ukey', 'fill', 'fill_keys', 'filter', 'flip', 'intersect', 'intersect_assoc', 'intersect_key', 'intersect_uassoc', 'intersect_ukey', 'is_list', 'key_exists', 'key_first', 'key_last', 'keys', 'map', 'merge', 'merge_recursive', 'multisort', 'pad', 'pop', 'product', 'push', 'rand', 'reduce', 'replace', 'replace_recursive', 'reverse', 'search', 'shift', 'slice', 'splice', 'sum', 'udiff', 'udiff_assoc', 'udiff_uassoc', 'uintersect', 'uintersect_assoc', 'uintersect_uassoc', 'unique', 'unshift', 'values', 'walk', 'walk_recursive'];

    public function __construct(protected array|null|string $array = [], protected array|null|string $cropped = null) {}

    // public function changeKeyCase(int $case = CASE_LOWER): self
    // {
    //     $this->array = array_change_key_case($this->array, $case);
    //     return $this;
    // }

    public function dataGet(string $key, array|null|string $default = null): self
    {
        $this->array = data_get($this->array, $key, $default);
        return $this;
    }

    // public function map(callable|string $closure): self
    // {
    //     $this->array = array_map($closure, $this->array);
    //     return $this;
    // }

    /**
     * Converts to the result of calling the __invoke() method of the passed class
     */
    public function mapIntoInvoke(string $class): self
    {
        $this->array = array_map(fn(mixed $data): mixed => (new $class($data))(), $this->array);
        return $this;
    }

    // public function mapWithKeys(callable $closure): self
    // {
    //     $this->array = Arr::mapWithKeys($this->array, $closure);
    //     return $this;
    // }

    // public function merge(array ...$arrays): self
    // {
    //     $this->array = array_merge($this->array, ...$arrays);
    //     return $this;
    // }

    // public function filter(?callable $closure = null): self
    // {
    //     $this->array = array_filter($this->array, $closure);
    //     return $this;
    // }

    public function filterKey(?callable $closure = null): self
    {
        $closure ??= fn(?string $key): bool => !empty($key);
        $this->array = array_filter($this->array, $closure, ARRAY_FILTER_USE_KEY);
        return $this;
    }

    // public function intersectKey(array $intersect): self
    // {
    //     $this->array = array_intersect_key($this->array, $intersect);
    //     return $this;
    // }

    // public function sort(int $flags = SORT_REGULAR): self
    // {
    //     sort($this->array, $flags);
    //     return $this;
    // }

    // public function unshift(mixed ...$data): self
    // {
    //     array_unshift($this->array, ...$data);
    //     return $this;
    // }

    // public function values(): self
    // {
    //     $this->array = array_values($this->array);
    //     return $this;
    // }

    public function wrapIfSingle(): self
    {
        $this->array = array_wrap_if_single($this->array);
        return $this;
    }

    public function all(): array|string
    {
        return $this->array;
    }

    public function __call(string $name, array $arguments): self
    {
        $nameSnake = Str::of($name)->snake()->toString();
        // $nameInternal = match (true) {
        //     in_array($nameSnake, $this->shorts) => $nameSnake,
        //     in_array($nameSnake, $this->longs) => 'array_' . $nameSnake,
        //     default => null
        // };

        $nameInternal = match (true) {
            function_exists($nameSnake) => $nameSnake,
            function_exists('array_' . $nameSnake) => 'array_' . $nameSnake,
            default => null
        };

        if ($nameInternal) {
            // Если стандартная функция
            $function = new ReflectionFunction($nameInternal);

            // Определяем каким параметром идет функция замыкание
            $key = null;
            foreach ($function->getParameters() as $parameter) {
                if ($parameter->getType()->getName() == 'callable') {
                    $key = $parameter->getPosition();
                    break;
                }
            }

            // Если параметр передается по ссылке | если замыкание идет вторым параментром | в иных случаях
            $result = match (true) {
                $function->getParameters()[0]->isPassedByReference() => $function->invokeArgs([&$this->array, ...$arguments]),
                $key === 0 => $function->invoke(array_shift($arguments) ?? [], $this->array, ...$arguments),
                default => $function->invoke($this->array, ...$arguments)
            };

            // Если параметр передается по ссылке
            if ($function->getParameters()[0]->isPassedByReference()) {
                $this->cropped = $result;
            } else {
                $this->array = $result;
            }
        } else {
            // Если не стандартная функция
            array_unshift($arguments, $this->array);
            $this->array = call_user_func_array([Arr::class, $name], $arguments);
        }

        return $this;
    }

    // public function __call(string $name, array $arguments): self
    // {
    //     array_unshift($arguments, $this->array);
    //     $this->array = call_user_func_array([Arr::class, $name], $arguments);
    //     return $this;
    // }
}
