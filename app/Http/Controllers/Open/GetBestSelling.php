<?php

namespace App\Http\Controllers\Open;

use App\Events\GetBestSellingRequest;
use App\Http\Controllers\Controller;
use App\Rules\Recaptcha;
use Illuminate\Http\Request;

class GetBestSelling extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'g-recaptcha-response' => [' required ', app(Recaptcha::class)],
        ]);

        $data['name'] = strip_tags(htmlspecialchars($data['name']));
        $data['email'] = strip_tags(htmlspecialchars($data['email']));

        event(new GetBestSellingRequest($data));

        return back()->with('provider-success', 'Ваша заявка принята');
    }
}
