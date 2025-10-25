@extends('layouts.app')

@section('title', $user->name)

@section('content')
@include('users.profile.header')

<style>
  /* ========= グリッド画像 ========= */
  .grid-img {
    width: 100%;
    border-radius: 16px;
    box-shadow: 0 4px 10px rgba(60, 80, 60, 0.15);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
  }

  .grid-img:hover {
    transform: scale(1.04);
    box-shadow: 0 6px 14px rgba(80, 100, 80, 0.25);
  }

  /* ========= 投稿なしメッセージ ========= */
  .no-posts {
    font-family: 'Fredoka', 'Kosugi Maru', sans-serif;
    color: #3b302a;
    background-color: #fdfaf8;
    border: 2px solid #d9b7b7;
    display: inline-block;
    padding: 12px 28px;
    border-radius: 25px;
    box-shadow: 0 3px 10px rgba(60, 80, 60, 0.1);
  }

  .no-posts i {
    color: #a97f7f;
    margin-right: 6px;
  }
</style>

<div style="margin-top: 100px">
  @if ($user->posts->isNotEmpty())
    <div class="row g-4">
      @foreach($user->posts as $post)
        <div class="col-lg-4 col-md-6">
          <a href="{{ route('post.show', $post->id) }}">
            <img src="{{ $post->image }}" alt="post id {{ $post->id }}" class="grid-img">
          </a>
        </div>
      @endforeach
    </div>
  @else
    <div class="text-center mt-5">
      <h4 class="no-posts">
        <i class="fa-regular fa-face-smile"></i> No Posts Yet.
      </h4>
    </div>
  @endif
</div>
@endsection
