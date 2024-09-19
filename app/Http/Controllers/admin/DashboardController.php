<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {
        return view(view: 'admin.dashboard.index');
    }
    public function profile()
    {
        return view(view: 'admin.dashboard.profile');
    }
}
