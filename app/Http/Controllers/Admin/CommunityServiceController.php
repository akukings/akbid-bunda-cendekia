<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCommunityServiceRequest;
use App\Http\Requests\Admin\UpdateCommunityServiceRequest;
use App\Models\CommunityService;
use App\Support\SupabaseStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommunityServiceController extends Controller
{
    public function __construct(private readonly SupabaseStorage $storage) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        if (! array_key_exists($status, CommunityService::statusOptions())) {
            $status = '';
        }

        $query = CommunityService::query();

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder
                    ->whereLike('code', "%{$search}%")
                    ->orWhereLike('title', "%{$search}%")
                    ->orWhereLike('location', "%{$search}%")
                    ->orWhereLike('person_in_charge', "%{$search}%");
            });
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        $services = $query
            ->orderByDesc('activity_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'all' => CommunityService::query()->count(),
            'upcoming' => CommunityService::query()->upcoming()->count(),
            'ongoing' => CommunityService::query()->ongoing()->count(),
            'done' => CommunityService::query()->done()->count(),
        ];

        return view('pages.admin.community-services.index', [
            'services' => $services,
            'search' => $search,
            'status' => $status,
            'counts' => $counts,
        ]);
    }

    public function create(): View
    {
        return view('pages.admin.community-services.create', [
            'service' => new CommunityService,
            'suggestedCode' => CommunityService::nextCode((int) now()->year),
            'nearbyServices' => CommunityService::query()
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->get(['id', 'title', 'latitude', 'longitude']),
        ]);
    }

    public function store(StoreCommunityServiceRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['remove_image']);

        if (blank($data['code'] ?? null)) {
            unset($data['code']);
        }

        if ($request->hasFile('image')) {
            $data['image'] = $this->storage->upload($request->file('image'), 'community-services');
        }

        $service = CommunityService::query()->create($data);

        return redirect()
            ->route('admin.community-services.index')
            ->with('success', 'Kegiatan "'.$service->title.'" berhasil ditambahkan.');
    }

    public function edit(CommunityService $communityService): View
    {
        return view('pages.admin.community-services.edit', [
            'service' => $communityService,
            'suggestedCode' => $communityService->code,
            'nearbyServices' => CommunityService::query()
                ->where('id', '<>', $communityService->getKey())
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->get(['id', 'title', 'latitude', 'longitude']),
        ]);
    }

    public function update(UpdateCommunityServiceRequest $request, CommunityService $communityService): RedirectResponse
    {
        $data = $request->validated();
        $removeImage = $request->boolean('remove_image');
        unset($data['remove_image']);

        if (blank($data['code'] ?? null)) {
            unset($data['code']);
        }

        if ($request->hasFile('image')) {
            $oldImage = $communityService->image;
            $data['image'] = $this->storage->upload($request->file('image'), 'community-services');

            if ($communityService->hasUploadedImage() && $oldImage) {
                $this->storage->delete($oldImage);
            }
        } elseif ($removeImage && $communityService->hasUploadedImage() && $communityService->image) {
            $this->storage->delete($communityService->image);
            $data['image'] = null;
        }

        $communityService->update($data);

        return redirect()
            ->route('admin.community-services.index')
            ->with('success', 'Kegiatan "'.$communityService->title.'" berhasil diperbarui.');
    }

    public function destroy(CommunityService $communityService): RedirectResponse
    {
        $title = $communityService->title;

        if ($communityService->hasUploadedImage() && $communityService->image) {
            $this->storage->delete($communityService->image);
        }

        $communityService->delete();

        return redirect()
            ->route('admin.community-services.index')
            ->with('success', 'Kegiatan "'.$title.'" berhasil dihapus.');
    }
}
