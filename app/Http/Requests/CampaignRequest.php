<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CampaignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $campaign = $this->route('campaign');
        $campaignId = is_object($campaign) ? $campaign->id : $campaign;

        return [
            'campaign_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('campaigns', 'campaign_code')->ignore($campaignId),
            ],
            'nama_produk' => ['required', 'string', 'max:150'],
            'platform' => ['required', 'string', 'max:100'],
            'durasi' => ['required', 'string', 'max:50'],
            'biaya' => ['required', 'numeric', 'min:0'],
            'gambar' => [
                $this->isMethod('post') ? 'required' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'campaign_code.required' => 'Kode campaign wajib diisi.',
            'campaign_code.unique' => 'Kode campaign sudah digunakan.',
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'platform.required' => 'Platform wajib diisi.',
            'durasi.required' => 'Durasi wajib diisi.',
            'biaya.required' => 'Biaya campaign wajib diisi.',
            'biaya.numeric' => 'Biaya campaign harus berupa angka.',
            'gambar.required' => 'Gambar campaign wajib diunggah.',
            'gambar.image' => 'File harus berupa gambar.',
        ];
    }
}
