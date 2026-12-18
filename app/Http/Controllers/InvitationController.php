<?php

namespace App\Http\Controllers;

use App\Models\EventPhoto;
use App\Models\GraduationEvent;
use App\Models\Rsvp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvitationController extends Controller
{
    public function show(): View
    {
        $event = GraduationEvent::first();
        abort_unless($event, 503, 'Thiệp chưa được khởi tạo. Hãy chạy php artisan db:seed.');
        $recipient = request()->query('to');
        $inviteeName = is_string($recipient) ? mb_substr(trim($recipient), 0, 100) : '';

        return view('invitation.show', [
            'event' => $event,
            'inviteeName' => $inviteeName,
            'photos' => EventPhoto::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function rsvp(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'guest_name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+().\s-]{6,30}$/'],
            'attendance' => ['required', Rule::in(['yes', 'no', 'maybe'])],
            'party_size' => [Rule::requiredIf($request->input('attendance') === 'yes'), 'nullable', 'integer', 'min:1', 'max:10'],
            'message' => ['nullable', 'string', 'max:600'],
        ], [
            'guest_name.required' => 'Bạn cho mình xin tên để ghi nhận phản hồi nhé.',
            'attendance.required' => 'Vui lòng chọn tình trạng tham dự.',
            'party_size.required' => 'Vui lòng cho biết số người sẽ đến.',
            'party_size.max' => 'Mỗi phản hồi có thể đăng ký tối đa 10 người.',
        ]);

        $data['phone'] = $data['phone'] ?? null;
        $data['party_size'] = $data['attendance'] === 'yes' ? (int) $data['party_size'] : 0;
        $existing = filled($data['phone']) ? Rsvp::where('phone', $data['phone'])->first() : null;

        if ($existing) {
            $existing->update($data);
        } else {
            Rsvp::create($data);
        }

        $recipient = $request->query('to');
        $inviteeParams = is_string($recipient) && trim($recipient) !== ''
            ? ['to' => mb_substr(trim($recipient), 0, 100)]
            : [];

        return redirect()->to(route('invitation.show', $inviteeParams) . '#xac-nhan')
            ->with('rsvp_success', 'Cảm ơn bạn đã phản hồi. Mình đã ghi nhận thông tin!');
    }
}
