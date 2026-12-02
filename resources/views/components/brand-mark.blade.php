@props(['panel' => false])

<a href="{{ route($panel ? 'admin.dashboard' : 'home') }}" class="site-brand" aria-label="{{ $panel ? 'City Farmac, panel de administración' : 'City Farmac, inicio' }}">
    <span>City <strong>Farmac</strong></span>
    @if ($panel)
        <span class="site-brand__panel">Panel</span>
    @endif
</a>
