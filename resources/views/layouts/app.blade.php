<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Products') &middot; Laravel CRUD</title>
    <style>
        :root {
            --bg: #0f172a;
            --card: #1e293b;
            --border: #334155;
            --text: #e2e8f0;
            --muted: #94a3b8;
            --accent: #6366f1;
            --danger: #ef4444;
            --success: #22c55e;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 2rem 1rem 3rem;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
        }

        .container { max-width: 900px; margin: 0 auto; }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        h1 { font-size: 1.6rem; margin: 0; }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.25rem;
        }

        .btn {
            display: inline-block;
            padding: 0.5rem 0.9rem;
            border: 1px solid transparent;
            border-radius: 8px;
            background: var(--accent);
            color: #fff;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .btn:hover { filter: brightness(1.1); }
        .btn-secondary { background: transparent; border-color: var(--border); color: var(--text); }
        .btn-danger { background: var(--danger); }
        .btn-sm { padding: 0.3rem 0.6rem; font-size: 0.8rem; }

        table { width: 100%; border-collapse: collapse; }

        th, td {
            padding: 0.75rem 0.5rem;
            text-align: left;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        th { color: var(--muted); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; }
        tr:last-child td { border-bottom: none; }

        .actions { display: flex; gap: 0.4rem; justify-content: flex-end; }
        .actions form { margin: 0; }

        .empty { color: var(--muted); text-align: center; padding: 2rem 0; }

        .alert {
            padding: 0.75rem 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            background: rgba(34, 197, 94, 0.12);
            border: 1px solid rgba(34, 197, 94, 0.4);
            color: var(--success);
        }

        .errors {
            padding: 0.75rem 1rem 0.75rem 2rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.4);
            color: #fca5a5;
        }

        .field { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.35rem; font-size: 0.85rem; color: var(--muted); }

        input, textarea {
            width: 100%;
            padding: 0.55rem 0.7rem;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: #0b1220;
            color: var(--text);
            font: inherit;
        }

        input:focus, textarea:focus { outline: 2px solid var(--accent); outline-offset: 1px; }

        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0 1rem; }
        .form-actions { display: flex; gap: 0.5rem; margin-top: 1.25rem; }

        .meta { color: var(--muted); font-size: 0.85rem; margin-top: 0.25rem; }
        .pagination { margin-top: 1rem; display: flex; gap: 0.4rem; align-items: center; color: var(--muted); font-size: 0.85rem; }
        .pagination a { color: var(--accent); text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        @yield('content')
    </div>
</body>
</html>
