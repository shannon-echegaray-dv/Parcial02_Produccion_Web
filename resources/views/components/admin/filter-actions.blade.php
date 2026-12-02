@props(['url'])

<div class="filter-actions">
    <button class="ui-button ui-button--primary" type="submit" data-filter-submit>Aplicar filtros</button>
    <a class="ui-button ui-button--outline" href="{{ $url }}" data-filter-link>Limpiar</a>
</div>
