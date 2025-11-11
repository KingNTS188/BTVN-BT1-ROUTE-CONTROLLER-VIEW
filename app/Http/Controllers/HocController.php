<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HocController extends Controller
{
    public function show()
    {
        $name = "Nguyễn Văn A"; 
        return view('hoc', ['name' => $name]);
    }
}
