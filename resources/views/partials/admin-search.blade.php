<form action="{{ $action ?? url()->current() }}" method="GET" class="mb-3">
    <div class="input-group">
        <input 
            type="text" 
            name="search"
            id="search-input"
            value="{{ request('search') }}" 
            class="form-control" 
            placeholder="{{ $placeholder ?? 'Search...' }}">
        <button class="btn btn-primary" type="submit">
            <i class="bi bi-search"></i>
        </button>
    </div>
</form>
