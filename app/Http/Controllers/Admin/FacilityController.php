<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFacilityRequest;
use App\Http\Requests\Admin\UpdateFacilityRequest;
use App\Models\Facility;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class FacilityController extends Controller
{
    public function index(): View
    {
        $facilities = Facility::query()
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('pages.admin.facilities.index', [
            'facilities' => $facilities,
            'total' => Facility::query()->count(),
        ]);
    }

    public function create(): View
    {
        return view('pages.admin.facilities.create', [
            'facility' => new Facility([
                'status' => Facility::STATUS_READY,
            ]),
        ]);
    }

    public function store(StoreFacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if (blank($data['code'] ?? null)) {
            $data['code'] = null;
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('facilities', 'public');
        }

        $facility = Facility::query()->create($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas "'.$facility->name.'" berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('pages.admin.facilities.edit', [
            'facility' => $facility,
        ]);
    }

    public function update(UpdateFacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();

        if (blank($data['code'] ?? null)) {
            $data['code'] = null;
        }

        if ($request->hasFile('image')) {
            $oldImage = $facility->image;
            $data['image'] = $request->file('image')->store('facilities', 'public');

            if ($facility->hasUploadedImage() && $oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
        }

        $facility->update($data);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas "'.$facility->name.'" berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $name = $facility->name;

        if ($facility->hasUploadedImage() && $facility->image) {
            Storage::disk('public')->delete($facility->image);
        }

        $facility->delete();

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas "'.$name.'" berhasil dihapus.');
    }
}
