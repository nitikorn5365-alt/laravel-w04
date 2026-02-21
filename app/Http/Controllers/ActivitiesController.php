<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\activities;
class ActivitiesController extends Controller
{
    public function index(){
        $activities = Activities::all();
        return view('activities.index',compact('activities'));
    }
}
