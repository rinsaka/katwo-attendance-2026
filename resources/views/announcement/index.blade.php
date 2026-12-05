@extends('layouts.app-2027')


@section('content')

<main class="container-md">
    @include('layouts.flash')

    <div class="card my-3 shadow-lg">
        <div class="card-header bg-primary text-white h5 mb-0">
            お知らせ
        </div>
        <div class="card-body">

            @foreach ($categories as $category)
                <div class="card my-3 border-0 shadow-lg">
                    <div class="card-header bg-secondary text-white h5 mb-0">
                        {{ $category->name }}
                    </div>
                    <div class="card-body">
                        <ul class="list-group">
                            @forelse ($category->publishedAnnouncements as $announcement)
                                @if ($announcement->url)
                                    <a href="{{ $announcement->url }}" class="list-group-item list-group-item-action" target="_blank">
                                        @if ($announcement->isNew())
                                        <span class="badge bg-primary">新規</span>
                                        @endif

                                        @if ($announcement->isUpdated())
                                        <span class="badge bg-warning">更新</span>
                                        @endif
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-link" viewBox="0 0 16 16">
                                            <path d="M6.354 5.5H4a3 3 0 0 0 0 6h3a3 3 0 0 0 2.83-4H9q-.13 0-.25.031A2 2 0 0 1 7 10.5H4a2 2 0 1 1 0-4h1.535c.218-.376.495-.714.82-1z"/>
                                            <path d="M9 5.5a3 3 0 0 0-2.83 4h1.098A2 2 0 0 1 9 6.5h3a2 2 0 1 1 0 4h-1.535a4 4 0 0 1-.82 1H12a3 3 0 1 0 0-6z"/>
                                        </svg>
                                        {{ $announcement->announcement }}
                                        <span class="ms-3 small text-secondary">
                                            ({{ $announcement->url }})
                                        </span>
                                        <span class="ms-3 small text-secondary">
                                            @if ($announcement->ends_at)
                                                {{\Carbon\Carbon::parse($announcement->ends_at)->format("Y/m/d")}}まで公開
                                            @endif
                                        </span>
                                    </a>
                                @else
                                    <li class="list-group-item list-group-item-action">
                                        @if ($announcement->isNew())
                                            <span class="badge bg-primary">新規</span>
                                        @endif

                                        @if ($announcement->isUpdated())
                                            <span class="badge bg-warning">更新</span>
                                        @endif
                                        {{ $announcement->announcement }}
                                        <span class="ms-3 small text-secondary">
                                            @if ($announcement->ends_at)
                                                {{\Carbon\Carbon::parse($announcement->ends_at)->format("Y/m/d")}}まで公開
                                            @endif
                                        </span>
                                    </li>
                                @endif
                            @empty
                                公開中のお知らせはありません
                            @endforelse
                        </ul>
                    </li>
                    </div>
                </div>
            @endforeach

        </div>
    </div>



</main>
@endsection
