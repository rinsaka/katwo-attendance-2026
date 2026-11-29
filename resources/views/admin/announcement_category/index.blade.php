@extends('layouts.admin-2027')

@section('content')
<main class="container-md">
    @include('layouts.flash')

    <div class="card my-3 border-0 shadow-lg">
        <div class="card-header bg-primary text-white h5 mb-0">
            お知らせカテゴリ一覧（管理者モード）
        </div>

        <div class="card-body">

            <ul class="list-group mb-4">
                @forelse ($categories as $category)
                    <a href="" class="list-group-item list-group-item-action">
                        {{ $category->name }} &nbsp;
                        <span class="small text-secondary">
                            ソート順序 {{ $category->sort_order }}
                        </span>
                    </a>
                @empty
                    <li class="list-group-item list-group-item-warning">お知らせカテゴリがまだ登録されていません</li>
                @endforelse

            </ul>
        </div>

    </div>
</main>

@endsection
