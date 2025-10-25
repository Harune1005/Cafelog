@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<div class="row gx-5">
    <div class="col-8">
        @forelse ($home_posts as $post)
            <div class="card mb-4">
                @include('users.posts.contents.title')
                @include('users.posts.contents.body')
            </div>
        @empty
            {{--no post --}}
            <div class="text-center py-5">
                <h2 class="fw-bold text-cafe">Share Photos</h2>
                <p class="text-muted">When you share photos, they'll appear on your profile.</p>
                <a href="{{ route('post.create') }}" class="btn btn-primary mt-3">Share your first photo</a>
            </div>
        @endforelse
    </div>

    <div class="col-4">
        {{-- PROFILE OVERVIEW --}}
        <div class="row align-items-center mb-5 bg-white shadow-sm rounded-4 py-3 px-2">
            <div class="col-auto">
                <a href="{{ route('profile.show', Auth::user()->id) }}">
                    <img src="{{ Auth::user()->avatar ? asset('storage/' . Auth::user()->avatar) : asset('images/default-avatar.png') }}"
                         alt="{{ Auth::user()->name }}"
                         class="rounded-circle avatar-md default-avatar">
                </a>
            </div>
            <div class="col ps-0">
                <a href="{{ route('profile.show', Auth::user()->id) }}" class="text-decoration-none text-dark fw-bold">
                    {{ Auth::user()->name }}
                </a>
                <p class="text-muted mb-0 small">{{ Auth::user()->email }}</p>
            </div>
        </div>

        {{-- SUGGESTED USERS --}}
        @if($suggested_users)
            <div class="d-flex justify-content-between align-items-center mb-2">
                <p class="fw-bold text-secondary mb-0">Suggestions For You</p>
                <a href="{{route('alluser')}}" class="fw-bold text-decoration-none" style="color:#d9b7b7;">See all</a>
            </div>

            @foreach($suggested_users as $user)
                <div class="row align-items-center mb-3">
                    <div class="col-auto">
                        <a href="{{ route('profile.show', $user->id) }}">
                            <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('images/default-avatar.png') }}"
                                 alt="{{ $user->name }}"
                                 class="rounded-circle avatar-sm default-avatar">
                        </a>
                    </div>
                    <div class="col ps-0 text-truncate">
                        <a href="{{ route('profile.show', $user->id) }}" class="text-decoration-none text-dark fw-bold">
                            {{ $user->name }}
                        </a>
                    </div>
                    <div class="col-auto">
                        <form action="{{ route('follow.store', $user->id) }}" method="post">
                            @csrf
                            <button type="submit" class="btn btn-sm fw-bold" style="color:#d9b7b7;">
                                Follow
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>
@endsection
