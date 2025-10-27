<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Group;

class GroupController extends Controller
{
    public function index(){
        $groups = Group::all(); //Select * from groups
        return view('groups.index', compact('groups'));
    }
}
