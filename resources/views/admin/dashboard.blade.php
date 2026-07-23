@extends('admin.layout')

@section('title', 'Dashboard')

@section('body')
<header class="topbar">
    <div class="wrap topbar-inner">
        <div class="brand">Parrot Canada · Admin</div>
        <div style="display:flex; gap:0.5rem; align-items:center;">
            <span style="font-size:0.85rem; opacity:.8;">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="btn btn-ghost" type="submit">Déconnexion</button>
            </form>
        </div>
    </div>
</header>

<main class="wrap" style="padding: 1.75rem 0 3rem;">
    <h1 style="margin:0 0 0.35rem; font-size:1.8rem;">Tableau de bord</h1>
    <p class="muted" style="margin:0;">Messages du formulaire de contact & demandes de guide.</p>

    <div class="stats">
        <div class="card stat">
            <span class="muted">Messages total</span>
            <strong>{{ $stats['messages'] }}</strong>
        </div>
        <div class="card stat">
            <span class="muted">Aujourd’hui</span>
            <strong>{{ $stats['today'] }}</strong>
        </div>
    </div>

    @if (session('status'))
        <div class="flash">{{ session('status') }}</div>
    @endif

    <div class="card" style="overflow:auto;">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Sujet</th>
                    <th>Message</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($messages as $message)
                    <tr>
                        <td>{{ $message->created_at?->format('Y-m-d H:i') }}</td>
                        <td>{{ $message->name }}</td>
                        <td><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></td>
                        <td>{{ $message->subject ?: '—' }}</td>
                        <td style="max-width:320px;">{{ \Illuminate\Support\Str::limit($message->message, 140) }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Supprimer ce message ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-accent" style="padding:0.35rem 0.75rem; font-size:0.8rem;">Suppr.</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="muted">Aucun message pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:1rem; display:flex; gap:0.75rem; align-items:center;">
        @if ($messages->onFirstPage())
            <span class="muted">←</span>
        @else
            <a href="{{ $messages->previousPageUrl() }}">← Précédent</a>
        @endif
        <span class="muted">Page {{ $messages->currentPage() }} / {{ $messages->lastPage() }}</span>
        @if ($messages->hasMorePages())
            <a href="{{ $messages->nextPageUrl() }}">Suivant →</a>
        @else
            <span class="muted">→</span>
        @endif
    </div>
</main>
@endsection
