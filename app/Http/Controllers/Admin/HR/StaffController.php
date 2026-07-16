<?php

namespace App\Http\Controllers\Admin\HR;

use App\Http\Controllers\Controller;
use App\Models\Hr\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StaffController extends Controller
{
    /**
     * Display all staff.
     */
    public function index()
    {
        $staff = Staff::latest()->paginate(10);

        return view('admin.hr.staff.index', compact('staff'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('admin.hr.staff.create');
    }

    /**
     * Store new staff.
     */
    public function store(Request $request)
    {
        try {

            $validated = $request->validate([
                'first_name'         => 'required|string|max:255',
                'last_name'          => 'required|string|max:255',
                'position'           => 'required|string|max:255',
                'description'        => 'nullable|string',
                'is_management'      => 'nullable|boolean',
                'is_primary_contact' => 'nullable|boolean',
                'image'              => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ]);

            $validated['is_management'] = $request->has('is_management');
            $validated['is_primary_contact'] = $request->has('is_primary_contact');

            if ($request->hasFile('image')) {
                $validated['image'] = $request->file('image')->store('staff', 'public');
            }

            Staff::create($validated);

            return redirect()
                ->route('admin.hr.staff.index')
                ->with('success', 'Staff member created successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Show edit form.
     */
    public function edit(Staff $staff)
    {
        return view('admin.hr.staff.edit', compact('staff'));
    }

    /**
     * Update staff.
     */
    public function update(Request $request, Staff $staff)
    {
        try {

            $validated = $request->validate([
                'first_name'         => 'required|string|max:255',
                'last_name'          => 'required|string|max:255',
                'position'           => 'required|string|max:255',
                'description'        => 'nullable|string',
                'is_management'      => 'nullable|boolean',
                'is_primary_contact' => 'nullable|boolean',
                'image'              => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ]);

            $validated['is_management'] = $request->has('is_management');
            $validated['is_primary_contact'] = $request->has('is_primary_contact');

            if ($request->hasFile('image')) {

                if ($staff->image && Storage::disk('public')->exists($staff->image)) {
                    Storage::disk('public')->delete($staff->image);
                }

                $validated['image'] = $request->file('image')->store('staff', 'public');
            }

            $staff->update($validated);

            return redirect()
                ->route('admin.hr.staff.index')
                ->with('success', 'Staff member updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Delete staff.
     */
    public function destroy(Staff $staff)
    {
        if ($staff->image && Storage::disk('public')->exists($staff->image)) {
            Storage::disk('public')->delete($staff->image);
        }

        $staff->delete();

        return redirect()
            ->route('admin.hr.staff.index')
            ->with('success', 'Staff member deleted successfully.');
    }
}