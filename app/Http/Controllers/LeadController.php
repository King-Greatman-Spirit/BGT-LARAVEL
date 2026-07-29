<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeadRequest;
use App\Models\Lead\Lead;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use App\Mail\LeadNotificationMail;

class LeadController extends Controller
{
public function store(StoreLeadRequest $request): RedirectResponse
{
    $data = $request->validated();

    $data['status'] = 'new';

    if (isset($data['service'])) {
        $data['service_requested'] = $data['service'];
        unset($data['service']);
    }

    $lead = Lead::create($data);

    Mail::to(env('CONTACT_FORM_RECIPIENT'))
        ->send(new LeadNotificationMail($lead));

    return back()->with('success', 'Your enquiry has been submitted successfully.');
}
}