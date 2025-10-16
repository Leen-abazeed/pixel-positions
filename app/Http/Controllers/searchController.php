<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class searchController extends Controller
{
    public function __invoke()
    {
       $job=Job::query()
       ->with(['employer','tags'])
       ->where('title','like','%'.request('q').'%')
       ->get();
       return view('results',['jobs'=>$job]);
    }
}
