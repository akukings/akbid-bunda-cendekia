<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAnnouncementRequest;
use App\Http\Requests\Admin\UpdateAnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class AnnouncementController extends Controller
{
    public function create(): View
    {
        return view('pages.admin.announcements.create', [
            'announcement' => new Announcement([
                'category' => 'Akademik',
                'status' => Announcement::STATUS_PUBLISHED,
                'published_at' => now(),
            ]),
        ]);
    }

    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['remove_image']);

        $data['user_id'] = $request->user()->id;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('announcements', 'public');
        }

        $announcement = Announcement::query()->create($data);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Pengumuman "'.$announcement->title.'" berhasil ditambahkan.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('pages.admin.announcements.edit', [
            'announcement' => $announcement,
        ]);
    }

    public function update(UpdateAnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $data = $request->validated();
        $removeImage = $request->boolean('remove_image');
        unset($data['remove_image']);

        $data['user_id'] = $request->user()->id;

        $oldImage = $announcement->image;
        $oldImageWasUploaded = $announcement->hasUploadedImage();
        $imageChanged = false;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('announcements', 'public');
            $imageChanged = true;
        } elseif ($removeImage && $oldImageWasUploaded) {
            $data['image'] = null;
            $imageChanged = true;
        }

        $announcement->update($data);

        if ($imageChanged && $oldImageWasUploaded && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Pengumuman "'.$announcement->title.'" berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $title = $announcement->title;

        if ($announcement->hasUploadedImage() && $announcement->image) {
            Storage::disk('public')->delete($announcement->image);
        }

        $announcement->delete();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Pengumuman "'.$title.'" berhasil dihapus.');
    }
}
