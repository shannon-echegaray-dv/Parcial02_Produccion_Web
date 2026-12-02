<form method="post" action="{{ route('logout') }}" {{ $attributes }}>
    @csrf
    <button type="submit" class="ui-button ui-button--outline">Salir</button>
</form>
