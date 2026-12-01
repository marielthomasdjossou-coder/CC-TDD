<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class RoomController extends Controller
{
    public function index()
    {
        return view('admin.rooms.index');
    }
}