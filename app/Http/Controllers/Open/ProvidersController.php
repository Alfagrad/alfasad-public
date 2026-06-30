<?php

namespace App\Http\Controllers\Open;

use App\Events\DealersCreated;
use App\Events\ProviderCreated;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProviderStoreRequest;

class ProvidersController extends Controller
{

    public function index()
    {
        return view('open.providers.index');
    }

    public function create()
    {
        return view('open.providers.create');
    }

    public function store(ProviderStoreRequest $request)
    {

        event(new ProviderCreated($request));

        return back()->with('provider-success', 'Ваша заявка принята');
    }
}
