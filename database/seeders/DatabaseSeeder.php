<?php

namespace Database\Seeders;

use App\Models\Hall;
use App\Models\Timeline;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@riwaq-gaza.local'],
            [
                'name' => 'مدير أرشيف رِواق',
                'password' => Hash::make('RiwaqAdmin@2026'),
            ]
        );

        $halls = [
            ['slug' => 'architecture', 'label' => 'العمارة والبيوت', 'description' => 'معالم غزة المعمارية والمساجد والحمامات والقصور التاريخية.'],
            ['slug' => 'manuscripts', 'label' => 'المخطوطات والوثائق', 'description' => 'مكتبات غزة والسجلات والوثائق التاريخية.'],
            ['slug' => 'archaeology', 'label' => 'الآثار والمواقع', 'description' => 'المواقع الأثرية والموانئ القديمة في قطاع غزة.'],
            ['slug' => 'crafts', 'label' => 'الحرف والفنون', 'description' => 'الفخار، التطريز، النسيج، والسجاد التراثي.'],
        ];

        foreach ($halls as $hall) {
            Hall::updateOrCreate(['slug' => $hall['slug']], $hall);
        }

        $timelines = [
            ['year' => 'القديم', 'title' => 'الأنثيدون وتل العجول', 'description' => 'نشاط تجاري وبحري مبكر على ساحل غزة.', 'sort_order' => 1],
            ['year' => 'المملوكي', 'title' => 'المسجد العمري وقلعة برقوق', 'description' => 'ازدهار العمارة الحجرية والمنشآت العامة.', 'sort_order' => 2],
            ['year' => 'العثماني', 'title' => 'البيوت والأسواق والحمامات', 'description' => 'توسع الأحياء التراثية وتوثيق السجلات.', 'sort_order' => 3],
            ['year' => 'المعاصر', 'title' => 'حفظ الذاكرة الرقمية', 'description' => 'رقمنة التراث والعمارة لحمايتها للأجيال.', 'sort_order' => 4],
        ];

        foreach ($timelines as $item) {
            Timeline::updateOrCreate(['title' => $item['title']], $item);
        }
    }
}
