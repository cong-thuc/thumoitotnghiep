@extends('admin.layout')
@section('title', 'Nội dung thiệp')
@section('content')
<div class="admin-page-heading"><div><p class="eyebrow"><span class="eyebrow-line"></span> THIỆP MỜI CỦA BẠN</p><h1>Chỉnh sửa <em>nội dung</em></h1><p class="admin-subtitle">Các thay đổi sẽ hiển thị ngay trên thiệp công khai.</p></div><a class="text-button" href="{{ route('invitation.show') }}" target="_blank" rel="noopener">Xem trước ↗</a></div>

<section class="admin-panel personal-invite-panel settings-invite-panel" id="khach-moi" data-invite-generator data-invitation-url="{{ route('invitation.show') }}">
    <div>
        <span class="calendar-label">THIỆP CÁ NHÂN HÓA</span>
        <h2>Tên khách mời trong thiệp</h2>
        <p>Lưu tên để tạo link riêng. Tên sẽ hiện trên màn hình bìa, dòng “Gửi đến” và được điền sẵn trong form RSVP.</p>
    </div>
    <form class="personal-invite-controls" action="{{ route('admin.invitees.store') }}" method="post">
        @csrf
        <label for="invitee-name">Tên người / gia đình được mời</label>
        <input id="invitee-name" name="invitee_name" type="text" maxlength="100" placeholder="Ví dụ: Minh Anh hoặc Gia đình cô Lan" value="{{ old('invitee_name') }}" data-invitee-name required>
        <div class="personal-invite-link" data-invitee-link-row hidden>
            <input type="url" readonly aria-label="Liên kết thiệp cá nhân hóa" data-invitee-link>
            <button type="button" class="button button-outline button-small" data-copy-invitee-link>Sao chép link</button>
        </div>
        <button type="submit" class="button button-primary button-small personal-invite-submit">Lưu tên &amp; tạo link mời <span>↗</span></button>
    </form>
</section>

<section class="admin-panel guest-invite-list" aria-labelledby="guest-invite-list-title">
    <div class="guest-invite-list-heading">
        <div><span class="calendar-label">THIỆP ĐÃ CÁ NHÂN HÓA</span><h2 id="guest-invite-list-title">Danh sách khách mời đã tạo</h2></div>
        <span class="guest-invite-count">{{ $invitees->count() }} khách mời</span>
    </div>
    @if($invitees->isEmpty())
        <p class="guest-invite-empty">Chưa có tên khách mời nào. Nhập tên ở phía trên để tạo link thiệp riêng.</p>
    @else
        <div class="guest-invite-items">
            @foreach($invitees as $invitee)
                @php($inviteUrl = route('invitation.show', ['to' => $invitee->invitee_name]))
                <article class="guest-invite-item" data-guest-invite-row>
                    <div class="guest-invite-person"><span class="guest-invite-monogram">{{ mb_substr($invitee->invitee_name, 0, 1) }}</span><div><h3>{{ $invitee->invitee_name }}</h3><small>Đã tạo {{ $invitee->created_at->format('d/m/Y H:i') }}</small></div></div>
                    <div class="guest-invite-actions">
                        <input type="url" value="{{ $inviteUrl }}" readonly aria-label="Link thiệp dành cho {{ $invitee->invitee_name }}" data-guest-invite-url>
                        <button type="button" class="button button-primary button-small" data-copy-guest-invite> Sao chép link </button>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>

<form class="admin-panel settings-form" action="{{ route('admin.settings.update') }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('put')

    <div class="panel-heading">
        <div><span class="calendar-label">HỒ SƠ TÂN KỸ SƯ</span><h2>Thông tin người tốt nghiệp</h2></div>
        <span class="required-note">* Bắt buộc</span>
    </div>
    <div class="form-grid">
        <div class="field-group"><label for="graduate_name">Họ và tên <i>*</i></label><input id="graduate_name" name="graduate_name" value="{{ old('graduate_name', $event->graduate_name) }}" maxlength="120" required></div>
        <div class="field-group"><label for="degree_title">Danh hiệu / học vị <i>*</i></label><input id="degree_title" name="degree_title" value="{{ old('degree_title', $event->degree_title) }}" maxlength="120" required></div>
        <div class="field-group"><label for="major">Ngành học</label><input id="major" name="major" value="{{ old('major', $event->major) }}" maxlength="160" placeholder="Ví dụ: Công nghệ thông tin"></div>
        <div class="field-group"><label for="school_name">Trường đào tạo</label><input id="school_name" name="school_name" value="{{ old('school_name', $event->school_name) }}" maxlength="180" placeholder="Tên trường đại học / cao đẳng"></div>
        <div class="field-group field-span"><label for="cover">Ảnh chân dung / ảnh bìa <small>JPG, PNG hoặc WebP · tối đa 5 MB</small></label><div class="cover-upload-row"><div class="cover-preview"><img src="{{ $event->cover_image ? asset($event->cover_image) : asset('images/graduate-portrait.jpg') }}" alt="Ảnh chân dung hiện tại"></div><div><input id="cover" name="cover" type="file" accept="image/jpeg,image/png,image/webp"><small>Thay tại đây để cập nhật ảnh ở màn hình mở thiệp, ảnh hero và khung thư cảm ơn.</small></div></div></div>
        <div class="field-group field-span"><label for="campus">Ảnh trường / ảnh địa điểm <small>JPG, PNG hoặc WebP · tối đa 5 MB</small></label><div class="cover-upload-row"><div class="cover-preview campus-preview"><img src="{{ $event->campus_image ? asset($event->campus_image) : asset('images/campus.jpg') }}" alt="Ảnh trường hiện tại"></div><div><input id="campus" name="campus" type="file" accept="image/jpeg,image/png,image/webp"><small>Ảnh này dùng ở banner địa điểm, dải phim khi chưa có ảnh thư viện và ảnh nền cuối thiệp.</small></div></div></div>
        <div class="field-group field-span"><label for="admin_login">Ảnh trang đăng nhập admin <small>JPG, PNG hoặc WebP · tối đa 5 MB</small></label><div class="cover-upload-row"><div class="cover-preview"><img src="{{ asset($event->admin_login_image ?: ($event->cover_image ?: 'images/graduate-portrait.jpg')) }}" alt="Ảnh trang đăng nhập admin hiện tại"></div><div><input id="admin_login" name="admin_login" type="file" accept="image/jpeg,image/png,image/webp"><small>Ảnh này hiển thị trong khung Polaroid bên trái trang đăng nhập quản trị. Nếu chưa chọn ảnh riêng, hệ thống dùng ảnh chân dung / ảnh bìa.</small></div></div></div>
    </div>

    <div class="panel-heading settings-subheading">
        <div><span class="calendar-label">THÔNG TIN BUỔI LỄ</span><h2>Thời gian và địa điểm</h2></div>
    </div>
    <div class="form-grid">
        <div class="field-group"><label for="event_date">Ngày tổ chức <i>*</i></label><input id="event_date" name="event_date" type="date" value="{{ old('event_date', $event->event_date?->format('Y-m-d')) }}" required></div>
        <div class="field-group"><label for="event_time">Giờ bắt đầu <i>*</i></label><input id="event_time" name="event_time" type="time" value="{{ old('event_time', $event->event_time) }}" required></div>
        <div class="field-group"><label for="venue">Tên địa điểm tổ chức <i>*</i></label><input id="venue" name="venue" value="{{ old('venue', $event->venue) }}" maxlength="180" required></div>
        <div class="field-group"><label for="address">Địa chỉ đầy đủ <i>*</i></label><input id="address" name="address" value="{{ old('address', $event->address) }}" maxlength="500" required><small>Địa chỉ này sẽ được gắn với nút chỉ đường trên thiệp.</small></div>
        <div class="field-group field-span"><label for="greeting">Lời nhắn gửi khách mời <i>*</i></label><textarea id="greeting" name="greeting" rows="4" maxlength="1200" required>{{ old('greeting', $event->greeting) }}</textarea></div>
    </div>

    <div class="form-actions"><a class="button button-outline" href="{{ route('invitation.show') }}" target="_blank" rel="noopener">Mở thiệp hiện tại</a><button class="button button-primary" type="submit">Lưu thay đổi <span>↗</span></button></div>
</form>
@endsection
