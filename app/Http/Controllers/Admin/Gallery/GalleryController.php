<?php

namespace App\Http\Controllers\Admin\Gallery;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Gallery\StoreGalleryItemRequest;
use App\Models\Gallery\GalleryItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        $items = GalleryItem::latest()->paginate(10);

        return view('admin.gallery.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.gallery.create');
    }

    public function store(StoreGalleryItemRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();

            if ($request->hasFile('image')) {
                $folderMap = [
                    'Industry Awards & Recognitions' => 'industry_awards',
                    'Celebrating Our Excellence' => 'celebrating_excellence',
                    'Site Visits & Field Operations' => 'sites_visits',
                    'BGT Executives at Conferences' => 'conferences',
                    'BGT Base Visit Highlights' => 'base_visits',
                    'Celebrating Distinction' => 'celebrating_distinction',
                ];
                $folderName = $folderMap[$request->event_type] ?? \Illuminate\Support\Str::slug($request->event_type, '_');
                
                $data['image'] = $request->file('image')->store('gallery/' . $folderName, 'public');
            }

            GalleryItem::create($data);

            return redirect()->route('admin.gallery.index')
                ->with('success', 'Gallery image uploaded successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(GalleryItem $galleryItem): View
    {
        return view('admin.gallery.edit', compact('galleryItem'));
    }

    public function update(StoreGalleryItemRequest $request, GalleryItem $galleryItem): RedirectResponse
    {
        try {
            $data = $request->validated();

            if ($request->hasFile('image')) {
                if ($galleryItem->image) {
                    Storage::disk('public')->delete($galleryItem->image);
                }
                
                $folderMap = [
                    'Industry Awards & Recognitions' => 'industry_awards',
                    'Celebrating Our Excellence' => 'celebrating_excellence',
                    'Site Visits & Field Operations' => 'sites_visits',
                    'BGT Executives at Conferences' => 'conferences',
                    'BGT Base Visit Highlights' => 'base_visits',
                    'Celebrating Distinction' => 'celebrating_distinction',
                ];
                $folderName = $folderMap[$request->event_type] ?? \Illuminate\Support\Str::slug($request->event_type, '_');
                
                $data['image'] = $request->file('image')->store('gallery/' . $folderName, 'public');
            }

            $galleryItem->update($data);

            return redirect()->route('admin.gallery.index')
                ->with('success', 'Gallery image updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(GalleryItem $galleryItem): RedirectResponse
    {
        if ($galleryItem->image) {
            Storage::disk('public')->delete($galleryItem->image);
        }

        $galleryItem->delete();

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Gallery image deleted successfully.');
    }
}
