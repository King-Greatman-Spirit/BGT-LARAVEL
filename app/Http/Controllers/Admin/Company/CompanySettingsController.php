<?php

namespace App\Http\Controllers\Admin\Company;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Company\StoreCompanySettingsRequest;
use App\Http\Requests\Admin\Company\StoreCompanyProfilesRequest;
use App\Models\Company\CompanyDetail;
use App\Models\Company\CompanyProfile;
use App\Models\Company\CompanyLocation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CompanySettingsController extends Controller
{
    public function edit(): View
    {
        $company = CompanyDetail::first() ?? new CompanyDetail();
        $profiles = CompanyProfile::orderBy('order')->get();
        $locations = CompanyLocation::orderBy('order')->get();

        return view('admin.company.settings', compact('company', 'profiles', 'locations'));
    }

    public function updateDetails(StoreCompanySettingsRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $company = CompanyDetail::first();
            if ($company && $company->logo) {
                Storage::disk('public')->delete($company->logo);
            }
            $data['logo'] = $request->file('logo')->store('company', 'public');
        }

        if ($request->has('social_platforms') && $request->has('social_urls')) {
            $links = [];
            foreach ($request->input('social_platforms') as $i => $platform) {
                if (!empty($platform) && !empty($request->input('social_urls')[$i])) {
                    $links[] = [
                        'platform' => $platform,
                        'url' => $request->input('social_urls')[$i],
                    ];
                }
            }
            $data['social_links'] = $links;
        } else {
            $data['social_links'] = [];
        }

        unset($data['social_platforms'], $data['social_urls']);

        CompanyDetail::updateOrCreate(['id' => 1], $data);

        return redirect()->route('admin.company.settings')
            ->with('success', 'Company details updated successfully.');
    }

    public function updateProfiles(StoreCompanyProfilesRequest $request): RedirectResponse
    {
        $keptIds = [];

        if ($request->has('profiles')) {
            foreach ($request->input('profiles') as $profileData) {
                $profileData['order'] = $profileData['order'] ?? 0;

                if (!empty($profileData['id'])) {
                    $existing = CompanyProfile::find($profileData['id']);
                    if ($existing) {
                        $existing->update($profileData);
                        $keptIds[] = $existing->id;
                        continue;
                    }
                }

                $new = CompanyProfile::create($profileData);
                $keptIds[] = $new->id;
            }
        }

        CompanyProfile::whereNotIn('id', $keptIds)->delete();

        return redirect()->route('admin.company.settings')
            ->with('success', 'Company profiles updated successfully.');
    }

    public function updateLocations(\Illuminate\Http\Request $request): RedirectResponse
    {
        $request->validate([
            'locations.*.name' => 'required|string|max:255',
            'locations.*.address' => 'nullable|string',
            'locations.*.phone' => 'nullable|string',
            'locations.*.fax' => 'nullable|string',
            'locations.*.postal_code' => 'nullable|string',
            'locations.*.order' => 'nullable|integer',
        ]);

        $keptIds = [];

        if ($request->has('locations')) {
            foreach ($request->input('locations') as $locData) {
                $locData['order'] = $locData['order'] ?? 0;

                if (!empty($locData['id'])) {
                    $existing = CompanyLocation::find($locData['id']);
                    if ($existing) {
                        $existing->update($locData);
                        $keptIds[] = $existing->id;
                        continue;
                    }
                }

                $new = CompanyLocation::create($locData);
                $keptIds[] = $new->id;
            }
        }

        CompanyLocation::whereNotIn('id', $keptIds)->delete();

        return redirect()->route('admin.company.settings')
            ->with('success', 'Company locations updated successfully.');
    }
}
