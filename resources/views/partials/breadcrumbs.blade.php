@unless ($breadcrumbs->isEmpty())
<nav aria-label="breadcrumb" class="container mb-4">
    <ol class="breadcrumb">
        @foreach ($breadcrumbs as $breadcrumb)
            @if ($breadcrumb->url && !$loop->last)
                <li class="breadcrumb-item">
                    <a href="{{ $breadcrumb->url }}" class="text-decoration-none text-muted">
                        {{ $breadcrumb->title }}
                    </a>
                </li>
            @else
                <li class="breadcrumb-item active" aria-current="page">
                    {{ $breadcrumb->title }}
                </li>
            @endif
        @endforeach
    </ol>
</nav>
@endunless