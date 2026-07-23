@extends('admin.layout')

@section('title', 'Connexion')

@section('body')
<div class="login-page">
    <div class="card login-card">
        <div style="margin-bottom: 1.25rem;">
            <div class="brand" style="font-size: 1.25rem;">Parrot Canada</div>
            <div class="muted" style="font-size: 0.9rem; margin-top: 0.25rem;">Tableau de bord admin</div>
        </div>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <label>
                Email / utilisateur
                <input type="text" name="email" value="{{ old('email') }}" required autofocus placeholder="admin">
            </label>
            <label>
                Mot de passe
                <input type="password" name="password" required>
            </label>
            <label style="display:flex; align-items:center; gap:0.5rem; margin-bottom:1.2rem;">
                <input type="checkbox" name="remember" value="1">
                Se souvenir de moi
            </label>
            <button type="submit" class="btn btn-primary" style="width:100%;">Connexion</button>
        </form>

        <p class="hint">
            Accès réservé à l’équipe Parrot Canada.<br>
            En cas d’oubli, contactez l’administrateur technique.
        </p>
    </div>
</div>
@endsection
