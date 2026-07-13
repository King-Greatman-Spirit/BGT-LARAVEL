<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeadRequest;
use App\Models\Lead\Lead;
use Illuminate\Http\RedirectResponse;

class LeadController extends Controller
{
public function store(StoreLeadRequest $request): RedirectResponse
{
    dd($request->all());

    $data = $request->validated();

    $data['status'] = 'new';

    if (isset($data['service'])) {
        $data['service_requested'] = $data['service'];
        unset($data['service']);
    }

    Lead::create($data);

    return back()->with('success', 'Your enquiry has been submitted successfully.');
}
}