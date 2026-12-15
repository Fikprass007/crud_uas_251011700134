<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CampaignRequest;
use App\Models\Campaign;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CampaignController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $campaigns = Campaign::query()
            ->orderBy('campaign_code')
            ->paginate($request->integer('per_page', 15));

        return response()->json([
            'message' => 'Data campaign berhasil dimuat.',
            'data' => $campaigns->items(),
            'meta' => [
                'current_page' => $campaigns->currentPage(),
                'last_page' => $campaigns->lastPage(),
                'per_page' => $campaigns->perPage(),
                'total' => $campaigns->total(),
            ],
        ]);
    }

    public function store(CampaignRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['gambar'] = $this->storeImage($request);

        $campaign = Campaign::create($data);

        return response()->json([
            'message' => 'Campaign berhasil dibuat.',
            'data' => $campaign,
        ], 201);
    }

    public function show(Campaign $campaign): JsonResponse
    {
        return response()->json([
            'message' => 'Data campaign berhasil dimuat.',
            'data' => $campaign,
        ]);
    }

    public function update(CampaignRequest $request, Campaign $campaign): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('gambar')) {
            $this->deleteImage($campaign->gambar);
            $data['gambar'] = $this->storeImage($request);
        } else {
            unset($data['gambar']);
        }

        $campaign->update($data);

        return response()->json([
            'message' => 'Campaign berhasil diubah.',
            'data' => $campaign->fresh(),
        ]);
    }

    public function destroy(Campaign $campaign): JsonResponse
    {
        $this->deleteImage($campaign->gambar);
        $campaign->delete();

        return response()->json([
            'message' => 'Campaign berhasil dihapus.',
        ]);
    }

    private function storeImage(CampaignRequest $request): string
    {
        $file = $request->file('gambar');
        $imageName = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('images'), $imageName);

        return $imageName;
    }

    private function deleteImage(?string $image): void
    {
        if ($image && file_exists(public_path('images/' . $image))) {
            unlink(public_path('images/' . $image));
        }
    }
}
