<?php

namespace App\Http\Controllers\Admin\Service;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Service\StoreServiceRequest;
use App\Models\Service\Service;
use App\Models\Service\ServiceProcess;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::withCount('processes')->latest()->paginate(10);

        return view('admin.services.index', compact('services'));
    }

    public function create(): View
    {
        return view('admin.services.create');
    }

    public function store(StoreServiceRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();

            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('services', 'public');
            }

            $service = Service::create($data);

            if ($request->has('processes')) {
                foreach ($request->input('processes') as $index => $processData) {
                    $processImage = null;

                    if ($request->hasFile("processes.{$index}.image")) {
                        $processImage = $request->file("processes.{$index}.image")->store('services/processes', 'public');
                    }

                    $service->processes()->create([
                        'first_name' => $processData['first_name'],
                        'last_name' => $processData['last_name'],
                        'description' => $processData['description'],
                        'image' => $processImage,
                        'order' => $processData['order'] ?? $index,
                    ]);
                }
            }

            return redirect()->route('admin.services.edit', $service)
                ->with('success', 'Service created successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(Service $service): View
    {
        $service->load('processes');

        return view('admin.services.edit', compact('service'));
    }

    public function update(StoreServiceRequest $request, Service $service): RedirectResponse
    {
        try {
            $data = $request->validated();

            if ($request->hasFile('image')) {
                if ($service->image) {
                    Storage::disk('public')->delete($service->image);
                }
                $data['image'] = $request->file('image')->store('services', 'public');
            }

            $service->update($data);

            $keptIds = [];

            if ($request->has('processes')) {
                foreach ($request->input('processes') as $index => $processData) {
                    $processImage = null;

                    if (!empty($processData['id'])) {
                        $existing = $service->processes()->find($processData['id']);
                        if ($existing) {
                            $processImage = $existing->image;
                            $keptIds[] = $existing->id;
                        }
                    }

                    if ($request->hasFile("processes.{$index}.image")) {
                        if (!empty($processData['id'])) {
                            $existing = $service->processes()->find($processData['id']);
                            if ($existing && $existing->image) {
                                Storage::disk('public')->delete($existing->image);
                            }
                        }
                        $processImage = $request->file("processes.{$index}.image")->store('services/processes', 'public');
                    }

                    if (!empty($processData['id'])) {
                        $existing = $service->processes()->find($processData['id']);
                        if ($existing) {
                            $existing->update([
                                'first_name' => $processData['first_name'],
                                'last_name' => $processData['last_name'],
                                'description' => $processData['description'],
                                'image' => $processImage,
                                'order' => $processData['order'] ?? $index,
                            ]);
                            continue;
                        }
                    }

                    $new = $service->processes()->create([
                        'first_name' => $processData['first_name'],
                        'last_name' => $processData['last_name'],
                        'description' => $processData['description'],
                        'image' => $processImage,
                        'order' => $processData['order'] ?? $index,
                    ]);
                    $keptIds[] = $new->id;
                }
            }

            $service->processes()->whereNotIn('id', $keptIds)->get()->each(function ($process) {
                if ($process->image) {
                    Storage::disk('public')->delete($process->image);
                }
                $process->delete();
            });

            return redirect()->route('admin.services.edit', $service)
                ->with('success', 'Service updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Service $service): RedirectResponse
    {
        if ($service->image) {
            Storage::disk('public')->delete($service->image);
        }

        foreach ($service->processes as $process) {
            if ($process->image) {
                Storage::disk('public')->delete($process->image);
            }
        }

        $service->processes()->delete();
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Service deleted successfully.');
    }
}
