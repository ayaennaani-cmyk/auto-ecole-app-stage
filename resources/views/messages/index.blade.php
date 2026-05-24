<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-bold">Messages</h2>
    </x-slot>

    <style>
        *, *::before, *::after { box-sizing: border-box; }

        .msg-page {
            padding: 28px 32px;
            background: #f0f2f8;
            min-height: 100vh;
            font-family: "Inter", "Segoe UI", system-ui, sans-serif;
        }

        /* ── Top bar ── */
        .msg-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .msg-topbar__left h1 {
            font-size: 21px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.4px;
            margin: 0 0 3px;
        }

        .msg-topbar__left p {
            font-size: 13px;
            color: #94a3b8;
            margin: 0;
        }

        .msg-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 999px;
        }

        /* ── Card ── */
        .msg-card {
            background: #fff;
            border-radius: 18px;
            border: 1px solid #f1f5f9;
            box-shadow: 0 2px 12px rgba(0,0,0,.05);
            overflow: hidden;
        }

        /* ── Toolbar ── */
        .msg-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 20px;
            border-bottom: 1px solid #f1f5f9;
            flex-wrap: wrap;
        }

        .msg-search {
            position: relative;
            flex: 0 1 260px;
        }

        .msg-search svg {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            color: #cbd5e1;
            pointer-events: none;
        }

        .msg-search input {
            width: 100%;
            padding: 8px 14px 8px 34px;
            border: 1.5px solid #e2e8f0;
            border-radius: 9px;
            font-size: 13px;
            color: #334155;
            background: #f8fafc;
            outline: none;
            font-family: inherit;
            transition: border-color .2s, box-shadow .2s;
        }

        .msg-search input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99,102,241,.1);
            background: #fff;
        }

        .msg-search input::placeholder { color: #94a3b8; }

        .msg-count {
            font-size: 12.5px;
            color: #94a3b8;
            font-weight: 500;
            white-space: nowrap;
        }

        /* ── Message list ── */
        .msg-list { list-style: none; margin: 0; padding: 0; }

        .msg-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 18px 20px;
            border-bottom: 1px solid #f8fafc;
            transition: background .15s;
            cursor: pointer;
        }

        .msg-item:last-child { border-bottom: none; }

        .msg-item:hover { background: #fafbff; }

        /* Avatar */
        .msg-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            font-size: 15px;
            font-weight: 700;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            letter-spacing: -0.5px;
        }

        /* Body */
        .msg-body { flex: 1; min-width: 0; }

        .msg-body__top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 4px;
            flex-wrap: wrap;
        }

        .msg-sender {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
        }

        .msg-email {
            font-size: 12px;
            color: #94a3b8;
            font-weight: 400;
        }

        .msg-time {
            font-size: 11.5px;
            color: #cbd5e1;
            font-weight: 500;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .msg-subject {
            font-size: 13.5px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .msg-preview {
            font-size: 13px;
            color: #94a3b8;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Unread dot */
        .msg-unread-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #6366f1;
            flex-shrink: 0;
            margin-top: 6px;
        }

        /* ── Empty state ── */
        .msg-empty {
            padding: 72px 24px;
            text-align: center;
        }

        .msg-empty__icon {
            width: 60px;
            height: 60px;
            border-radius: 18px;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            color: #cbd5e1;
        }

        .msg-empty__title {
            font-size: 15px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }

        .msg-empty__sub {
            font-size: 13px;
            color: #94a3b8;
        }

        /* ── Animations ── */
        @keyframes fadeUp {
            from { opacity:0; transform:translateY(10px); }
            to   { opacity:1; transform:translateY(0); }
        }

        .msg-card { animation: fadeUp .35s ease both; }

        .msg-item { animation: fadeUp .3s ease both; }
        .msg-item:nth-child(1) { animation-delay:.03s; }
        .msg-item:nth-child(2) { animation-delay:.06s; }
        .msg-item:nth-child(3) { animation-delay:.09s; }
        .msg-item:nth-child(4) { animation-delay:.12s; }
        .msg-item:nth-child(5) { animation-delay:.15s; }

        /* ── Responsive ── */
        @media (max-width: 640px) {
            .msg-page { padding: 16px; }
            .msg-item { padding: 14px 16px; }
        }

        /* ── Dark mode ── */
        .dark .msg-page             { background: #0f172a; }
        .dark .msg-card             { background: #1e293b; border-color: #334155; }
        .dark .msg-toolbar          { border-color: #334155; }
        .dark .msg-item             { border-color: #1e293b; }
        .dark .msg-item:hover       { background: #1a2740; }
        .dark .msg-topbar__left h1  { color: #f1f5f9; }
        .dark .msg-sender           { color: #f1f5f9; }
        .dark .msg-subject          { color: #cbd5e1; }
        .dark .msg-search input     { background: #162032; border-color: #334155; color: #e2e8f0; }
    </style>

    <div class="msg-page">

        {{-- Top bar --}}
        <div class="msg-topbar">
            <div class="msg-topbar__left">
                <h1>Messages</h1>
                <p>Tous les messages reçus via le formulaire de contact</p>
            </div>
            <span class="msg-badge">
                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                {{ $messages->count() }} message{{ $messages->count() > 1 ? 's' : '' }}
            </span>
        </div>

        {{-- Card --}}
        <div class="msg-card">

            {{-- Toolbar --}}
            <div class="msg-toolbar">
                <div class="msg-search">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
                    </svg>
                    <input type="text" id="msgSearch" placeholder="Rechercher un message…" />
                </div>
                <span class="msg-count" id="msgCount">
                    {{ $messages->count() }} message{{ $messages->count() > 1 ? 's' : '' }}
                </span>
            </div>

            {{-- List --}}
            <ul class="msg-list" id="msgList">

                @forelse($messages as $i => $msg)
                @php
                    $colors = ['#6366f1','#10b981','#f59e0b','#3b82f6','#8b5cf6','#ec4899'];
                    $color  = $colors[$i % count($colors)];
                    $initials = strtoupper(substr($msg->name, 0, 1)) . (str_contains($msg->name, ' ') ? strtoupper(substr(strstr($msg->name, ' '), 1, 1)) : '');
                @endphp
                <li class="msg-item msg-row">

                    {{-- Unread indicator --}}
                    <div class="msg-unread-dot"></div>

                    {{-- Avatar --}}
                    <div class="msg-avatar" style="background: {{ $color }}">
                        {{ $initials }}
                    </div>

                    {{-- Content --}}
                    <div class="msg-body">
                        <div class="msg-body__top">
                            <div>
                                <span class="msg-sender">{{ $msg->name }}</span>
                                <span class="msg-email"> — {{ $msg->email }}</span>
                            </div>
                            <span class="msg-time">{{ $msg->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="msg-subject msg-subject-text">{{ $msg->subject }}</div>
                        <div class="msg-preview">{{ $msg->message }}</div>
                    </div>

                </li>
                @empty
                <li>
                    <div class="msg-empty">
                        <div class="msg-empty__icon">
                            <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <p class="msg-empty__title">Aucun message reçu</p>
                        <p class="msg-empty__sub">Les messages du formulaire de contact apparaîtront ici.</p>
                    </div>
                </li>
                @endforelse

            </ul>

        </div>
    </div>

    @push('scripts')
    <script>
    document.getElementById('msgSearch')?.addEventListener('input', function () {
        const q    = this.value.toLowerCase().trim();
        const rows = document.querySelectorAll('#msgList .msg-row');
        let count  = 0;

        rows.forEach(row => {
            const sender  = row.querySelector('.msg-sender')?.textContent.toLowerCase()  || '';
            const subject = row.querySelector('.msg-subject-text')?.textContent.toLowerCase() || '';
            const preview = row.querySelector('.msg-preview')?.textContent.toLowerCase()  || '';
            const show    = sender.includes(q) || subject.includes(q) || preview.includes(q);
            row.style.display = show ? '' : 'none';
            if (show) count++;
        });

        const el = document.getElementById('msgCount');
        if (el) el.textContent = count + ' message' + (count > 1 ? 's' : '');
    });
    </script>
    @endpush

</x-app-layout>