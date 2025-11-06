<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function login()
    {
        return view('admin.auth-login');
    }

    public function index()
    {
        return view('admin.index');
    }

    public function calendar()
    {
        return view('admin.calendar');
    }

    public function formElements()
    {
        return view('admin.form-elements');
    }

    public function tablesDatatable()
    {
        return view('admin.tables-datatable');
    }

    public function sweetalert()
    {
        return view('admin.advance-sweet-alert');
    }
}
