<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function home()
    {
        return view('home', ['slides' => config('university.slides'), 'news' => config('university.news')]);
    }

    public function page(string $page)
    {
        $p = config("university.pages.$page");
        abort_unless($p, 404);
        return view('page', ['p' => $p]);
    }

    public function department(string $faculty, string $dept)
    {
        $f = config("university.faculties.$faculty");
        abort_unless($f && isset($f['departments'][$dept]), 404);
        return view('department', ['f' => $f, 'fs' => $faculty, 'name' => $f['departments'][$dept], 'cur' => $dept]);
    }
}
