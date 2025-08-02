@extends('layouts.app')

@section('css')
  <link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

{{--@section('content')でapp.blade.phpに記載した内容を持ってこられる--}}
@section('content')

<div class="user__content">

  <div class="user-table">
    <table class="user-table__inner">

      {{--ユーザー一覧のheader部分--}}
      <tr class="user-table__row">
        <th class="user-table__header">
            <span class="user-table__header-span">ユーザー名</span>
        </th>
        <th class="user-table__header">
            <span class="user-table__header-span">都道府県</span>
        </th>
        <th class="user-table__header">
            <span class="user-table__header-span">操作</span>
        </th>
      </tr>

      {{--リスト部分--}}
      {{--$users渡し、@foreach文を利用してusersをひとつずつuserにとりだして表示する（areaはuserが持っている）--}}
      @foreach($users as $user)
      <tr class="user-table__row">
        <td class="user-table__cell">{{ $user->name }}</td>
        <td class="user-table__cell">{{ $user->area->name }}</td>
      

        {{--ボタン部分--}}
        <td class="user-table__cell">

          {{--ボタングループをひとまとめ--}}
          <div class="button-group">

            {{--編集ボタン--}}
            <form action="/edit/{{ $user->id }}" method="get">
              @csrf
              <button class="user-table__button">編集</button>
            </form>

            {{--削除ボタン--}}
            <form action="/delete/{{ $user->id }}" method="post">
              @csrf
              @method('DELETE')
              <button class="user-table__button">削除</button>
            </form>
          </div>
        </td>
      </tr>
      @endforeach

    </table>
  </div>

  {{-- 登録ボタン --}}
  <div class="create-form__button">
    {{--新規作成ページへの遷移になるためaタグ--}}
    <a href="/create" class="create-form__button-submit">登録</a>
  </div>
</div>
@endsection
