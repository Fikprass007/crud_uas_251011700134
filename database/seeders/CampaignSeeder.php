<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Campaign;

class CampaignSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $campaigns = [

            // Android
            [
                'campaign_code' => 'CAMP-001',
                'gambar' => 'galaxy_s25.jpg',
                'nama_produk' => 'Samsung Galaxy S25',
                'platform' => 'Instagram Ads',
                'durasi' => '30 Hari',
                'biaya' => '15000000',
            ],
            [
                'campaign_code' => 'CAMP-002',
                'gambar' => 'redmi_note15.jpg',
                'nama_produk' => 'Xiaomi Redmi Note 15',
                'platform' => 'TikTok Ads',
                'durasi' => '21 Hari',
                'biaya' => '10000000',
            ],
            [
                'campaign_code' => 'CAMP-003',
                'gambar' => 'iphone_17.jpg',
                'nama_produk' => 'iPhone 17',
                'platform' => 'YouTube Ads',
                'durasi' => '30 Hari',
                'biaya' => '25000000',
            ],

            // Makanan Siap Saji
            [
                'campaign_code' => 'CAMP-004',
                'gambar' => 'bigmac.jpg',
                'nama_produk' => 'Big Mac Burger',
                'platform' => 'Facebook Ads',
                'durasi' => '14 Hari',
                'biaya' => '8000000',
            ],
            [
                'campaign_code' => 'CAMP-005',
                'gambar' => 'ayam_geprek.jpg',
                'nama_produk' => 'Ayam Geprek Nusantara',
                'platform' => 'Instagram Ads',
                'durasi' => '10 Hari',
                'biaya' => '5000000',
            ],
            [
                'campaign_code' => 'CAMP-006',
                'gambar' => 'pizza_supreme.jpg',
                'nama_produk' => 'Pizza Supreme',
                'platform' => 'TikTok Ads',
                'durasi' => '21 Hari',
                'biaya' => '12000000',
            ],

            // Kosmetik
            [
                'campaign_code' => 'CAMP-007',
                'gambar' => 'wardah_glow.jpg',
                'nama_produk' => 'Wardah Glow Serum',
                'platform' => 'Instagram Ads',
                'durasi' => '30 Hari',
                'biaya' => '11000000',
            ],
            [
                'campaign_code' => 'CAMP-008',
                'gambar' => 'skintific_set.jpg',
                'nama_produk' => 'Skintific Skincare Set',
                'platform' => 'TikTok Ads',
                'durasi' => '30 Hari',
                'biaya' => '18000000',
            ],
            [
                'campaign_code' => 'CAMP-009',
                'gambar' => 'maybelline_fitme.jpg',
                'nama_produk' => 'Maybelline Fit Me Foundation',
                'platform' => 'YouTube Ads',
                'durasi' => '21 Hari',
                'biaya' => '140000000',
            ],

            // Kendaraan
            [
                'campaign_code' => 'CAMP-010',
                'gambar' => 'honda_civic.jpg',
                'nama_produk' => 'Honda Civic RS',
                'platform' => 'YouTube Ads',
                'durasi' => '45 Hari',
                'biaya' => '35000000',
            ],
            [
                'campaign_code' => 'CAMP-011',
                'gambar' => 'yamaha_nmax.jpg',
                'nama_produk' => 'Yamaha NMAX Turbo',
                'platform' => 'Facebook Ads',
                'durasi' => '30 Hari',
                'biaya' => '20000000',
            ],
            [
                'campaign_code' => 'CAMP-012',
                'gambar' => 'toyota_fortuner.jpg',
                'nama_produk' => 'Toyota Fortuner GR Sport',
                'platform' => 'Instagram Ads',
                'durasi' => '60 Hari',
                'biaya' => '40000000',
            ],

        ];

        foreach ($campaigns as $campaign) {
            Campaign::firstOrCreate(
                ['campaign_code' => $campaign['campaign_code']],
                $campaign
            );
        }
    }
}