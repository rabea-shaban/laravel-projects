<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class JobsController extends Controller
{
    //
    function index(): View
    {

        $jobs = Job::all();
        return view(view: "job/index", data: ["jobs" => $jobs]);
    }
}
