<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\View\View;

class PageController extends Controller
{
    public function process(): View
    {
        return view('site.process');
    }

    public function about(): View
    {
        return view('site.about', [
            'testimonials' => Testimonial::query()->published()->limit(3)->get(),
        ]);
    }
}
