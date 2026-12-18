<?php

namespace Tests\Feature;

use App\Models\EventPhoto;
use App\Models\EventSchedule;
use App\Models\GuestInvitation;
use App\Models\GraduationEvent;
use App\Models\Rsvp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class InvitationWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_invitation_renders_invitation_gallery_and_rsvp_without_a_schedule_section(): void
    {
        $this->get(route('invitation.show'))
            ->assertOk()
            ->assertSee('Nguyễn Ngọc Bảo Tiên')
            ->assertSee('TÂN CỬ NHÂN')
            ->assertSee('THÂN MỜI')
            ->assertSee('<p class="formal-recipient-name">Bạn và gia đình</p>', false)
            ->assertSee('<h2 class="curtain-name" id="curtain-name">Bạn và gia đình</h2>', false)
            ->assertSee('aria-label="Nguyễn Ngọc Bảo Tiên · CTUT"', false)
            ->assertSee('<span class="ribbon-logo">CTUT</span>', false)
            ->assertSee('<span class="ribbon-name">Nguyễn Ngọc Bảo Tiên</span>', false)
            ->assertSee('class="formal-graduate-name"', false)
            ->assertSeeInOrder([
                '<p class="formal-subtitle">ĐẾN THAM DỰ LỄ TỐT NGHIỆP CỦA</p>',
                '<p class="formal-degree-title">TÂN CỬ NHÂN</p>',
                '<h2 class="formal-graduate-name">Nguyễn Ngọc Bảo Tiên</h2>',
            ], false)
            ->assertDontSee('Lịch trình')
            ->assertDontSee('Đón khách &amp; chụp ảnh', false)
            ->assertSee('href="#ngay-vui"', false)
            ->assertSee('Gửi đến')
            ->assertSee('Graduate ceremony')
            ->assertSee('CHỈ ĐƯỜNG')
            ->assertSee('17 . 10 . 2026')
            ->assertSee('Tháng Mười')
            ->assertSee('Đại học Tôn Đức Thắng')
            ->assertSee('graduate-portrait.jpg')
            ->assertSee('One journey ends')
            ->assertSee('Graduate')
            ->assertSee('Thank you!')
            ->assertSee('data-image-reveal', false)
            ->assertDontSee('người đã xác nhận tham dự')
            ->assertSee('data-countdown', false)
            ->assertSee('data-days', false)
            ->assertSee('data-hours', false)
            ->assertSee('data-minutes', false)
            ->assertSee('data-seconds', false)
            ->assertSee('data-attendance', false)
            ->assertSee('Mở thiệp mời')
            ->assertSee('data-rsvp-success="false"', false)
            ->assertSee('Cormorant+Garamond', false)
            ->assertSee('Great+Vibes', false)
            ->assertSee('Plus+Jakarta+Sans', false);
    }

    public function test_personalized_invitation_keeps_guest_name_separate_from_graduate(): void
    {
        $this->get(route('invitation.show', ['to' => 'Gia đình Minh Anh']))
            ->assertOk()
            ->assertSee('Gia đình Minh Anh')
            ->assertSee('<p class="formal-recipient-name">Gia đình Minh Anh</p>', false)
            ->assertSee('<h2 class="curtain-name" id="curtain-name">Gia đình Minh Anh</h2>', false)
            ->assertSee('Nguyễn Ngọc Bảo Tiên')
            ->assertSee('value="Gia đình Minh Anh"', false);

        $this->post(route('invitation.rsvp', ['to' => 'Gia đình Minh Anh']), [
            'guest_name' => 'Gia đình Minh Anh',
            'attendance' => 'yes',
            'party_size' => 2,
        ])->assertRedirect(route('invitation.show', ['to' => 'Gia đình Minh Anh']) . '#xac-nhan');

        $this->get(route('invitation.show', ['to' => 'Gia đình Minh Anh']))
            ->assertOk()
            ->assertSee('Gia đình Minh Anh')
            ->assertSee('data-rsvp-success="true"', false);
    }

    public function test_customer_invitation_and_admin_login_are_separate_pages(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('class="login-page"', false)
            ->assertSee('images/graduate-portrait.jpg', false)
            ->assertDontSee('class="invitation-page"', false)
            ->assertDontSee('data-attendance', false);

        $this->get(route('invitation.show'))
            ->assertOk()
            ->assertSee('class="invitation-page graduation-page"', false)
            ->assertDontSee(route('admin.login'), false)
            ->assertDontSee('QUẢN LÝ THIỆP');
    }

    public function test_guest_can_confirm_and_update_party_size_using_phone(): void
    {
        $this->post(route('invitation.rsvp'), [
            'guest_name' => 'Minh Anh',
            'phone' => '0901234567',
            'attendance' => 'yes',
            'party_size' => 3,
            'message' => 'Chúc mừng bạn!',
        ])->assertRedirect(route('invitation.show') . '#xac-nhan');

        $this->assertDatabaseHas('rsvps', ['guest_name' => 'Minh Anh', 'attendance' => 'yes', 'party_size' => 3]);
        $this->assertSame(3, (int) Rsvp::where('attendance', 'yes')->sum('party_size'));

        $this->get(route('invitation.show'))
            ->assertOk()
            ->assertSee('data-rsvp-success="true"', false)
            ->assertSee('aria-hidden="true"', false)
            ->assertSee('Cảm ơn bạn đã phản hồi. Mình đã ghi nhận thông tin!')
            ->assertSee('<div class="rsvp-confirmation"', false)
            ->assertSee('Cảm ơn bạn!')
            ->assertDontSee('name="attendance"', false);

        $this->post(route('invitation.rsvp'), [
            'guest_name' => 'Minh Anh',
            'phone' => '0901234567',
            'attendance' => 'no',
            'message' => 'Mình bận mất rồi.',
        ])->assertRedirect(route('invitation.show') . '#xac-nhan');

        $this->assertDatabaseCount('rsvps', 1);
        $this->assertDatabaseHas('rsvps', ['guest_name' => 'Minh Anh', 'attendance' => 'no', 'party_size' => 0]);
        $this->assertSame(0, (int) Rsvp::where('attendance', 'yes')->sum('party_size'));
    }

    public function test_yes_reply_requires_a_party_size(): void
    {
        $this->from('/#xac-nhan')->post(route('invitation.rsvp'), [
            'guest_name' => 'Lan',
            'attendance' => 'yes',
        ])->assertSessionHasErrors('party_size');

        $this->assertDatabaseCount('rsvps', 0);
    }

    public function test_admin_can_manage_invitation_schedule_photos_and_responses(): void
    {
        $admin = User::where('email', env('ADMIN_EMAIL', 'admin@totnghiep.local'))->firstOrFail();
        $this->actingAs($admin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('TỔNG KHÁCH SẼ ĐẾN')
            ->assertSee('Tạo link mời riêng')
            ->assertSee(route('admin.settings') . '#khach-moi', false)
            ->assertSee('Cormorant+Garamond', false)
            ->assertSee('Plus+Jakarta+Sans', false);
        $this->get(route('admin.settings'))
            ->assertOk()
            ->assertSee('Thông tin người tốt nghiệp')
            ->assertSee('school_name', false)
            ->assertSee('Tên khách mời trong thiệp')
            ->assertSee('Danh sách khách mời đã tạo')
            ->assertSee('data-invite-generator', false)
            ->assertSee('data-invitee-name', false)
            ->assertSee('name="invitee_name"', false)
            ->assertSee('name="campus"', false)
            ->assertSee('Ảnh trang đăng nhập admin')
            ->assertSee('name="admin_login"', false)
            ->assertSee('Ảnh trường / ảnh địa điểm')
            ->assertSee('Cormorant+Garamond', false);
        $this->get(route('admin.export'))->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $this->put(route('admin.settings.update'), [
            'graduate_name' => 'Lê Hải Anh',
            'degree_title' => 'Tân cử nhân',
            'major' => 'Thiết kế',
            'school_name' => 'Trường Đại học Hoa Sen',
            'event_date' => '2027-06-12',
            'event_time' => '09:15',
            'venue' => 'Hội trường A',
            'address' => '123 Đường Hoa, TP. Hồ Chí Minh',
            'greeting' => 'Mời bạn đến chung vui nhé.',
        ])->assertSessionHas('status');
        $this->assertDatabaseHas('graduation_events', ['graduate_name' => 'Lê Hải Anh', 'school_name' => 'Trường Đại học Hoa Sen', 'event_time' => '09:15']);

        $this->post(route('admin.schedules.store'), [
            'title' => 'Tiệc thân mật', 'starts_at' => '2027-06-12T11:00', 'venue' => 'Sảnh phụ',
        ])->assertSessionHas('status');
        $schedule = EventSchedule::where('title', 'Tiệc thân mật')->firstOrFail();
        $this->put(route('admin.schedules.update', $schedule), [
            'title' => 'Chụp ảnh tập thể', 'starts_at' => '2027-06-12T11:30', 'venue' => 'Sân trường',
        ])->assertRedirect(route('admin.schedules'));
        $this->assertDatabaseHas('event_schedules', ['id' => $schedule->id, 'title' => 'Chụp ảnh tập thể']);
        $this->delete(route('admin.schedules.delete', $schedule))->assertSessionHas('status');
        $this->assertDatabaseMissing('event_schedules', ['id' => $schedule->id]);

        $photo = EventPhoto::firstOrFail();
        $this->put(route('admin.photos.update', $photo), ['caption' => 'Ảnh đã chỉnh sửa'])->assertSessionHas('status');
        $this->assertDatabaseHas('event_photos', ['id' => $photo->id, 'caption' => 'Ảnh đã chỉnh sửa']);

        $this->post(route('invitation.rsvp'), [
            'guest_name' => 'Bảo Ngọc', 'attendance' => 'yes', 'party_size' => 2,
        ])->assertRedirect(route('invitation.show') . '#xac-nhan');
        $rsvp = Rsvp::firstOrFail();
        $this->get(route('admin.dashboard'))->assertSee('Bảo Ngọc')->assertSee('2 người');
        $this->delete(route('admin.rsvps.delete', $rsvp))->assertSessionHas('status');
        $this->assertDatabaseMissing('rsvps', ['id' => $rsvp->id]);
    }

    public function test_admin_can_save_guest_names_and_open_their_personal_invitation_links(): void
    {
        $admin = User::where('email', env('ADMIN_EMAIL', 'admin@totnghiep.local'))->firstOrFail();
        $this->actingAs($admin);

        $this->post(route('admin.invitees.store'), ['invitee_name' => 'Gia đình Minh Anh'])
            ->assertRedirect(route('admin.settings') . '#khach-moi')
            ->assertSessionHas('status', 'Đã lưu tên khách mời và tạo link mời riêng.');

        $invitee = GuestInvitation::where('invitee_name', 'Gia đình Minh Anh')->firstOrFail();
        $this->assertDatabaseHas('guest_invitations', ['id' => $invitee->id, 'invitee_name' => 'Gia đình Minh Anh']);

        $this->get(route('admin.settings'))
            ->assertOk()
            ->assertSee('Danh sách khách mời đã tạo')
            ->assertSee('Gia đình Minh Anh')
            ->assertSee(route('invitation.show', ['to' => 'Gia đình Minh Anh']), false)
            ->assertSee('data-copy-guest-invite', false)
            ->assertSee('data-guest-invite-url', false);

        $this->get(route('invitation.show', ['to' => 'Gia đình Minh Anh']))
            ->assertOk()
            ->assertSee('<p class="formal-recipient-name">Gia đình Minh Anh</p>', false);
    }

    public function test_admin_login_rejects_wrong_password_and_accepts_seeded_account(): void
    {
        $this->post(route('admin.login.submit'), [
            'email' => env('ADMIN_EMAIL', 'admin@totnghiep.local'), 'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post(route('admin.login.submit'), [
            'email' => env('ADMIN_EMAIL', 'admin@totnghiep.local'), 'password' => env('ADMIN_PASSWORD', 'TotNghiep@2027'),
        ])->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_admin_can_replace_a_gallery_image(): void
    {
        $admin = User::where('email', env('ADMIN_EMAIL', 'admin@totnghiep.local'))->firstOrFail();
        $photo = EventPhoto::firstOrFail();
        $photoId = $photo->id;
        $uploadedPath = null;

        try {
            $this->actingAs($admin)->put(route('admin.photos.update', $photo), [
                'caption' => 'Ảnh đã thay',
                'image' => UploadedFile::fake()->createWithContent(
                    'replacement.jpg',
                    file_get_contents(public_path('images/graduate-portrait.jpg')),
                ),
            ])->assertSessionHas('status');

            $photo = EventPhoto::findOrFail($photoId);
            $uploadedPath = $photo->image_path;
            $this->assertStringStartsWith('uploads/gallery-', $uploadedPath);
            $this->assertFileExists(public_path($uploadedPath));
            $this->assertSame('Ảnh đã thay', $photo->caption);
        } finally {
            if ($uploadedPath && File::exists(public_path($uploadedPath))) {
                File::delete(public_path($uploadedPath));
            }
        }
    }

    public function test_admin_can_replace_cover_campus_and_admin_login_images(): void
    {
        $admin = User::where('email', env('ADMIN_EMAIL', 'admin@totnghiep.local'))->firstOrFail();
        $event = GraduationEvent::firstOrFail();
        $createdPaths = [];

        try {
            $this->actingAs($admin)->put(route('admin.settings.update'), [
                'graduate_name' => $event->graduate_name,
                'degree_title' => $event->degree_title,
                'major' => $event->major,
                'school_name' => $event->school_name,
                'event_date' => $event->event_date->format('Y-m-d'),
                'event_time' => $event->event_time,
                'venue' => $event->venue,
                'address' => $event->address,
                'greeting' => $event->greeting,
                'cover' => UploadedFile::fake()->createWithContent(
                    'new-cover.jpg',
                    file_get_contents(public_path('images/graduate-portrait.jpg')),
                ),
                'campus' => UploadedFile::fake()->createWithContent(
                    'new-campus.jpg',
                    file_get_contents(public_path('images/campus.jpg')),
                ),
                'admin_login' => UploadedFile::fake()->createWithContent(
                    'new-admin-login.jpg',
                    file_get_contents(public_path('images/graduate-portrait.jpg')),
                ),
            ])->assertSessionHas('status');

            $event->refresh();
            $createdPaths = [$event->cover_image, $event->campus_image, $event->admin_login_image];
            $this->assertStringStartsWith('uploads/cover-', $event->cover_image);
            $this->assertStringStartsWith('uploads/campus-', $event->campus_image);
            $this->assertStringStartsWith('uploads/admin-login-', $event->admin_login_image);
            $this->assertFileExists(public_path($event->cover_image));
            $this->assertFileExists(public_path($event->campus_image));
            $this->assertFileExists(public_path($event->admin_login_image));

            $this->get(route('invitation.show'))
                ->assertOk()
                ->assertSee($event->cover_image)
                ->assertSee($event->campus_image);

            auth()->logout();
            $this->get(route('admin.login'))
                ->assertOk()
                ->assertSee($event->admin_login_image);
        } finally {
            foreach ($createdPaths as $path) {
                if ($path && File::exists(public_path($path))) {
                    File::delete(public_path($path));
                }
            }
        }
    }
}
