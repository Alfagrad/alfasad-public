@extends(!empty($isInnerPart) && $isInnerPart ? 'layouts.app' : 'layouts.open')

@section('content')
    @if (!empty($isInnerPart) && $isInnerPart)
        <div class="page">
    @endif
    <div class="container flex flex-col box-border bg-white">
        @foreach ($employesDepartments as $employes)
            <div class="flex flex-row flex-wrap py-4">
                @foreach ($employes as $employe)
                    <div class="flex items-start box-border p-2 sm:pl-0 w-full sm:w-1/2 lg:w-1/3">
                        <img src="/storage/employes/{{ $employe[0] }}" alt="{{ $employe[1] }}"
                            class='shadow object-contain' style="width:47%;">
                        <div class="sm:pl-4 pl-2 sm:pr-8 w-full">
                            <div class="font-bold text-xl mb-2">
                                {{ $employe[1] }}
                            </div>
                            <div class="mb-12">
                                {{ $employe[2] }}
                            </div>
                            <div class="italic">
                                {{ $employe[3] }}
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
