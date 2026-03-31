<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    public function index()
    {
        // $nama = 'Signy Maitillah A';
        // $role = 'Administrator';
        // return view('home', compact('nama','role'));

        $data['nama'] = 'Signy Maitillah A';
        $data['role'] = 'Administrator';
        $data['products'] = [
            'Laptop',
            'Smartphone',
            'Tablet',
            'Smartwacth'
        ];

        return view('home', $data);

        // return view('home')->with($data);
    }
}
