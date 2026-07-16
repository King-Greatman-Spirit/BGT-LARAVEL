<?php

namespace App\Http\Controllers\Admin\Project;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Project\StoreClientRequest;
use App\Models\Project\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(): View
    {
        $clients = Client::latest()->paginate(10);

        return view('admin.projects.clients.index', compact('clients'));
    }

    public function create(): View
    {
        return view('admin.projects.clients.create');
    }

    public function store(StoreClientRequest $request): RedirectResponse
    {
        try {

            $data = $request->validated();

            if ($request->hasFile('logo')) {
                $data['logo'] = $request->file('logo')->store('clients', 'public');
            }

            Client::create($data);

            return redirect()->route('admin.projects.clients.index')
                ->with('success', 'Client created successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(Client $client): View
    {
        return view('admin.projects.clients.edit', compact('client'));
    }

    public function update(StoreClientRequest $request, Client $client): RedirectResponse
    {
        try {

            $data = $request->validated();

            if ($request->hasFile('logo')) {
                if ($client->logo) {
                    Storage::disk('public')->delete($client->logo);
                }
                $data['logo'] = $request->file('logo')->store('clients', 'public');
            }

            $client->update($data);

            return redirect()->route('admin.projects.clients.index')
                ->with('success', 'Client updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Client $client): RedirectResponse
    {
        if ($client->logo) {
            Storage::disk('public')->delete($client->logo);
        }

        $client->delete();

        return redirect()->route('admin.projects.clients.index')
            ->with('success', 'Client deleted successfully.');
    }
}
