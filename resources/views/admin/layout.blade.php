<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — Parrot Canada</title>
    <style>
        :root {
            --bg: #f7f6f1;
            --ink: #14301a;
            --muted: #5a655c;
            --line: #d9ddd4;
            --green: #49772a;
            --forest: #14301a;
            --accent: #dd0000;
            --gold: #9a8b5a;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Manrope, system-ui, sans-serif;
            background: var(--bg);
            color: var(--ink);
        }
        a { color: inherit; text-decoration: none; }
        .wrap { width: min(1100px, calc(100% - 2rem)); margin: 0 auto; }
        .topbar {
            background: var(--forest);
            color: #fff;
            padding: 1rem 0;
        }
        .topbar-inner { display: flex; justify-content: space-between; align-items: center; gap: 1rem; }
        .brand { font-weight: 700; letter-spacing: 0.02em; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 999px; padding: 0.65rem 1.1rem; font-weight: 650;
            border: 0; cursor: pointer; font-size: 0.92rem;
        }
        .btn-primary { background: var(--forest); color: #fff; }
        .btn-accent { background: var(--accent); color: #fff; }
        .btn-ghost { background: transparent; color: #fff; border: 1px solid rgba(255,255,255,.25); }
        .card {
            background: #fff; border: 1px solid var(--line); border-radius: 14px;
            box-shadow: 0 12px 40px rgba(20,48,26,.06);
        }
        .muted { color: var(--muted); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.85rem 1rem; text-align: left; border-bottom: 1px solid var(--line); vertical-align: top; font-size: 0.92rem; }
        th { font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.04em; color: var(--muted); }
        .stats { display: grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap: 1rem; margin: 1.5rem 0; }
        @media (min-width: 700px) { .stats { grid-template-columns: repeat(2, minmax(0, 220px)); } }
        .stat { padding: 1.1rem 1.2rem; }
        .stat strong { display: block; font-size: 1.8rem; color: var(--forest); }
        .flash { background: #e8f5e1; color: var(--green); padding: 0.75rem 1rem; border-radius: 10px; margin-bottom: 1rem; }
        .error { background: #fde8e8; color: var(--accent); padding: 0.75rem 1rem; border-radius: 10px; margin-bottom: 1rem; }
        .login-page { min-height: 100vh; display: grid; place-items: center; padding: 2rem 1rem; }
        .login-card { width: min(420px, 100%); padding: 2rem; }
        label { display: grid; gap: 0.35rem; font-size: 0.9rem; margin-bottom: 0.9rem; }
        input[type=email], input[type=text], input[type=password] {
            width: 100%; border: 1px solid var(--line); border-radius: 10px; padding: 0.75rem 0.9rem; font: inherit;
        }
        .hint { font-size: 0.8rem; color: var(--muted); margin-top: 1rem; line-height: 1.5; }
    </style>
</head>
<body>
@yield('body')
</body>
</html>
