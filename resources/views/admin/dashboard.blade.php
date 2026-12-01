@extends('layouts.admin-2027')

@inject('myController', 'App\Http\Controllers\Controller')

@section('content')
<main class="container-md">
    @include('layouts.flash')

    <div class="card my-3 border-0 shadow-lg">
        <div class="card-header bg-primary text-white h5 mb-0">
            活動予定一覧（管理者モード）
        </div>

        <div class="card-body">
            <!-- テキストリンク（中央寄せ） -->
            <p class="text-center mt-2 mb-0">
                <a href="{{ route('admin.act_create') }}">
                    活動予定を新規に登録する
                </a>
            </p>

            <ul class="list-group mt-4 mb-4">
                @forelse ($activities as $activity)
                    <a href="{{ route('admin.act_edit', [$activity->id]) }}"
                        @if ($activity->meeting == 1)
                            class="list-group-item list-group-item-action list-group-item-primary"
                        @else
                            class="list-group-item list-group-item-action"
                        @endif
                    >
                        @if ($activity->isNew())
                            <span class="badge text-bg-primary ms-2">新規</span>
                        @endif
                        @if ($activity->isUpdated())
                            <span class="badge text-bg-warning text-dark ms-1">更新</span>
                        @endif

                        @if ($activity->meeting == 1)
                            <span class="fw-bold">【一部団員に限定】</span>
                        @endif
                        {{ $activity->act_at }} {{ $myController->get_youbi($activity->act_at) }} &nbsp; {{ $activity->time->jikan }} &nbsp; {{ $activity->place->place }}
                        @if (strlen($activity->note ?? '')) <span>&nbsp; {{ $activity->note }}</span>@endif
                    </a>
                @empty
                    <li class="list-group-item list-group-item-warning">活動予定がまだ登録されていません</li>
                @endforelse
            </ul>


            <!-- テキストリンク（中央寄せ） -->
            <p class="text-center mt-2 mb-0">
                <a href="{{ route('admin.act_create') }}">
                    活動予定を新規に登録する
                </a>
            </p>

        </div>

    </div>
</main>

@endsection
