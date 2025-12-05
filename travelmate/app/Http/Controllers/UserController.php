<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function dashboard()
    {
        return view('user.dashboard');
    }

    public function explore()
    {
        return view('user.explore');
    }

    public function planner()
    {
        return view('user.planner');
    }

    public function trips()
    {
        return view('user.trips');
    }

    public function bookings()
    {
        return view('user.bookings');
    }

    public function plans()
    {
        return view('user.plans');
    }

    public function profile()
    {
        return view('user.profile');
    }
}
