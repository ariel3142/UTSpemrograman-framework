<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index()
    {
        return view('main-content.index');
    }

    public function about()
    {
        return view('main-content.about-page');
    }

    public function service()
    {
        return view('main-content.service-page');
    }

    public function menu()
    {
        return view('main-content.menu-page');
    }

    public function booking()
    {
        return view('main-content.booking-page');
    }

    public function team()
    {
        return view('main-content.team-page');
    }

    public function testimonial()
    {
        return view('main-content.testimonial-page');
    }

    public function contact()
    {
        // nanti bisa ditambah halaman contact
        return view('main-content.contact-page');
    }
}
