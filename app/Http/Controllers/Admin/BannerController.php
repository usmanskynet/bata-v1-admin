<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function index(): View
    {
        $banners = Banner::query()->latest()->get();

        return view('admin.banner.index', compact('banners'));
    }

    public function create(): View
    {
        return view('admin.banner.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'in:image,video'],
            'file_path' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'video_file' => ['nullable', 'file', 'mimes:mp4,mov,avi,mkv,webm', 'max:51200'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        if ($validated['type'] === 'image' && ! $request->hasFile('file_path')) {
            return back()->withErrors(['file_path' => 'Image file is required when type is image.'])->withInput();
        }

        if ($validated['type'] === 'video' && ! $request->hasFile('video_file')) {
            return back()->withErrors(['video_file' => 'Video file is required when type is video.'])->withInput();
        }

        if ($validated['type'] === 'image') {
            if ($request->hasFile('file_path')) {
                $validated['file_path'] = $request->file('file_path')->store('banners', 'public');
            } else {
                $validated['file_path'] = null;
            }
            $validated['video'] = null;
        } else {
            $validated['file_path'] = null;
            $validated['video'] = $request->file('video_file')->store('banners/videos', 'public');
        }

        unset($validated['video_file']);

        Banner::create($validated);

        return redirect()->route('admin.banner.index')->with('success', 'Banner created successfully.');
    }

    public function edit(Banner $banner): View
    {
        return view('admin.banner.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'in:image,video'],
            'file_path' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'video_file' => ['nullable', 'file', 'mimes:mp4,mov,avi,mkv,webm', 'max:51200'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        if ($validated['type'] === 'image' && ! $request->hasFile('file_path') && empty($banner->file_path)) {
            return back()->withErrors(['file_path' => 'Image file is required when type is image.'])->withInput();
        }

        if ($validated['type'] === 'video' && ! $request->hasFile('video_file') && empty($banner->video)) {
            return back()->withErrors(['video_file' => 'Video file is required when type is video.'])->withInput();
        }

        if ($validated['type'] === 'image') {
            if (! empty($banner->video)) {
                Storage::disk('public')->delete($banner->video);
            }
            $validated['video'] = null;
            if ($request->hasFile('file_path')) {
                if (! empty($banner->file_path)) {
                    Storage::disk('public')->delete($banner->file_path);
                }
                $validated['file_path'] = $request->file('file_path')->store('banners', 'public');
            } else {
                $validated['file_path'] = $banner->file_path;
            }
        } else {
            if (! empty($banner->file_path)) {
                Storage::disk('public')->delete($banner->file_path);
            }
            $validated['file_path'] = null;
            if ($request->hasFile('video_file')) {
                if (! empty($banner->video)) {
                    Storage::disk('public')->delete($banner->video);
                }
                $validated['video'] = $request->file('video_file')->store('banners/videos', 'public');
            } else {
                $validated['video'] = $banner->video;
            }
        }

        unset($validated['video_file']);

        $banner->update($validated);

        return redirect()->route('admin.banner.index')->with('success', 'Banner updated successfully.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        if (! empty($banner->file_path)) {
            Storage::disk('public')->delete($banner->file_path);
        }
        if (! empty($banner->video)) {
            Storage::disk('public')->delete($banner->video);
        }

        $banner->delete();

        return redirect()->route('admin.banner.index')->with('success', 'Banner deleted successfully.');
    }
}
