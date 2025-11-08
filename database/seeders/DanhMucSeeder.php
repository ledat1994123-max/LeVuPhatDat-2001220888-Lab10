<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DanhMucSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'ten_danh_muc' => 'Công nghệ',
                'slug' => 'cong-nghe',
                'mo_ta' => 'Tin tức về công nghệ, phần mềm, phần cứng',
                'trang_thai' => true,
            ],
            [
                'ten_danh_muc' => 'Lập trình',
                'slug' => 'lap-trinh',
                'mo_ta' => 'Các bài viết về lập trình, ngôn ngữ lập trình',
                'trang_thai' => true,
            ],
            [
                'ten_danh_muc' => 'Framework',
                'slug' => 'framework',
                'mo_ta' => 'Tin tức về các framework phát triển web',
                'trang_thai' => true,
            ],
            [
                'ten_danh_muc' => 'Cơ sở dữ liệu',
                'slug' => 'co-so-du-lieu',
                'mo_ta' => 'Các bài viết về database, MySQL, MongoDB',
                'trang_thai' => true,
            ],
            [
                'ten_danh_muc' => 'IDE & Tools',
                'slug' => 'ide-tools',
                'mo_ta' => 'Công cụ phát triển, IDE, text editor',
                'trang_thai' => true,
            ],
        ];

        DB::table('danh_mucs')->insert($categories);
    }
}
