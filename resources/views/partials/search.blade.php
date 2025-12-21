<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top shadow-sm border-bottom mb-3">
    <div class="container">

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSearch">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSearch">
            <form id="search-form" class="d-flex my-2 my-lg-0" style="min-width: 300px;" action="{{ route('home') }}" method="GET">
                <div class="input-group">
                    <input class="form-control" type="search" name="search" id="search-input" 
                        placeholder="Search posts..." 
                        value="{{ request('search') }}">
                    <input type="hidden" name="tag" value="{{ request('tag') }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>

            <div class="ms-3 flex-grow-1">
                <select class="form-control" name="tags[]" id="tags-select" multiple>
                    @foreach($tags as $tag)
                        <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- <div class="d-flex align-items-center ms-3 flex-grow-1 overflow-hidden">
                <div class="d-flex gap-2 overflow-x-auto" style="scrollbar-width: none; -ms-overflow-style: none;">
                @if(isset($tags))
                    @foreach($tags as $tag)
                        <a href="{{ route('home', ['tag' => $tag->name, 'search' => request('search')]) }}" 
                        class="btn btn-sm {{ request('tag') == $tag->name ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill text-nowrap">
                            {{ $tag->name }}
                        </a>
                    @endforeach
                @endif
                </div>
            </div> --}}
        </div>
    </div>
</nav>