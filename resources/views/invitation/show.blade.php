@php
    use Carbon\CarbonImmutable;
    $eventDate = CarbonImmutable::parse($event->event_date)->locale('vi');
    $eventTime = substr((string) $event->event_time, 0, 5);
    $weekdays = ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'];
    $monthNames = [
        1 => 'Tháng Một', 2 => 'Tháng Hai', 3 => 'Tháng Ba', 4 => 'Tháng Tư',
        5 => 'Tháng Năm', 6 => 'Tháng Sáu', 7 => 'Tháng Bảy', 8 => 'Tháng Tám',
        9 => 'Tháng Chín', 10 => 'Tháng Mười', 11 => 'Tháng Mười Một', 12 => 'Tháng Mười Hai',
    ];
    $calendarOffset = $eventDate->startOfMonth()->dayOfWeekIso - 1;
    $coverUrl = $event->cover_image ? asset($event->cover_image) : asset('images/graduate-portrait.jpg');
    $campusUrl = $event->campus_image ? asset($event->campus_image) : asset('images/campus.jpg');
    $mapUrl = 'https://maps.google.com/?q=' . urlencode($event->address);
    $dayOfWeekText = ['Chủ nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy'][$eventDate->dayOfWeek];
    $countdownTarget = $eventDate->format('Y-m-d') . 'T' . $eventTime . ':00+07:00';
    $skipCurtain = session()->has('rsvp_success') || $errors->any();
@endphp
<!doctype html>
<html lang="vi" class="{{ $skipCurtain ? '' : 'is-locked' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#f8f4ef">
    <meta name="description" content="Thư mời lễ tốt nghiệp của {{ $event->graduate_name }} — {{ $eventDate->format('d/m/Y') }}.">
    <meta property="og:title" content="Thư mời tốt nghiệp · {{ $event->graduate_name }}">
    <meta property="og:description" content="Một cột mốc đẹp hơn khi có bạn ở đó.">
    <meta property="og:image" content="{{ $coverUrl }}">
    <title>Thư mời tốt nghiệp · {{ $event->graduate_name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Great+Vibes&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    {{-- Nếu dùng Vite, thay 2 dòng dưới bằng: @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body class="invitation-page graduation-page" data-rsvp-success="{{ session()->has('rsvp_success') ? 'true' : 'false' }}">
    <div class="opening-curtain" id="opening-curtain" role="dialog" aria-modal="true" aria-labelledby="curtain-name" @if($skipCurtain) hidden aria-hidden="true" @else aria-hidden="false" @endif>
        <div class="curtain-bg-blur" style="background-image: url('{{ $coverUrl }}')"></div>
        <div class="curtain-panel curtain-left"></div>
        <div class="curtain-panel curtain-right"></div>
        <div class="curtain-content">
            <span class="curtain-kicker">GRADUATION INVITATION · {{ $eventDate->format('Y') }}</span>
            <div class="curtain-portrait-wrap">
                <div class="curtain-ring"></div>
                <img src="{{ $coverUrl }}" alt="{{ $event->graduate_name }}" class="curtain-portrait" fetchpriority="high">
                <span class="curtain-badge">CLASS OF '{{ $eventDate->format('y') }}</span>
            </div>
            <span class="curtain-recipient-label">THÂN MỜI</span>
            <h2 class="curtain-name" id="curtain-name">{{ $inviteeName ?: 'Bạn và gia đình' }}</h2>
            <p class="curtain-date">{{ $eventDate->format('d . m . Y') }} — {{ $dayOfWeekText }}</p>
            <button type="button" class="curtain-open-btn" id="open-invitation-btn" aria-controls="opening-curtain">
                <span class="seal-icon" aria-hidden="true">✦</span><span>Mở thiệp mời</span>
            </button>
        </div>
    </div>

    <div class="page-grain" aria-hidden="true"></div>
    <div class="scroll-progress" data-scroll-progress aria-hidden="true"></div>

    <main id="dau-trang" class="graduation-experience">
        <section class="graduation-hero" aria-label="Thư mời lễ tốt nghiệp">
            <img class="graduation-hero-photo" src="{{ $coverUrl }}" alt="Chân dung {{ $event->graduate_name }} trong lễ tốt nghiệp" fetchpriority="high">
            <div class="graduation-hero-shade"></div>

            <nav class="graduation-nav" aria-label="Điều hướng thiệp">
                <a class="graduation-brand" href="#dau-trang">✦ <span>NGÀY ĐẶC BIỆT</span></a>
                <div class="graduation-nav-links">
                    <a href="#ngay-vui">Địa điểm</a>
                    <a href="#thu-vien">Album</a>
                    <a href="#xac-nhan" class="nav-cta">Hồi đáp</a>
                </div>
            </nav>

            <div class="hero-recipient">
                <span>Gửi đến</span>
                <strong>{{ $inviteeName ?: 'Bạn và gia đình' }}</strong>
            </div>

            <div class="hero-name-ribbon" aria-label="{{ $event->graduate_name }} · CTUT">
                <span class="ribbon-logo">CTUT</span>
                <span class="ribbon-name">{{ $event->graduate_name }}</span>
            </div>

            <svg class="hero-wave hero-wave-left" viewBox="0 0 36 240" preserveAspectRatio="none" aria-hidden="true"><path d="M31 0 C8 18 8 42 31 60 C8 78 8 102 31 120 C8 138 8 162 31 180 C8 198 8 222 31 240"/></svg>
            <svg class="hero-wave hero-wave-right" viewBox="0 0 36 240" preserveAspectRatio="none" aria-hidden="true"><path d="M31 0 C8 18 8 42 31 60 C8 78 8 102 31 120 C8 138 8 162 31 180 C8 198 8 222 31 240"/></svg>

            <div class="hero-caption">
                <svg class="graduation-cap-line" viewBox="0 0 90 54" aria-hidden="true"><path d="M5 18 45 4l40 14-40 15L5 18Z M20 24v13c14 10 36 10 50 0V24 M82 20v18"/><circle cx="82" cy="41" r="3"/></svg>
                <p>Graduate ceremony</p>
                <time datetime="{{ $eventDate->format('Y-m-d') }}">{{ $eventDate->format('d . m . Y') }} <span>·</span> {{ $eventTime }}</time>
            </div>

            <a class="hero-scroll-cue" href="#khoanh-khac">KÉO XUỐNG <span>↓</span></a>
        </section>

        <section class="opening-gallery section-wrap" id="khoanh-khac" aria-labelledby="opening-gallery-title">
            <div class="editorial-heading" data-reveal>
                <span class="section-kicker">MỘT CHẶNG ĐƯỜNG ĐÁNG NHỚ</span>
                <h2 id="opening-gallery-title">Những ngày <em>đẹp nhất</em></h2>
            </div>
            <div class="polaroid-pair">
                @for($index = 0; $index < 2; $index++)
                    @php
                        $photo = $photos->get($index);
                        $polaroidUrl = $photo ? asset($photo->image_path) : ($index === 0 ? $coverUrl : $campusUrl);
                        $polaroidCaption = $photo?->caption ?: ($index === 0 ? 'Một ngày đáng nhớ' : 'Nơi bắt đầu hành trình mới');
                    @endphp
                    <button class="opening-polaroid opening-polaroid-{{ $index + 1 }}" type="button" data-image-reveal data-lightbox="{{ $polaroidUrl }}" data-lightbox-caption="{{ $polaroidCaption }}" aria-label="Mở ảnh {{ $polaroidCaption }}">
                        <div class="polaroid-img-wrap">
                            <img src="{{ $polaroidUrl }}" alt="{{ $polaroidCaption }}" loading="lazy">
                        </div>
                        <span>{{ $polaroidCaption }}</span>
                    </button>
                @endfor
                <span class="polaroid-cap-sticker" aria-hidden="true">
                    <svg viewBox="0 0 80 52"><path d="M3 18 40 4l37 14-37 14L3 18Zm12 8v13c13 9 37 9 50 0V26M73 20v17"/></svg>
                    <i>✦</i>
                </span>
            </div>
        </section>

        <section class="formal-invitation section-wrap" aria-labelledby="formal-title">
            <div class="formal-card graduation-formal-card" data-reveal>
                <div class="formal-corner top-left" aria-hidden="true"></div>
                <div class="formal-corner top-right" aria-hidden="true"></div>
                <div class="formal-corner bottom-left" aria-hidden="true"></div>
                <div class="formal-corner bottom-right" aria-hidden="true"></div>
                <span class="formal-kicker" id="formal-title">THÂN MỜI</span>
                <p class="formal-recipient-name">{{ $inviteeName ?: 'Bạn và gia đình' }}</p>
                <span class="formal-ornament" aria-hidden="true">✦</span>
                <div class="formal-rule"></div>
                <p class="formal-subtitle">ĐẾN THAM DỰ LỄ TỐT NGHIỆP CỦA</p>
                <p class="formal-degree-title">{{ mb_strtoupper($event->degree_title) }}</p>
                <h2 class="formal-graduate-name">{{ $event->graduate_name }}</h2>
                @if($event->major)<p class="formal-major">{{ mb_strtoupper($event->major) }}</p>@endif
                <p class="formal-time">VÀO LÚC {{ $eventTime }}, {{ mb_strtoupper($dayOfWeekText) }}</p>
                <div class="invitation-date-line">
                    <span>THÁNG {{ $eventDate->format('m') }}</span>
                    <b>{{ $eventDate->format('d') }}</b>
                    <span>NĂM {{ $eventDate->format('Y') }}</span>
                </div>
                <p class="formal-venue-label">TỔ CHỨC TẠI</p>
                <h3 class="formal-venue">{{ mb_strtoupper($event->venue) }}</h3>
                @if($event->school_name)<p class="formal-school">{{ $event->school_name }}</p>@endif
                <p class="formal-address">{{ $event->address }}</p>
                <a class="directions-link" href="{{ $mapUrl }}" target="_blank" rel="noopener">
                    <span aria-hidden="true">⌖</span> CHỈ ĐƯỜNG
                </a>
            </div>
        </section>

        <section class="venue-calendar-section" id="ngay-vui" aria-labelledby="venue-calendar-title">
            <div class="section-wrap">
                <div class="editorial-heading" data-reveal>
                    <span class="section-kicker">HẸN BẠN TẠI ĐÂY</span>
                    <h2 id="venue-calendar-title">Ngày vui <em>đang chờ</em></h2>
                </div>
                <div class="venue-calendar-grid">
                    <figure class="campus-banner" data-image-reveal>
                        <img src="{{ $campusUrl }}" alt="Khuôn viên trường trong ngày lễ tốt nghiệp" loading="lazy">
                        <figcaption>
                            <span>ĐỊA ĐIỂM TỔ CHỨC</span>
                            <b>{{ $event->venue }}</b>
                        </figcaption>
                    </figure>
                    <article class="calendar-card graduation-calendar" data-reveal>
                        <div class="calendar-top">
                            <span class="calendar-label">LỊCH HẸN</span>
                            <span class="calendar-year">{{ $eventDate->format('Y') }}</span>
                        </div>
                        <h3>{{ $monthNames[(int) $eventDate->format('n')] }}</h3>
                        <div class="calendar-grid" role="grid" aria-label="{{ $monthNames[(int) $eventDate->format('n')] }} {{ $eventDate->format('Y') }}">
                            @foreach($weekdays as $weekday)<span class="calendar-weekday" role="columnheader">{{ $weekday }}</span>@endforeach
                            @for($blank = 0; $blank < $calendarOffset; $blank++)<span class="calendar-blank" aria-hidden="true"></span>@endfor
                            @for($day = 1; $day <= $eventDate->daysInMonth; $day++)
                                @if($day === (int) $eventDate->format('j'))
                                    <span class="calendar-day is-event" aria-label="Ngày diễn ra lễ tốt nghiệp">
                                        <i class="heart-outline" aria-hidden="true">♡</i>
                                        <b>{{ $day }}</b>
                                    </span>
                                @else
                                    <span class="calendar-day">{{ $day }}</span>
                                @endif
                            @endfor
                        </div>
                        <div class="calendar-foot">
                            <span class="calendar-heart" aria-hidden="true">♥</span> {{ $eventDate->format('d.m.Y') }} · {{ $eventTime }}
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="filmstrip-countdown-section" aria-labelledby="countdown-title">
            <div class="filmstrip-frame">
                <div class="filmstrip" aria-hidden="true">
                    @forelse($photos->take(5) as $photo)
                        <div data-image-reveal><img src="{{ asset($photo->image_path) }}" alt="" loading="lazy"></div>
                    @empty
                        <div data-image-reveal><img src="{{ $coverUrl }}" alt="" loading="lazy"></div>
                        <div data-image-reveal><img src="{{ $campusUrl }}" alt="" loading="lazy"></div>
                    @endforelse
                </div>
            </div>
            <p class="filmstrip-quote" data-reveal>One journey ends <span>/</span> another begins</p>
            <div class="countdown-block section-wrap" data-reveal>
                <p class="section-kicker">ĐẾM NGƯỢC ĐẾN NGÀY HẸN</p>
                <h2 id="countdown-title">Hẹn gặp bạn <em>sớm thôi</em></h2>
                <div class="live-countdown" data-countdown="{{ $countdownTarget }}" aria-live="off">
                    <div><b data-days>00</b><span>NGÀY</span></div><i>:</i>
                    <div><b data-hours>00</b><span>GIỜ</span></div><i>:</i>
                    <div><b data-minutes>00</b><span>PHÚT</span></div><i>:</i>
                    <div><b data-seconds>00</b><span>GIÂY</span></div>
                </div>
            </div>
        </section>

        <section class="letter-album-section section-wrap" id="thu-vien">
            <article class="thank-you-letter" data-reveal>
                <span class="section-kicker">LỜI NGỎ</span>
                <h2>Gửi bạn <em>thân mến,</em></h2>
                <p class="letter-quote">“{{ $event->greeting }}”</p>
                <p>Cảm ơn bạn đã luôn ở bên, động viên và cùng mình đi qua chặng đường này. Sự hiện diện của bạn sẽ khiến ngày vui thêm trọn vẹn.</p>
                <button class="letter-polaroid" type="button" data-image-reveal data-lightbox="{{ $coverUrl }}" data-lightbox-caption="With gratitude · {{ $eventDate->format('Y') }}" aria-label="Mở ảnh chân dung {{ $event->graduate_name }}">
                    <div class="polaroid-img-wrap">
                        <img src="{{ $coverUrl }}" alt="{{ $event->graduate_name }}" loading="lazy">
                    </div>
                    <span>With gratitude · {{ $eventDate->format('Y') }}</span>
                </button>
            </article>
            <div class="graduate-album">
                <div class="album-heading" data-reveal>
                    <span class="section-kicker">NHỮNG KHOẢNH KHẮC</span>
                    <h2>Album <em>kỷ niệm</em></h2>
                </div>
                <div class="album-grid">
                    @php $firstPhoto = $photos->first(); @endphp
                    @if($firstPhoto)
                        <button class="album-photo album-photo-tall" type="button" data-image-reveal data-lightbox="{{ asset($firstPhoto->image_path) }}" data-lightbox-caption="{{ $firstPhoto->caption ?: 'Khoảnh khắc tốt nghiệp' }}" aria-label="Mở ảnh {{ $firstPhoto->caption ?: 'kỷ niệm tốt nghiệp' }}">
                            <img src="{{ asset($firstPhoto->image_path) }}" alt="{{ $firstPhoto->caption ?: 'Khoảnh khắc tốt nghiệp' }}" loading="lazy">
                        </button>
                    @else
                        <button class="album-photo album-photo-tall" type="button" data-image-reveal data-lightbox="{{ $coverUrl }}" data-lightbox-caption="Chân dung {{ $event->graduate_name }}" aria-label="Mở ảnh chân dung">
                            <img src="{{ $coverUrl }}" alt="Chân dung {{ $event->graduate_name }}" loading="lazy">
                        </button>
                    @endif
                    <div class="album-title-tile" data-reveal>
                        <span>GRADUATE '{{ $eventDate->format('y') }}</span>
                        <b>Album</b>
                        <i aria-hidden="true">✦</i>
                    </div>
                    @foreach($photos->skip(1)->take(4) as $photo)
                        <button class="album-photo" type="button" data-image-reveal data-lightbox="{{ asset($photo->image_path) }}" data-lightbox-caption="{{ $photo->caption ?: 'Khoảnh khắc tốt nghiệp' }}" aria-label="Mở ảnh {{ $photo->caption ?: 'kỷ niệm tốt nghiệp' }}">
                            <img src="{{ asset($photo->image_path) }}" alt="{{ $photo->caption ?: 'Khoảnh khắc tốt nghiệp' }}" loading="lazy">
                        </button>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="rsvp-section graduation-rsvp section-wrap" id="xac-nhan" aria-labelledby="rsvp-title">
            <div class="rsvp-message" data-reveal>
                @if(session('rsvp_success'))
                    <span class="section-kicker">HỒI ĐÁP ĐÃ ĐƯỢC GHI NHẬN</span>
                    <h2 id="rsvp-title">Cảm ơn bạn <em>đã phản hồi</em></h2>
                    <p>Mình đã ghi nhận câu trả lời của bạn. Cảm ơn bạn đã dành thời gian hồi đáp.</p>
                @else
                    <span class="section-kicker">MÌNH RẤT MONG ĐƯỢC GẶP BẠN</span>
                    <h2 id="rsvp-title">Hẹn gặp bạn <em>ở ngày vui nhé?</em></h2>
                    <p>Cho mình biết bạn có thể đến chung vui không để chuẩn bị đón bạn chu đáo hơn nha.</p>
                @endif
            </div>
            <div class="rsvp-form-card graduation-rsvp-card" data-reveal>
                @if(session('rsvp_success'))
                    <div class="rsvp-confirmation" role="status" aria-live="polite">
                        <span class="rsvp-confirmation-icon" aria-hidden="true">✓</span>
                        <div>
                            <span class="section-kicker">PHẢN HỒI ĐÃ ĐƯỢC GHI NHẬN</span>
                            <h3>Cảm ơn bạn!</h3>
                            <p>{{ session('rsvp_success') }}</p>
                            <a href="#dau-trang">Quay lại xem thiệp <span aria-hidden="true">↗</span></a>
                        </div>
                    </div>
                @else
                    @if($errors->any())
                        <div class="form-errors" role="alert">
                            <b>Mình kiểm tra lại một chút nhé:</b>
                            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </div>
                    @endif
                    <form action="{{ route('invitation.rsvp', $inviteeName !== '' ? ['to' => $inviteeName] : []) }}" method="post" class="rsvp-form">
                        @csrf
                        <div class="form-card-top"><span>PHẢN HỒI CỦA BẠN</span><span>01 / 01</span></div>
                        <label for="guest_name">Tên khách mời <i>*</i></label>
                        <input id="guest_name" name="guest_name" type="text" value="{{ old('guest_name', $inviteeName) }}" maxlength="100" autocomplete="name" placeholder="{{ $inviteeName ?: 'Ví dụ: Minh Anh' }}" required>
                        <label for="phone">Số điện thoại <small>không bắt buộc</small></label>
                        <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" maxlength="30" autocomplete="tel" placeholder="09xx xxx xxx">
                        <label for="message">Lời chúc gửi tân cử nhân <small>không bắt buộc</small></label>
                        <textarea id="message" name="message" rows="3" maxlength="600" placeholder="Viết vài lời thương mến…">{{ old('message') }}</textarea>
                        <label for="attendance">Bạn sẽ tham dự chứ? <i>*</i></label>
                        <select id="attendance" name="attendance" required data-attendance>
                            <option value="" disabled @selected(!old('attendance'))>Chọn câu trả lời</option>
                            <option value="yes" @selected(old('attendance') === 'yes')>Mình sẽ đến chung vui</option>
                            <option value="maybe" @selected(old('attendance') === 'maybe')>Mình chưa chắc chắn</option>
                            <option value="no" @selected(old('attendance') === 'no')>Mình tiếc là không thể đến</option>
                        </select>
                        <div class="guest-count-field" data-guest-count @if(old('attendance') && old('attendance') !== 'yes') hidden @endif>
                            <label for="party_size">Số người cùng đi <i>*</i></label>
                            <select id="party_size" name="party_size" data-party-size @if(old('attendance') === 'yes') required @endif>
                                @for($people = 1; $people <= 10; $people++)<option value="{{ $people }}" @selected(old('party_size', 1) == $people)>{{ $people }} người</option>@endfor
                            </select>
                        </div>
                        <button class="button button-primary submit-rsvp" type="submit">XÁC NHẬN <span>↗</span></button>
                        <p class="form-privacy">Thông tin chỉ dùng để chuẩn bị cho buổi lễ.</p>
                    </form>
                @endif
            </div>
        </section>

        <footer class="graduation-footer" style="--footer-image: url('{{ $campusUrl }}')">
            <div class="graduation-footer-shade"></div>
            <div class="footer-inner" data-reveal>
                <span class="section-kicker">{{ $eventDate->format('d.m.Y') }} · {{ $eventTime }}</span>
                <h2>Hẹn gặp <em>bạn</em></h2>
                <p>Cảm ơn bạn đã là một phần trong hành trình này.</p>
                <strong>Thank you!</strong>
                <div class="footer-actions">
                    <button type="button" class="footer-share" data-share>Chia sẻ thiệp <span>↗</span></button>
                    <a href="#dau-trang">Về đầu trang ↑</a>
                </div>
            </div>
        </footer>
    </main>

    <div class="lightbox" data-lightbox-modal hidden role="dialog" aria-modal="true" aria-label="Xem ảnh lớn">
        <button type="button" class="lightbox-close" data-lightbox-close aria-label="Đóng ảnh">×</button>
        <figure class="lightbox-figure">
            <img src="" alt="Ảnh kỷ niệm">
            <figcaption data-lightbox-caption-text></figcaption>
        </figure>
    </div>
    <div class="toast" data-toast role="status" aria-live="polite"></div>
</body>
</html>