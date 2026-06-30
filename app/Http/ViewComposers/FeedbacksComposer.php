<?php

namespace App\Http\ViewComposers;

use Illuminate\View\View;

class FeedbacksComposer
{

    public function compose(View $view): View
    {
        return $view->with(['feedbacks' => '\App\Enums\Feedbacks']);
    }
}
