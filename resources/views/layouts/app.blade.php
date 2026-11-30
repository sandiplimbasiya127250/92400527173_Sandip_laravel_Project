<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Catering Booking Portal')</title>
    <style>
        :root {
            --bg: #f6f5f1;
            --surface: #ffffff;
            --surface-soft: #faf9f6;
            --surface-muted: #f1efe9;
            --border: #e6e2d8;
            --border-strong: #d3cdc0;
            --text: #18181b;
            --text-secondary: #52525b;
            --text-muted: #71717a;
            --accent: #0f766e;
            --accent-hover: #115e59;
            --accent-soft: #ccfbf1;
            --accent-tint: #f0fdfa;
            --warm: #b45309;
            --warm-soft: #fef3c7;
            --danger: #dc2626;
            --danger-hover: #b91c1c;
            --danger-soft: #fee2e2;
            --success: #15803d;
            --success-soft: #dcfce7;
            --info: #1d4ed8;
            --info-soft: #dbeafe;
            --radius: 14px;
            --radius-sm: 9px;
            --shadow-xs: 0 1px 2px rgba(24, 24, 27, 0.04);
            --shadow-sm: 0 1px 3px rgba(24, 24, 27, 0.05), 0 6px 18px rgba(24, 24, 27, 0.03);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
            font-size: 14px;
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; text-decoration: none; }

        .tnum { font-variant-numeric: tabular-nums; }

        .topbar {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 30;
        }

        .topbar-inner {
            max-width: 1240px;
            margin: 0 auto;
            padding: 0.78rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: var(--accent);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(15, 118, 110, 0.25);
        }

        .brand-title {
            font-size: 0.98rem;
            font-weight: 700;
            letter-spacing: -0.015em;
            color: var(--text);
            display: block;
            line-height: 1.2;
        }

        .brand-sub {
            font-size: 0.75rem;
            color: var(--text-muted);
            display: block;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .nav-link {
            padding: 0.44rem 0.85rem;
            border-radius: var(--radius-sm);
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--text-secondary);
            transition: background 0.15s ease, color 0.15s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            background: var(--surface-muted);
            color: var(--text);
        }

        .container {
            max-width: 1240px;
            margin: 0 auto;
            padding: 1.75rem 1.5rem 3.5rem;
        }

        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }

        .page-title {
            margin: 0;
            font-size: 1.55rem;
            font-weight: 750;
            letter-spacing: -0.025em;
            color: var(--text);
        }

        .page-subtitle {
            margin: 0.25rem 0 0;
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.42rem;
            padding: 0.56rem 1rem;
            border-radius: var(--radius-sm);
            font-size: 0.84rem;
            font-weight: 600;
            border: 1px solid transparent;
            cursor: pointer;
            transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
            white-space: nowrap;
            font-family: inherit;
        }

        .btn:active { transform: translateY(1px); }

        .btn-primary {
            background: var(--accent);
            color: #fff;
            box-shadow: 0 1px 2px rgba(15, 118, 110, 0.2);
        }
        .btn-primary:hover { background: var(--accent-hover); }

        .btn-secondary {
            background: var(--surface);
            color: var(--text);
            border-color: var(--border-strong);
            box-shadow: var(--shadow-xs);
        }
        .btn-secondary:hover { background: var(--surface-soft); border-color: #bfb8a8; }

        .btn-danger {
            background: var(--danger);
            color: #fff;
        }
        .btn-danger:hover { background: var(--danger-hover); }

        .btn-ghost-danger {
            background: transparent;
            color: var(--danger);
            border-color: transparent;
        }
        .btn-ghost-danger:hover {
            background: var(--danger-soft);
            border-color: #fecaca;
        }

        .btn-icon {
            padding: 0.36rem 0.62rem;
            font-size: 0.79rem;
        }

        .btn-sm {
            padding: 0.4rem 0.76rem;
            font-size: 0.8rem;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
        }

        .card-header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .card-title {
            margin: 0;
            font-size: 0.96rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
        }

        .card-body { padding: 1.25rem; }

        .alert {
            padding: 0.85rem 1.1rem;
            border-radius: var(--radius-sm);
            margin-bottom: 1.25rem;
            font-size: 0.88rem;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.75rem;
            border: 1px solid transparent;
        }

        .alert-success {
            background: #f0fdf4;
            color: #166534;
            border-color: #bbf7d0;
        }

        .alert-danger {
            background: #fef2f2;
            color: #991b1b;
            border-color: #fecaca;
        }

        .alert-close {
            background: none;
            border: none;
            color: inherit;
            font-size: 1.15rem;
            cursor: pointer;
            line-height: 1;
            padding: 0;
            opacity: 0.7;
        }
        .alert-close:hover { opacity: 1; }

        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(195px, 1fr));
            gap: 0.95rem;
            margin-bottom: 1.25rem;
        }

        .kpi-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1rem 1.15rem;
            box-shadow: var(--shadow-xs);
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
        }

        .kpi-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
        }

        .kpi-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            font-weight: 700;
        }

        .kpi-icon {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: var(--surface-muted);
            color: var(--text-secondary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .kpi-value {
            font-size: 1.55rem;
            font-weight: 750;
            letter-spacing: -0.025em;
            line-height: 1.2;
        }

        .kpi-hint {
            font-size: 0.76rem;
            color: var(--text-muted);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.36rem;
            padding: 0.24rem 0.64rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 650;
            white-space: nowrap;
        }

        .badge::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
            opacity: 0.85;
        }

        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-confirmed { background: #dcfce7; color: #166534; }
        .badge-in-progress { background: #dbeafe; color: #1e40af; }
        .badge-completed { background: #f1f5f9; color: #334155; }
        .badge-cancelled { background: #fee2e2; color: #991b1b; }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem 1.25rem;
        }

        .form-group { display: flex; flex-direction: column; gap: 0.34rem; }
        .form-group.full { grid-column: 1 / -1; }

        label {
            font-size: 0.81rem;
            font-weight: 650;
            color: var(--text-secondary);
        }

        .required-star { color: var(--danger); }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="date"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 0.56rem 0.78rem;
            font-size: 0.89rem;
            border: 1px solid var(--border-strong);
            border-radius: var(--radius-sm);
            background: #fff;
            color: var(--text);
            font-family: inherit;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.13);
        }

        .input-error { border-color: var(--danger) !important; }

        .error-text {
            font-size: 0.79rem;
            color: var(--danger);
            font-weight: 550;
        }

        .help-text {
            font-size: 0.77rem;
            color: var(--text-muted);
        }

        .step-badge {
            width: 24px;
            height: 24px;
            border-radius: 7px;
            background: var(--accent-tint);
            color: var(--accent);
            border: 1px solid var(--accent-soft);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.76rem;
            font-weight: 750;
        }

        .tabs-bar {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            flex-wrap: wrap;
            padding: 0.75rem 1.25rem;
            border-bottom: 1px solid var(--border);
            background: var(--surface-soft);
            border-radius: var(--radius) var(--radius) 0 0;
        }

        .tab-pill {
            padding: 0.38rem 0.82rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-secondary);
            border: 1px solid transparent;
            transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .tab-pill:hover {
            background: var(--surface);
            border-color: var(--border);
            color: var(--text);
        }

        .tab-pill.active {
            background: var(--text);
            color: #fff;
        }

        .filter-bar {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--border);
            background: #fff;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: 1.5fr repeat(4, minmax(130px, 1fr)) auto;
            gap: 0.75rem;
            align-items: end;
        }

        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.86rem;
        }

        th {
            text-align: left;
            padding: 0.72rem 1.15rem;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--text-muted);
            background: var(--surface-soft);
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
            font-weight: 700;
        }

        td {
            padding: 0.92rem 1.15rem;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        tbody tr { transition: background 0.12s ease; }
        tbody tr:hover { background: #faf9f6; }
        tbody tr:last-child td { border-bottom: none; }

        .avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--surface-muted);
            border: 1px solid var(--border);
            color: var(--text-secondary);
            font-size: 0.76rem;
            font-weight: 750;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .customer-cell {
            display: flex;
            align-items: flex-start;
            gap: 0.7rem;
        }

        .mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 0.77rem;
        }

        .code-chip {
            display: inline-block;
            padding: 0.12rem 0.48rem;
            border-radius: 6px;
            background: var(--surface-muted);
            color: var(--text-secondary);
            font-weight: 650;
            border: 1px solid var(--border);
        }

        .date-tag {
            display: inline-block;
            margin-top: 0.2rem;
            font-size: 0.73rem;
            font-weight: 600;
            color: var(--text-muted);
        }

        .date-tag.today { color: var(--warm); }
        .date-tag.upcoming { color: var(--accent); }

        .muted { color: var(--text-muted); font-size: 0.8rem; }

        .detail-layout {
            display: grid;
            grid-template-columns: 1.35fr 1fr;
            gap: 1.15rem;
            align-items: start;
        }

        .dl-row {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.65rem 0;
            border-bottom: 1px solid var(--surface-muted);
            font-size: 0.88rem;
        }

        .dl-row:last-child { border-bottom: none; }
        .dl-label { color: var(--text-muted); font-weight: 500; }
        .dl-value { font-weight: 650; text-align: right; color: var(--text); }

        .pagination-wrap {
            padding: 0.9rem 1.25rem;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            background: var(--surface-soft);
            border-radius: 0 0 var(--radius) var(--radius);
        }

        .pagination-links {
            display: flex;
            gap: 0.35rem;
            flex-wrap: wrap;
        }

        .page-link {
            padding: 0.36rem 0.72rem;
            border-radius: 7px;
            border: 1px solid var(--border-strong);
            font-size: 0.8rem;
            font-weight: 600;
            background: #fff;
        }

        .page-link.active {
            background: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }

        .page-link.disabled {
            opacity: 0.45;
            pointer-events: none;
        }

        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(24, 24, 27, 0.45);
            backdrop-filter: blur(2px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            z-index: 60;
        }

        .modal-backdrop.open { display: flex; }

        .modal-card {
            background: var(--surface);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            max-width: 420px;
            width: 100%;
            padding: 1.4rem;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.18);
        }

        @media (max-width: 980px) {
            .filter-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .detail-layout { grid-template-columns: 1fr; }
        }

        @media (max-width: 720px) {
            .form-grid, .filter-grid { grid-template-columns: 1fr; }
            .container { padding: 1.2rem 1rem 2.5rem; }
        }

        .hero-card {
            background: linear-gradient(135deg, #ffffff 0%, #f0fdfa 100%);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 2.25rem 2rem;
            box-shadow: var(--shadow-sm);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 2rem;
            flex-wrap: wrap;
            margin-bottom: 1.75rem;
        }

        .package-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1rem;
        }

        .package-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.25rem;
            box-shadow: var(--shadow-xs);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 1rem;
        }

        .auth-wrap {
            max-width: 440px;
            margin: 1.5rem auto;
        }

        .role-pill {
            display: inline-flex;
            align-items: center;
            padding: 0.16rem 0.52rem;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            background: var(--accent-tint);
            color: var(--accent);
            border: 1px solid var(--accent-soft);
        }

        @media print {
            .topbar, .no-print { display: none !important; }
            body { background: #fff; }
            .card { box-shadow: none; border-color: #d4d4d8; }
        }
    </style>
    @stack('styles')
</head>
<body>
<header class="topbar">
    @php
        $inAdminArea = request()->routeIs('admin.*');
    @endphp
    <div class="topbar-inner">
        <a href="{{ $inAdminArea ? route('admin.bookings.index') : route('user.index') }}" class="brand">
            <span class="brand-mark" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 17h18" />
                    <path d="M5 17a7 7 0 0 1 14 0" />
                    <path d="M12 6v4" />
                    <circle cx="12" cy="5" r="1" />
                </svg>
            </span>
            <span>
                <span class="brand-title">
                    Saffron &amp; Sage Catering
                    <span class="role-pill" style="margin-left: 0.35rem;">{{ $inAdminArea ? 'Admin Side' : 'User Side' }}</span>
                </span>
                <span class="brand-sub">
                    {{ $inAdminArea ? 'Manage Event Orders & Statuses' : 'Book & Track Catering Orders' }}
                </span>
            </span>
        </a>

        <nav class="nav-actions">
            <a href="{{ route('user.index') }}" class="nav-link {{ ! $inAdminArea ? 'active' : '' }}">User Side</a>
            <a href="{{ route('admin.bookings.index') }}" class="nav-link {{ $inAdminArea ? 'active' : '' }}">Admin Side</a>
            @if ($inAdminArea)
                <a href="{{ route('admin.bookings.create') }}" class="btn btn-primary btn-sm">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    New Booking
                </a>
            @endif
        </nav>
    </div>
</header>

<main class="container">
    @if (session('success'))
        <div class="alert alert-success" role="status">
            <span>{{ session('success') }}</span>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()" aria-label="Dismiss">&times;</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <div>
                <strong>Please fix the following issues:</strong>
                <ul style="margin: 0.35rem 0 0 1.15rem; padding: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()" aria-label="Dismiss">&times;</button>
        </div>
    @endif

    @yield('content')
</main>

<div id="deleteModal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">
    <div class="modal-card">
        <h3 id="deleteModalTitle" style="margin: 0 0 0.45rem; font-size: 1.05rem;">Delete Catering Booking?</h3>
        <p id="deleteModalText" class="muted" style="margin: 0 0 1.25rem; font-size: 0.88rem; line-height: 1.5;">
            Are you sure you want to permanently remove this booking? This action cannot be undone.
        </p>
        <div style="display: flex; justify-content: flex-end; gap: 0.6rem;">
            <button type="button" class="btn btn-secondary btn-sm" onclick="closeDeleteModal()">Cancel</button>
            <form id="deleteModalForm" method="POST" style="margin: 0;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Delete Booking</button>
            </form>
        </div>
    </div>
</div>

<script>
    function openDeleteModal(actionUrl, label) {
        const modal = document.getElementById('deleteModal');
        const form = document.getElementById('deleteModalForm');
        const text = document.getElementById('deleteModalText');
        form.action = actionUrl;
        text.textContent = 'Are you sure you want to permanently delete ' + label + '? This action cannot be undone.';
        modal.classList.add('open');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.remove('open');
    }

    document.getElementById('deleteModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeDeleteModal();
        }
    });
</script>
@stack('scripts')
</body>
</html>
