<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead\Lead;
use App\Models\Hr\Staff;
use App\Models\Project\Project;
use App\Models\Service\Service;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'projectCount' => Project::count(),
            'serviceCount' => Service::count(),
            'staffCount' => Staff::count(),
            'leadCount' => Lead::count(),
        ]);
    }
}
