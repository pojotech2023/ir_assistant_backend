<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class IrAssistController extends Controller
{
    public function placeholder(string $active, string $title): View
    {
        return view('ir-assist.placeholder', compact('active', 'title'));
    }
}
