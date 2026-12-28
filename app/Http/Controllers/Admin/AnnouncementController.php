<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAnnouncementRequest;
use App\Http\Requests\Admin\UpdateAnnouncementRequest;
use App\Models\Announcement;
use App\Support\SupabaseStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class AnnouncementController extends Controller
{
    public function __construct(private readonly SupabaseStorage $storage) {}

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
            $data['image'] = $this->storage->upload($request->file('image'), 'announcements');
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
            $data['image'] = $this->storage->upload($request->file('image'), 'announcements');
            $imageChanged = true;
        } elseif ($removeImage && $oldImageWasUploaded) {
            $data['image'] = null;
            $imageChanged = true;
        }

        $announcement->update($data);

        if ($imageChanged && $oldImageWasUploaded && $oldImage) {
            $this->storage->delete($oldImage);
        }

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Pengumuman "'.$announcement->title.'" berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $title = $announcement->title;

        if ($announcement->hasUploadedImage() && $announcement->image) {
            $this->storage->delete($announcement->image);
        }

        $announcement->delete();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Pengumuman "'.$title.'" berhasil dihapus.');
    }
}
