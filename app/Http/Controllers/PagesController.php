<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\BrandCertificate;
use App\Models\BrandGuide;
use App\Models\Page;
use Illuminate\Http\Request;


class PagesController extends Controller
{

    public function show(Request $request, $alias)
    {
        $page = Page::where('alias', $alias)->firstOrFail();

        if ($page->is_active != 1) {
            return redirect('/', 301);
        }

        $view = "pages.show";

        return view($view, [
            'article' => $page,
            'pageName' => $page->title,
            'breadcrumbs' => [
                $page->title => '',
            ],
        ]);
    }

    public function contacts(Request $request)
    {
        return view('pages.contacts', [
            'title' => 'Контакты',
        ]);
    }

    public function guides(Request $request)
    {
        $data = $this->getUserData($request);
        $page = Page::where('alias', 'guides')->firstOrFail();

        return view('guides', [
            'pageName' => $page->title,
            'breadcrumbs' => [
                $page->title => '',
            ],

            'brands' => Brand::orderBy('created_at', 'desc')->get(),
            'brandGuides' => BrandGuide::orderBy('name', 'asc')->get()
        ])->with($data);
    }


    public function certificates(Request $request)
    {
        return redirect('/');
    }
}
