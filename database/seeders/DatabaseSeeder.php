<?php

namespace Database\Seeders;

use App\Models\EventPhoto;
use App\Models\EventSchedule;
use App\Models\GraduationEvent;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@totnghiep.local')],
            ['name' => 'Quản trị viên', 'password' => Hash::make(env('ADMIN_PASSWORD', 'TotNghiep@2027'))],
        );

        GraduationEvent::firstOrCreate(['id' => 1], [
            'graduate_name' => 'Nguyễn Ngọc Bảo Tiên',
            'degree_title' => 'Tân cử nhân',
            'major' => null,
            'school_name' => 'Đại học Tôn Đức Thắng',
            'event_date' => '2026-10-17',
            'event_time' => '16:30',
            'venue' => 'Đại học Tôn Đức Thắng',
            'address' => '19 Nguyễn Hữu Thọ, Phường Tân Hưng, TP. Hồ Chí Minh',
            'greeting' => 'Trân trọng thân mời bạn đến dự lễ tốt nghiệp và cùng chia sẻ niềm vui trong cột mốc đáng nhớ này.',
        ]);

        foreach ([
            ['starts_at' => '2026-10-17 16:00:00', 'title' => 'Đón khách & chụp ảnh', 'description' => 'Mình sẽ có mặt sớm để đón bạn và cùng lưu lại vài tấm hình.', 'venue' => 'Sảnh chính', 'sort_order' => 1],
            ['starts_at' => '2026-10-17 16:30:00', 'title' => 'Bắt đầu buổi lễ', 'description' => 'Cùng chứng kiến khoảnh khắc nhận bằng tốt nghiệp.', 'venue' => 'Hội trường', 'sort_order' => 2],
            ['starts_at' => '2026-10-17 18:00:00', 'title' => 'Gửi lời chúc & chụp ảnh', 'description' => 'Chụp hình kỷ niệm sau buổi lễ.', 'venue' => 'Khuôn viên trường', 'sort_order' => 3],
        ] as $schedule) {
            EventSchedule::firstOrCreate(['title' => $schedule['title']], $schedule);
        }

        foreach ([
            ['image_path' => 'images/graduate-portrait.jpg', 'caption' => 'Một ngày đáng nhớ', 'sort_order' => 1],
            ['image_path' => 'images/campus.jpg', 'caption' => 'Nơi bắt đầu hành trình mới', 'sort_order' => 2],
            ['image_path' => 'images/cap-and-gown.jpg', 'caption' => 'Những năm tháng không quên', 'sort_order' => 3],
        ] as $photo) {
            EventPhoto::firstOrCreate(['image_path' => $photo['image_path']], $photo);
        }
    }
}
