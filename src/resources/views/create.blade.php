@extends('layouts.app')

@section('css')
  <link rel="stylesheet" href="{{ asset('css/create.css') }}">
@endsection

@section('content')
<div class="create-form">
  <form action="/create/users" method="post">
    @csrf

    <div class="create-form__item">
      <label for="name">ユーザー名</label>
      <input type="text" name="name" id="name" value="{{ old('name') }}">
    </div>

    <div class="create-form__item">
      <label for="area_id">都道府県</label>
      <select name="area_id" id="area_id">
        @foreach ($areas as $area)
          <option value="{{ $area->id }}">{{ $area->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="create-form__button">
      <button type="submit" class="create-form__button-submit">登録</button>
    </div>
  </form>
</div>
@endsection
