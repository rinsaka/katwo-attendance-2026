@extends('layouts.admin-2027')

@section('content')
<main class="container-md">
    @include('layouts.flash')

    <div class="card my-3 border-0 shadow-lg">
        <div class="card-header bg-danger text-white h5 mb-0">
            お知らせの削除（管理者モード）
        </div>

        <div class="card-body">

            <form method="post" action="{{ route('admin.announcement_destroy') }}" enctype='multipart/form-data'>
                {{ csrf_field() }}
                {{ method_field('delete') }}
                <input type="hidden" name="an_id" value="{{ $announcement->id }}">
                <p>
                    このお知らせを削除しますか？削除すると元に戻せません。
                </p>
                <p class="text-secondary small">
                    {{ $announcement->announcement }}
                </p>

                <!-- 送信 -->
                <div class="d-grid d-sm-flex justify-content-sm-end gap-2 mt-4">
                    <button type="submit" class="btn btn-danger btn-sm">
                        削除する
                    </button>
                </div>

            </form>

            <!-- テキストリンク（中央寄せ） -->
            <p class="text-center mt-2 mb-0">
                <a href="{{ route('admin.announcement') }}">
                    戻る
                </a>
            </p>

        </div>
    </div>
</main>

@endsection
