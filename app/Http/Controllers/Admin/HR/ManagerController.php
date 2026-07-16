<?php

namespace App\Http\Controllers\Admin\HR;

use App\Models\Hr\Manager;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ManagerController extends Controller
{
    public function index()
    {
        $managers = Manager::latest()->paginate(10);
        return view('admin.hr.managers.index', compact('managers'));
    }

    public function create()
    {
        return view('admin.hr.managers.create');
    }

    public function store(Request $request)
    {
        try {

            $validated = $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'position' => 'required|string|max:255'
            ]);

            Manager::create($validated);

            return redirect()->route('admin.hr.managers.index')
                             ->with('success', 'Manager created successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(Manager $manager)
    {
        return view('admin.hr.managers.edit', compact('manager'));
    }

    public function update(Request $request, Manager $manager)
    {
        try {

            $validated = $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'position' => 'required|string|max:255'
            ]);

            $manager->update($validated);

            return redirect()->route('admin.hr.managers.index')
                             ->with('success', 'Manager updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Manager $manager)
    {
        $manager->delete();
        return redirect()->route('admin.hr.managers.index')
                         ->with('success', 'Manager deleted successfully.');
    }
}