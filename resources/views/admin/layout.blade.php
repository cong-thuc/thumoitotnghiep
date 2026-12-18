<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f1ee"><title>@yield('title', 'Quản lý thiệp') · Ngày Đặc Biệt</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body class="admin-page">
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a class="brand admin-brand" href="{{ route('admin.dashboard') }}"><span class="brand-mark">✳</span><span>NGÀY ĐẶC BIỆT<small>QUẢN LÝ THIỆP</small></span></a>
        <div class="sidebar-label">KHÔNG GIAN CỦA BẠN</div>
        <nav class="admin-nav">
            <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><span>▦</span> Tổng quan</a>
            <a class="{{ request()->routeIs('admin.settings*') ? 'active' : '' }}" href="{{ route('admin.settings') }}"><span>✎</span> Nội dung thiệp</a>
            <a class="{{ request()->routeIs('admin.schedules*') ? 'active' : '' }}" href="{{ route('admin.schedules') }}"><span>◷</span> Lịch trình</a>
            <a class="{{ request()->routeIs('admin.photos*') ? 'active' : '' }}" href="{{ route('admin.photos') }}"><span>▧</span> Hình ảnh</a>
        </nav>
        <div class="sidebar-bottom"><span class="sidebar-dot"></span><div><b>Thiệp đang hoạt động</b><small>Liên kết công khai đã sẵn sàng</small></div></div>
    </aside>
    <main class="admin-main">
        <header class="admin-topbar"><div class="admin-mobile-brand">✳ <span>NGÀY ĐẶC BIỆT</span></div><a href="{{ route('invitation.show') }}" target="_blank" rel="noopener" class="preview-link">Xem thiệp công khai <span>↗</span></a><div class="admin-user"><span class="admin-avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span><span>{{ auth()->user()->name }}</span><form method="post" action="{{ route('admin.logout') }}">@csrf<button type="submit" class="logout-button">Đăng xuất</button></form></div></header>
        <div class="admin-content">
            @if(session('status'))<div class="status-message" role="status"><span>✓</span>{{ session('status') }}</div>@endif
            @if($errors->any())<div class="form-errors admin-errors" role="alert"><b>Chưa thể lưu nội dung.</b><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
