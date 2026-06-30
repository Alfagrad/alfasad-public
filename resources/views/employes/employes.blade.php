@extends(!empty($isInnerPart) && $isInnerPart ? 'layouts.app' : 'layouts.open')

@section('content')
    @if (!empty($isInnerPart) && $isInnerPart)
        <div class="page">
            @endif
            <div class="container flex flex-col box-border bg-white">
                @foreach ($employesDepartments as $position => $employes)
                    <div class="flex flex-row flex-wrap py-4">
                        @foreach ($employes as $employe)
                            <div class="flex items-start box-border p-2 sm:pl-0 w-full sm:w-1/2 lg:w-1/3">
                                <img src="/storage/employes/{{ $employe->image }}"
                                     alt="{{ $employe->FIO }}"
                                     class='shadow object-contain rounded-md'
                                     style="width:47%;">
                                <div class="sm:pl-4 pl-2 sm:pr-8 w-full">
                                    <div class="font-bold text-xl mb-2">
                                        {{ $employe->FIO }}
                                    </div>
                                    <div class="mb-12">
                                        {{ $employe->position }}
                                    </div>
                                    <div class="italic">
                                        {{ $employe->slogan }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <hr style="margin:0px; border-top: 0px; border-color: rgba(0, 0, 0, 0.15);">
                @endforeach
            </div>
            @if (!empty($isInnerPart) && $isInnerPart)
        </div>
    @endif
@endsection
