@if ($errors->count() > 0)
    <ul class="alert alert-error">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif
