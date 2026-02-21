<?php

namespace App\Http\Controllers;
use App\Models\Communities;
use Illuminate\Http\Request;

class CommunitiesController extends Controller
{
    public function index(){
        $communities = Communities::all();
        return view('communities.index',compact('communities'));
    }
}
