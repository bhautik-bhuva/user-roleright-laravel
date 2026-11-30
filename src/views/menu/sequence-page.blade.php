@extends('laravelMain::' . $layout_file)
@section('title', 'Menu Sequence')
@section('content')
    <div class="ua-sequence-page">
        <nav class="ua-sequence-breadcrumb" aria-label="Breadcrumb">
            @if (Route::has('useraccess.menu.list'))
                <a href="{{ route('useraccess.menu.list') }}">Menu Management</a><span aria-hidden="true">/</span>
            @endif
            <span aria-current="page">Menu Sequence</span>
        </nav>
        <header class="ua-sequence-page-header">
            <div>
                <div class="ua-sequence-eyebrow">MENU MANAGEMENT</div>
                <h1>Menu sequence</h1>
                <p>Arrange your main menus in the order you want them to appear.</p>
            </div>
            @if (Route::has('useraccess.menu.list'))
                <a class="ua-sequence-back" href="{{ route('useraccess.menu.list') }}">← Back to menus</a>
            @endif
        </header>

        @if (session('success'))
            <div class="ua-sequence-success" role="status">✓ {{ session('success') }}</div>
        @endif

        @if ($moduleGroups->isNotEmpty())
            @include('useraccess::menu.sequence')
        @else
            <div class="ua-sequence-empty">
                <h2>No menus to arrange</h2>
                <p>Your main menus will appear here once menus have been added.</p>
                @if (Route::has('useraccess.menu.create'))
                    <a class="ua-sequence-back" href="{{ route('useraccess.menu.create') }}">Create a menu</a>
                @endif
            </div>
        @endif
    </div>
@endsection
@push('styles')
    <style>
        .ua-sequence-page { --ua-surface: #fff; --ua-soft: #f8fafc; --ua-border: #e2e8f0; --ua-text: #172033; --ua-muted: #64748b; max-width: 1050px; margin: 0 auto; padding: 28px 24px 40px; color: var(--ua-text); }
        .dark .ua-sequence-page { --ua-surface: #111827; --ua-soft: #1e293b; --ua-border: #334155; --ua-text: #f1f5f9; --ua-muted: #a6b3c5; }
        .ua-sequence-breadcrumb { display: flex; align-items: center; gap: 10px; font-size: 13px; color: var(--ua-muted); margin-bottom: 26px; }
        .ua-sequence-breadcrumb a { color: var(--ua-muted); text-decoration: none; }
        .ua-sequence-breadcrumb a:hover { color: #6366f1; }
        .ua-sequence-page-header { display: flex; justify-content: space-between; align-items: center; gap: 20px; margin-bottom: 26px; }
        .ua-sequence-eyebrow { color: #6366f1; font-size: 11px; font-weight: 700; letter-spacing: .12em; margin-bottom: 8px; }
        .ua-sequence-page-header h1 { margin: 0 0 8px; font-size: 28px; line-height: 1.2; font-weight: 700; letter-spacing: -.025em; }
        .ua-sequence-page-header p { margin: 0; color: var(--ua-muted); font-size: 14px; line-height: 1.6; }
        .ua-sequence-back { display: inline-flex; padding: 9px 14px; border: 1px solid var(--ua-border); border-radius: 8px; text-decoration: none; color: var(--ua-text); font-size: 13px; font-weight: 600; white-space: nowrap; background: var(--ua-surface); }
        .ua-sequence-back:hover { background: var(--ua-soft); color: var(--ua-text); }
        .ua-sequence-success { padding: 12px 16px; margin-bottom: 20px; border: 1px solid #86efac; border-radius: 8px; color: #166534; background: #f0fdf4; font-size: 14px; }
        .ua-sequence-empty { text-align: center; padding: 64px 24px; background: var(--ua-surface); border: 1px dashed var(--ua-border); border-radius: 12px; }
        .ua-sequence-empty h2 { font-size: 20px; font-weight: 600; }
        .ua-sequence-empty p { color: var(--ua-muted); margin: 12px 0 24px; }
        @media (max-width: 600px) { .ua-sequence-page { padding: 20px 12px; } .ua-sequence-page-header { flex-direction: column; align-items: flex-start; } .ua-sequence-page-header h1 { font-size: 24px; } }
    </style>
@endpush
