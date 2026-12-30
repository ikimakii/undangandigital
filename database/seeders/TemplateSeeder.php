<?php

namespace Database\Seeders;

use App\Models\InvitationTemplate;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'name' => 'Palembang Royal Songket',
                'slug' => 'palembang-royal-songket',
                'view_name' => 'invitation.templates.palembang-royal-songket',
                'recommended_for' => 'Pernikahan Adat & Resepsi Agung',
                'primary_color' => '#641E2B',
                'secondary_color' => '#C5A04F',
                'bg_color' => '#F5EBD8',
                'description' => 'Dominasi maroon pekat dan emas metalik halus dengan bingkai Songket Lepus serta siluet Rumah Limas yang eksklusif.',
                'is_active' => true,
            ],
            [
                'name' => 'Palembang Modern Heritage',
                'slug' => 'palembang-modern-heritage',
                'view_name' => 'invitation.templates.palembang-modern-heritage',
                'recommended_for' => 'Pernikahan Modern, Wisuda & Syukuran',
                'primary_color' => '#641E2B',
                'secondary_color' => '#C5A04F',
                'bg_color' => '#FFFDF7',
                'description' => 'Kombinasi cream hangat, emas, dan maroon dalam tata letak editorial asimetris modern dengan tipografi kontras.',
                'is_active' => true,
            ],
            [
                'name' => 'Sriwijaya Classic',
                'slug' => 'sriwijaya-classic',
                'view_name' => 'invitation.templates.sriwijaya-classic',
                'recommended_for' => 'Acara Resmi, Pernikahan Klasik & Penghargaan',
                'primary_color' => '#174D3D',
                'secondary_color' => '#C5A04F',
                'bg_color' => '#F5EBD8',
                'description' => 'Terinspirasi kejayaan Kerajaan Sriwijaya dengan harmoni warna zamrud, emas klasik, dan kubah lengkung berukir melati.',
                'is_active' => true,
            ],
            [
                'name' => 'Ampera Elegant',
                'slug' => 'ampera-elegant',
                'view_name' => 'invitation.templates.ampera-elegant',
                'recommended_for' => 'Acara Instansi, Seminar, Ulang Tahun & Keluarga',
                'primary_color' => '#641E2B',
                'secondary_color' => '#C5A04F',
                'bg_color' => '#F5EBD8',
                'description' => 'Menampilkan siluet arsitektural Jembatan Ampera di atas Sungai Musi dengan nuansa warm cream dan maroon formal.',
                'is_active' => true,
            ],
            [
                'name' => 'Songket Minimalist',
                'slug' => 'songket-minimalist',
                'view_name' => 'invitation.templates.songket-minimalist',
                'recommended_for' => 'Seminar, Acara Keluarga, Ulang Tahun & Intimate Wedding',
                'primary_color' => '#382820',
                'secondary_color' => '#C5A04F',
                'bg_color' => '#FFFDF7',
                'description' => 'Desain ekstra bersih berlatar ivory dengan ruang putih lega, fokus pada tipografi serif-sans dan aksen pita tipis Songket.',
                'is_active' => true,
            ],
        ];

        foreach ($templates as $template) {
            InvitationTemplate::query()->updateOrCreate(
                ['slug' => $template['slug']],
                $template
            );
        }
    }
}
