<?php

namespace App\Http\Controllers;

use App\Models\EventPhoto;
use App\Models\EventSchedule;
use App\Models\GuestInvitation;
use App\Models\GraduationEvent;
use App\Models\Rsvp;
use Illuminate\Http\UploadedFile;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    public function dashboard(Request $request): View
    {
        $query = Rsvp::query()->latest();
        $this->filterRsvps($query, $request);

        return view('admin.dashboard', [
            'event' => GraduationEvent::first(),
            'rsvps' => $query->paginate(12)->withQueryString(),
            'confirmedPeople' => Rsvp::where('attendance', 'yes')->sum('party_size'),
            'confirmedGroups' => Rsvp::where('attendance', 'yes')->count(),
            'declinedGroups' => Rsvp::where('attendance', 'no')->count(),
            'maybeGroups' => Rsvp::where('attendance', 'maybe')->count(),
            'responseCount' => Rsvp::count(),
        ]);
    }

    private function filterRsvps(Builder $query, Request $request): void
    {
        if (in_array($request->query('attendance'), ['yes', 'no', 'maybe'], true)) {
            $query->where('attendance', $request->query('attendance'));
        }

        if ($search = trim((string) $request->query('search'))) {
            $query->where(fn (Builder $builder) => $builder
                ->where('guest_name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('message', 'like', "%{$search}%"));
        }
    }

    public function export(Request $request): StreamedResponse
    {
        $query = Rsvp::query()->latest();
        $this->filterRsvps($query, $request);

        return response()->streamDownload(function () use ($query): void {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Tên khách', 'Số điện thoại', 'Phản hồi', 'Số người', 'Lời nhắn', 'Thời gian'], ';');
            $query->orderByDesc('created_at')->chunk(300, function ($rows) use ($output): void {
                foreach ($rows as $row) {
                    fputcsv($output, [
                        $row->guest_name, $row->phone,
                        ['yes' => 'Sẽ tham dự', 'no' => 'Không thể đến', 'maybe' => 'Chưa chắc'][$row->attendance] ?? $row->attendance,
                        $row->party_size, $row->message, $row->created_at?->format('d/m/Y H:i'),
                    ], ';');
                }
            });
            fclose($output);
        }, 'phan-hoi-tot-nghiep.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function editSettings(): View
    {
        return view('admin.settings', [
            'event' => GraduationEvent::first(),
            'invitees' => GuestInvitation::query()->latest()->get(),
        ]);
    }

    public function storeInvitee(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'invitee_name' => ['required', 'string', 'max:100'],
        ]);

        GuestInvitation::create($data);

        return redirect()->to(route('admin.settings') . '#khach-moi')
            ->with('status', 'Đã lưu tên khách mời và tạo link mời riêng.');
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'graduate_name' => ['required', 'string', 'max:120'],
            'degree_title' => ['required', 'string', 'max:120'],
            'major' => ['nullable', 'string', 'max:160'],
            'school_name' => ['nullable', 'string', 'max:180'],
            'event_date' => ['required', 'date'],
            'event_time' => ['required', 'date_format:H:i'],
            'venue' => ['required', 'string', 'max:180'],
            'address' => ['required', 'string', 'max:500'],
            'greeting' => ['required', 'string', 'max:1200'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'campus' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'admin_login' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $event = GraduationEvent::firstOrFail();
        unset($data['cover']);
        unset($data['campus']);
        unset($data['admin_login']);

        if ($request->hasFile('cover')) {
            $data['cover_image'] = $this->replaceUploadedImage($request->file('cover'), 'cover', $event->cover_image);
        }

        if ($request->hasFile('campus')) {
            $data['campus_image'] = $this->replaceUploadedImage($request->file('campus'), 'campus', $event->campus_image);
        }

        if ($request->hasFile('admin_login')) {
            $data['admin_login_image'] = $this->replaceUploadedImage($request->file('admin_login'), 'admin-login', $event->admin_login_image);
        }

        $event->update($data);
        return back()->with('status', 'Đã lưu nội dung thiệp.');
    }

    private function replaceUploadedImage(UploadedFile $image, string $prefix, ?string $oldPath): string
    {
        File::ensureDirectoryExists(public_path('uploads'));
        $filename = $prefix . '-' . bin2hex(random_bytes(8)) . '.' . $image->extension();
        $image->move(public_path('uploads'), $filename);

        if ($oldPath && str_starts_with($oldPath, 'uploads/') && File::exists(public_path($oldPath))) {
            File::delete(public_path($oldPath));
        }

        return 'uploads/' . $filename;
    }

    public function schedules(): View
    {
        return view('admin.schedules.index', ['schedules' => EventSchedule::orderBy('starts_at')->get()]);
    }

    public function storeSchedule(Request $request): RedirectResponse
    {
        EventSchedule::create($this->validateSchedule($request));
        return back()->with('status', 'Đã thêm hoạt động vào lịch trình.');
    }

    public function editSchedule(EventSchedule $schedule): View
    {
        return view('admin.schedules.edit', compact('schedule'));
    }

    public function updateSchedule(Request $request, EventSchedule $schedule): RedirectResponse
    {
        $schedule->update($this->validateSchedule($request));
        return redirect()->route('admin.schedules')->with('status', 'Đã cập nhật hoạt động.');
    }

    private function validateSchedule(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:140'],
            'description' => ['nullable', 'string', 'max:500'],
            'venue' => ['nullable', 'string', 'max:180'],
            'starts_at' => ['required', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);
    }

    public function deleteSchedule(EventSchedule $schedule): RedirectResponse
    {
        $schedule->delete();
        return back()->with('status', 'Đã xóa hoạt động khỏi lịch trình.');
    }

    public function photos(): View
    {
        return view('admin.photos', ['photos' => EventPhoto::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function storePhoto(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'caption' => ['nullable', 'string', 'max:180'],
        ]);
        File::ensureDirectoryExists(public_path('uploads'));
        $file = $request->file('image');
        $filename = 'gallery-' . uniqid('', true) . '.' . $file->extension();
        $file->move(public_path('uploads'), $filename);
        EventPhoto::create(['image_path' => 'uploads/' . $filename, 'caption' => $data['caption'] ?? null]);
        return back()->with('status', 'Đã thêm ảnh vào thư viện.');
    }

    public function updatePhoto(Request $request, EventPhoto $photo): RedirectResponse
    {
        $data = $request->validate([
            'caption' => ['nullable', 'string', 'max:180'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($request->hasFile('image')) {
            if (str_starts_with($photo->image_path, 'uploads/') && File::exists(public_path($photo->image_path))) {
                File::delete(public_path($photo->image_path));
            }
            File::ensureDirectoryExists(public_path('uploads'));
            $file = $request->file('image');
            $filename = 'gallery-' . uniqid('', true) . '.' . $file->extension();
            $file->move(public_path('uploads'), $filename);
            $data['image_path'] = 'uploads/' . $filename;
        }

        $photo->update($data);
        return back()->with('status', 'Đã cập nhật ảnh trong thư viện.');
    }

    public function deletePhoto(EventPhoto $photo): RedirectResponse
    {
        if (str_starts_with($photo->image_path, 'uploads/') && File::exists(public_path($photo->image_path))) {
            File::delete(public_path($photo->image_path));
        }
        $photo->delete();
        return back()->with('status', 'Đã xóa ảnh.');
    }

    public function deleteRsvp(Rsvp $rsvp): RedirectResponse
    {
        $rsvp->delete();
        return back()->with('status', 'Đã xóa phản hồi.');
    }
}
