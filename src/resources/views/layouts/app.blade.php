<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>user</title>
  {{--リセットCSS--}}
  <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
  {{--common.css(共通するCSSコードをまとめたCSSファイル)を呼び出し--}}
  <link rel="stylesheet" href="{{ asset('css/common.css') }}" />
  {{--index.cssを呼び込む記述(各ページの異なる部分に @yield ディレクティブを記述)--}}
  @yield('css')
</head>

<body>
    <header class="header">
        <div class="header__inner">
            <a href="/" class="header__logo">user</a>
        </div>
    </header>

    <div class="user-alert">
    
        {{--成功の時のアラート--}}
        {{--sessionにて「新規登録しました」「編集しました」が表示されるよう、@ifディレクティブを使って、メッセージがある時のみ表示する(=メッセージがない時は表示しない)設定--}}
        @if(session('message'))
        <div class="user-alert--success">
            {{--新規登録しました--}}
            {{--編集しました--}}
            {{session('message')}}
        </div>
        @endif

        {{--エラー時のアラート--}}
        {{--バリデーションにひっかかった際にエラーメッセージが表示されるように下記を記述--}}
        @if ($errors->any())
        <div class="user-alert--danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
    </div>

    <main>
    {{--各ページに @yield ディレクティブを記述--}}
    @yield('content')
    </main>

</body>

</html>