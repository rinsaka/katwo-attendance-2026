@extends('layouts.admin-2027')

@section('content')
<main class="container-md">
    @include('layouts.flash')

    <div class="card my-3 border-0 shadow-lg">
        <div class="card-header bg-primary text-white h5 mb-0">
            お知らせ（管理者モード）
        </div>

        <div class="card-body">
            <form method="post" action="{{ route('admin.announcement_update') }}" enctype='multipart/form-data'>
                {{ csrf_field() }}

                <p>
                    <label for="category_id">カテゴリ: </label>
                    <select name="category_id" class="form-control">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </p>

                <p>
                    <label for="announcement">お知らせ内容: </label>
                    <input type="text" name="announcement" value=
                    @if ($errors->any())
                        "{{ old("announcement") }}"
                    @else
                        ""
                    @endif
                        class="form-control"
                        placeholder="お知らせ内容を入力してください。（最大300文字）"
                    required
                    >
                    @if ($errors->has('announcement'))
                        <span class="error">{{ $errors->first('announcement') }}</span>
                    @endif
                </p>

                <p>
                    <label for="url">リンク先URL: </label>
                    <input type="text" name="url" value=
                    @if ($errors->any())
                        "{{ old("url") }}"
                    @else
                        ""
                    @endif
                        class="form-control"
                        placeholder="URLを入力（空欄の場合はリンクは設定されません）"
                    >
                    @if ($errors->has('url'))
                        <span class="error">{{ $errors->first('url') }}</span>
                    @endif
                </p>

                <p>
                    <label for="starts_at">公開開始日（空欄の場合は即時公開）: </label>
                    <input type="date" name="starts_at" value=
                    @if ($errors->any())
                        "{{ old("starts_at") }}"
                    @else
                        ""
                    @endif
                        class="form-control">
                    @if ($errors->has('starts_at'))
                        <span class="error">{{ $errors->first('starts_at') }}</span>
                    @endif
                </p>

                <p>
                    <label for="ends_at">公開終了日（空欄の場合は無期限公開）: </label>
                    <input type="date" name="ends_at"  value=
                    @if ($errors->any())
                        "{{ old("ends_at") }}"
                    @else
                        ""
                    @endif
                        class="form-control">
                    @if ($errors->has('ends_at'))
                        <span class="error">{{ $errors->first('ends_at') }}</span>
                    @endif
                </p>


                <!-- 送信 -->
                <div class="d-grid d-sm-flex justify-content-sm-end gap-2 mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">
                        お知らせを新規投稿
                    </button>
                </div>
                <!-- テキストリンク（中央寄せ） -->
                <p class="text-center mt-2 mb-0">
                    <a href="{{ route('admin.announcement') }}">戻る</a>
                </p>
            </form>
        </div>
    </div>
</main>

@endsection
