<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.index');
    }
    
    public function show()
    {
        return view('admin.menu.show');
    }
    
    public function create()
    {
        return view('admin.menu.create');
    }
    
    public function edit($id)
    {
        return view('admin.menu.edit', compact('id'));
    }
}
