@extends('admin.layout')
@section('title', 'Tổng quan')

@section('content')
@php
    $totalGroups = max(1, $responseCount);$yesPercent = round(($confirmedGroups / $totalGroups) * 100);
    $maybePercent = round(($maybeGroups / $totalGroups) * 100);$noPercent = round(($declinedGroups / $totalGroups) * 100);
@endphp

<div class="admin-dashboard-wrap">
    <!-- HEADER -->
    <div class="admin-page-heading">
        <div>
            <p class="eyebrow"><span class="eyebrow-line"></span> BẢNG ĐIỀU KHIỂN QUẢN TRỊ</p>
            <h1>Lời hồi đáp <em>của mọi người</em></h1>
            <p class="admin-subtitle">Theo dõi danh sách khách mời, lời chúc và chuẩn bị chu đáo cho ngày lễ tốt nghiệp.</p>
        </div>
        <div class="admin-heading-actions">
            <a class="button button-outline" href="{{ route('admin.settings') }}#khach-moi">Tạo link mời riêng <span>↗</span></a>
            <a class="button button-outline" href="{{ route('invitation.show') }}" target="_blank" rel="noopener">
                Xem thiệp trực tiếp <span>↗</span>
            </a>
            <a class="button button-primary" href="{{ route('admin.settings') }}">
                Chỉnh sửa thiệp <span>✎</span>
            </a>
        </div>
    </div>

    <!-- THẺ THỐNG KÊ (KPI CARDS) -->
    <div class="stats-grid">
        <article class="stat-card stat-card-featured">
            <div class="stat-card-top">
                <span class="stat-label">TỔNG KHÁCH SẼ ĐẾN</span>
                <span class="stat-icon">✦</span>
            </div>
            <strong>{{ number_format($confirmedPeople) }}</strong>
            <div class="stat-foot">
                <span class="stat-badge-gold">{{ number_format($confirmedGroups) }} nhóm đồng ý</span>
                <span class="stat-caption">({{ $yesPercent }}% phản hồi)</span>
            </div>
        </article>

        <article class="stat-card">
            <div class="stat-card-top">
                <span class="stat-label">TỔNG LỜI HỒI ĐÁP</span>
                <span class="stat-icon stat-icon-soft">♡</span>
            </div>
            <strong>{{ number_format($responseCount) }}</strong>
            <div class="stat-foot">
                <span class="stat-caption">Lượt gửi xác nhận từ khách</span>
            </div>
        </article>

        <article class="stat-card">
            <div class="stat-card-top">
                <span class="stat-label">CHƯA CHẮC CHẮN</span>
                <span class="stat-icon stat-icon-soft">◷</span>
            </div>
            <strong>{{ number_format($maybeGroups) }}</strong>
            <div class="stat-foot">
                <span class="stat-caption">Chiếm {{ $maybePercent }}% · Sẽ báo lại sau</span>
            </div>
        </article>

        <article class="stat-card">
            <div class="stat-card-top">
                <span class="stat-label">TIẾC LÀ VẮNG MẶT</span>
                <span class="stat-icon stat-icon-soft">✕</span>
            </div>
            <strong>{{ number_format($declinedGroups) }}</strong>
            <div class="stat-foot">
                <span class="stat-caption">Chiếm {{ $noPercent }}% · Gửi lời chúc từ xa</span>
            </div>
        </article>
    </div>

    <!-- THANH TỶ LỆ TRỰC QUAN -->
    @if($responseCount > 0)
    <div class="ratio-bar-card">
        <div class="ratio-bar-header">
            <span>Tỷ lệ phản hồi tham dự</span>
            <div class="ratio-legends">
                <span><i class="dot dot-yes"></i> Tham dự ({{ $yesPercent }}%)</span>
                <span><i class="dot dot-maybe"></i> Cân nhắc ({{ $maybePercent }}%)</span>
                <span><i class="dot dot-no"></i> Vắng mặt ({{ $noPercent }}%)</span>
            </div>
        </div>
        <div class="ratio-track">
            <div class="ratio-fill fill-yes" style="width: {{ $yesPercent }}%"></div>
            <div class="ratio-fill fill-maybe" style="width: {{ $maybePercent }}%"></div>
            <div class="ratio-fill fill-no" style="width: {{ $noPercent }}%"></div>
        </div>
    </div>
    @endif

    <!-- BẢNG DANH SÁCH KHÁCH MỜI -->
    <section class="admin-panel response-panel">
        <div class="panel-heading">
            <div>
                <span class="calendar-label">DANH SÁCH KHÁCH MỜI</span>
                <h2>Phản hồi mới nhất</h2>
            </div>
            <a class="button button-outline button-small" href="{{ route('admin.export', request()->query()) }}">
                <span>↓</span> Xuất file Excel / CSV
            </a>
        </div>

        <form method="get" class="filter-bar">
            <label class="search-field">
                <span class="search-icon">⌕</span>
                <input name="search" value="{{ request('search') }}" placeholder="Tìm tên khách mời, số điện thoại hoặc nội dung lời chúc…">
            </label>
            <select name="attendance" class="filter-select" aria-label="Lọc theo phản hồi">
                <option value="">Tất cả trạng thái</option>
                <option value="yes" @selected(request('attendance') === 'yes')>✓ Sẽ tham dự</option>
                <option value="maybe" @selected(request('attendance') === 'maybe')>◷ Chưa chắc chắn</option>
                <option value="no" @selected(request('attendance') === 'no')>✕ Không thể đến</option>
            </select>
            <button class="button button-dark button-small" type="submit">Áp dụng lọc</button>
            @if(request()->hasAny(['search', 'attendance']))
                <a class="clear-filter" href="{{ route('admin.dashboard') }}">Đặt lại</a>
            @endif
        </form>

        <div class="table-scroll">
            <table class="response-table">
                <thead>
                    <tr>
                        <th>KHÁCH MỜI</th>
                        <th>TRẠNG THÁI</th>
                        <th>SỐ LƯỢNG</th>
                        <th>LỜI CHÚC GỬI TẶNG</th>
                        <th>THỜI GIAN</th>
                        <th class="text-right">THAO TÁC</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rsvps as $rsvp)
                        @php
                            $initial = mb_strtoupper(mb_substr(trim($rsvp->guest_name), 0, 1));
                        @endphp
                        <tr>
                            <td>
                                <div class="guest-cell">
                                    <span class="guest-avatar avatar-{{ $rsvp->attendance }}">{{ $initial }}</span>
                                    <div>
                                        <b>{{ $rsvp->guest_name }}</b>
                                        <small>{{ $rsvp->phone ?: 'Không để lại SĐT' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="status-pill status-{{ $rsvp->attendance }}">
                                    <i class="status-dot"></i>
                                    {{ ['yes' => 'Sẽ tham dự', 'no' => 'Không thể đến', 'maybe' => 'Chưa chắc chắn'][$rsvp->attendance] }}
                                </span>
                            </td>
                            <td>
                                @if($rsvp->attendance === 'yes')
                                    <span class="party-badge">{{ $rsvp->party_size }} người</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="message-cell">
                                @if($rsvp->message)
                                    <p class="guest-quote">“{{ $rsvp->message }}”</p>
                                @else
                                    <span class="text-muted">Chưa có lời nhắn</span>
                                @endif
                            </td>
                            <td class="time-cell">
                                <span>{{ $rsvp->created_at->format('d/m/Y') }}</span>
                                <small>{{ $rsvp->created_at->format('H:i') }}</small>
                            </td>
                            <td class="text-right">
                                <form action="{{ route('admin.rsvps.delete', $rsvp) }}" method="post" onsubmit="return confirm('Bạn có chắc muốn xóa phản hồi của {{ addslashes($rsvp->guest_name) }}?')">
                                    @csrf
                                    @method('delete')
                                    <button class="icon-delete" type="submit" aria-label="Xóa phản hồi" title="Xóa phản hồi">
                                        🗑
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="table-empty">
                                <div class="empty-state-box">
                                    <span class="empty-star">✦</span>
                                    <p>Chưa có dữ liệu phản hồi nào phù hợp.</p>
                                    <small>Hãy chia sẻ đường dẫn thiệp mời để bắt đầu nhận lời chúc từ bạn bè nhé!</small>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($rsvps->hasPages())
            <div class="pagination-wrap">{{ $rsvps->links() }}</div>
        @endif
    </section>

    <!-- FOOTER LINK THIỆP -->
    <div class="admin-footer-note">
        <div class="public-link-box">
            <span class="link-badge">✦ THIỆP CÔNG KHAI</span>
            <a href="{{ route('invitation.show') }}" target="_blank" rel="noopener" id="public-invite-url">{{ route('invitation.show') }}</a>
        </div>
        <button type="button" class="button button-outline button-small" onclick="navigator.clipboard.writeText('{{ route('invitation.show') }}'); this.textContent='✓ Đã sao chép link'; setTimeout(()=>this.textContent='Sao chép liên kết', 2500);">
            Sao chép liên kết
        </button>
    </div>

</div>
@endsection
