@props(['name' => 'is_active', 'yes' => 'Да', 'no' => 'Нет', 'checked' => null])

<x-form.radio :$name
              value="1"
              :checked="$checked == 1">{{ $yes }}</x-form.radio>
<x-form.radio :$name
              value="0"
              :checked="$checked == 0">{{ $no }}</x-form.radio>
