<header>
    <div class="container inner">
        <a href="{{ route('submissions.create') }}" style="color:#fff; text-decoration:none; font-weight:700; display:flex; align-items:center; gap:8px;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M4 6h16v2H4zm0 5h16v2H4zm0 5h10v2H4z"/>
            </svg>
            <span>{{ config('app.name') }}</span>
        </a>

        <nav>
            <a href="{{ route('submissions.create') }}">Форма</a>
            <a href="{{ route('submissions.index') }}">Заявки</a>
        </nav>
    </div>
</header>
