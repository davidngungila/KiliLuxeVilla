<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home');
    }

    public function villa(): View
    {
        return view('pages.villa');
    }

    public function rooms(): View
    {
        return view('pages.rooms');
    }

    public function gallery(): View
    {
        return view('pages.gallery');
    }

    public function location(): View
    {
        return view('pages.location');
    }

    public function faq(): View
    {
        return view('pages.faq');
    }

    public function booking(): View
    {
        return view('pages.booking');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }
}
