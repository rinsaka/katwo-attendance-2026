@extends('layouts.admin-2027')

@section('content')
<main class="container-md">
    @include('layouts.flash')

    <div class="card my-3 border-0 shadow-lg">
        <div class="card-header bg-primary text-white h5 mb-0">
            お知らせ一覧（管理者モード）
        </div>

        <div class="card-body">

            <!-- テキストリンク（中央寄せ） -->
            <p class="text-center mt-2 mb-0">
                <a href="{{ route('admin.announcement_create') }}">
                    お知らせを新規に登録する
                </a>
            </p>

            @foreach ($categories as $category)
                <div class="card my-3 border-0 shadow-lg">
                    <div class="card-header bg-secondary text-white h5 mb-0">
                        {{ $category->name }}
                    </div>
                    <div class="card-body">
                        <ul class="list-group">
                            @foreach ($category->{$relation} as $announcement)
                                <a href="{{ route('admin.announcement_edit', [$announcement->id]) }}" class="list-group-item list-group-item-action">
                                    @if ($announcement->isNew())
                                        <span class="badge bg-primary">新規</span>
                                    @endif

                                    @if ($announcement->isUpdated())
                                        <span class="badge bg-warning">更新</span>
                                    @endif
                                    {{ $announcement->announcement }} 【{{ $announcement->status }}】
                                </a>
                            @endforeach
                        </ul>
                    </li>
                    </div>
                </div>
            @endforeach

            <!-- テキストリンク（中央寄せ） -->
            <p class="text-center mt-2 mb-0">
                <a href="{{ route('admin.announcement_create') }}">
                    お知らせを新規に登録する
                </a>
            </p>

            <form method="GET" action="{{ route('admin.announcement') }}">

                <div class="form-check">
                    <input type="radio"
                        id="not_closed"
                        name="status"
                        value="not_closed"
                        class="form-check-input"
                        onchange="this.form.submit();"
                        {{ request('status', 'not_closed') == 'not_closed' ? 'checked' : '' }}>
                    <label for="not_closed" class="form-check-label">
                        公開中＋未公開
                    </label>
                </div>

                <div class="form-check">
                    <input type="radio"
                        id="published"
                        name="status"
                        value="published"
                        class="form-check-input"
                        onchange="this.form.submit();"
                        {{ request('status', 'not_closed') == 'published' ? 'checked' : '' }}>
                    <label for="published" class="form-check-label">
                        公開中
                    </label>
                </div>

                <div class="form-check">
                    <input type="radio"
                        id="preparing"
                        name="status"
                        value="preparing"
                        class="form-check-input"
                        onchange="this.form.submit();"
                        {{ request('status') == 'preparing' ? 'checked' : '' }}>
                    <label for="preparing" class="form-check-label">
                        未公開
                    </label>
                </div>

                <div class="form-check">
                    <input type="radio"
                        id="closed"
                        name="status"
                        value="closed"
                        class="form-check-input"
                        onchange="this.form.submit();"
                        {{ request('status') == 'closed' ? 'checked' : '' }}>
                    <label for="closed" class="form-check-label">
                        公開終了
                    </label>
                </div>



            </form>

        </div>
    </div>
</main>

@endsection
