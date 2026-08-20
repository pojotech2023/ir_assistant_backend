<?php

namespace App\Http\Controllers\IrAssist;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ToolController extends Controller
{
    public function index(): View
    {
        return view('ir-assist.tools', ['active' => 'tools']);
    }
}
