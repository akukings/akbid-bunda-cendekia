<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\CommunityService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CommunityServiceController extends Controller
{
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
                    ->where('title', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('partner', 'like', "%{$search}%")
                    ->orWhere('person_in_charge', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        $services = $query
            ->orderByDesc('activity_date')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        $counts = [
            'all' => CommunityService::query()->count(),
            'upcoming' => CommunityService::query()->upcoming()->count(),
            'ongoing' => CommunityService::query()->ongoing()->count(),
            'done' => CommunityService::query()->done()->count(),
        ];

        return view('pages.community-services.index', [
            'services' => $services,
            'search' => $search,
            'status' => $status,
            'counts' => $counts,
        ]);
    }

    public function show(string $slug): View
    {
        $service = CommunityService::query()->where('slug', $slug)->firstOrFail();

        return view('pages.community-services.show', [
            'service' => $service,
        ]);
    }
}
