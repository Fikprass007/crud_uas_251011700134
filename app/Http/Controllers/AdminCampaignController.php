<?php

namespace App\Http\Controllers;

use App\Http\Requests\CampaignRequest;
use App\Models\Campaign;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class AdminCampaignController extends Controller
{
    public function index(): View
    {
        $campaigns = Campaign::orderBy('campaign_code')->get();

        return view('admin.campaigns.index', compact('campaigns'));
    }

    public function create(): View
    {
        $platforms = Campaign::query()->distinct()->orderBy('platform')->pluck('platform');

        return view('admin.campaigns.create', compact('platforms'));
    }

    public function store(CampaignRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['gambar'] = $this->storeImage($request);

        Campaign::create($data);

        return redirect()->route('admin.campaigns.index')->with('success', 'Campaign berhasil dibuat.');
    }

    public function edit(Campaign $campaign): View
    {
        $platforms = Campaign::query()->distinct()->orderBy('platform')->pluck('platform');

        return view('admin.campaigns.edit', compact('campaign', 'platforms'));
    }

    public function update(CampaignRequest $request, Campaign $campaign): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('gambar')) {
            $this->deleteImage($campaign->gambar);
            $data['gambar'] = $this->storeImage($request);
        } else {
            unset($data['gambar']);
        }

        $campaign->update($data);

        return redirect()->route('admin.campaigns.index')->with('success', 'Campaign berhasil diubah.');
    }

    public function destroy(Campaign $campaign): RedirectResponse
    {
        $this->deleteImage($campaign->gambar);
        $campaign->delete();

        return redirect()->route('admin.campaigns.index')->with('success', 'Campaign berhasil dihapus.');
    }

    public function cetakPdf(): Response
    {
        $campaigns = Campaign::orderBy('campaign_code')->get();
        $pdf = Pdf::loadView('admin.campaigns.pdf', compact('campaigns'))->setPaper('a4', 'landscape');

        return $pdf->stream('campaigns.pdf');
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
            @unlink(public_path('images/' . $image));
        }
    }
}
