@extends('layouts.app')

@section('css')
  <link rel="stylesheet" href="{{ asset('css/edit.css') }}">
@endsection

@section('content')
<div class="edit-form">
  <form action="/edit/{{ $user->id }}" method="post">
    @csrf
    @method('PATCH')

    <div class="edit-form__item">
      <label for="name">ユーザー名</label>
      <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}">
    </div>

    <div class="edit-form__item">
      <label for="area_id">都道府県</label>
      <select name="area_id" id="area_id">
        @foreach ($areas as $area)
          <option value="{{ $area->id }}" {{ $user->area_id == $area->id ? 'selected' : '' }}>
            {{ $area->name }}
          </option>
        @endforeach
      </select>
    </div>

    <div class="edit-form__button">
      <button type="submit" class="edit-form__button-submit">更新</button>
    </div>
  </form>
</div>
@endsection
