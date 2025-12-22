<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top shadow-sm border-bottom mb-3">
    <div class="container">

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSearch">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSearch">
            <form id="search-form" class="d-flex my-2 my-lg-0" style="min-width: 300px;" action="{{ route('home') }}"
                method="GET">
                <div class="input-group">
                    <input class="form-control" type="search" name="search" id="search-input"
                        placeholder="Search posts..." value="{{ request('search') }}">
                    <input type="hidden" name="tag" value="{{ request('tag') }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
            <div class="ms-3 flex-grow-1">
                <select class="form-control" id="tags-select" multiple>
                    @foreach ($tags as $tag)
                        <option value="{{ $tag->id }}"
                            {{ in_array($tag->id, (array) request('tags', [])) ? 'selected' : '' }}>
                            {{ $tag->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</nav>
