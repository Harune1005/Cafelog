@extends('layouts.app')

@section('title', 'Admin: Users')

@section('content')

{{-- 検索フォーム --}}
<form method="GET" action="{{ route('admin.users.index') }}" class="mb-3">
  <div class="input-group">
   <form action="{{ route('search') }}" style="width: 300px">
       <input type="text" name="search" class="form-control form-control-sm" placeholder="Search...">
   </form>
  </div>
</form>

<table class="table table-hover align-middle bg-white border text-secondary">
  <thead class="small bg-pink text-secondary">
    <tr>
      <th></th>
      <th>NAME</th>
      <th>EMAIL</th>
      <th>CREATED AT</th>
      <th>STATUS</th>
      <th></th>
    </tr>
  </thead>
  <tbody>
    @foreach($all_users as $user)
    <tr>
      <td>
        @if($user->avatar)
          <img src="{{ $user->avatar }}" alt="{{ $user->name }}"
            class="rounded-circle d-block mx-auto avatar-md">
        @else
          <img src="{{ asset('images/default-avatar.png') }}" alt="default avatar" class="rounded-circle avatar-sm">
        @endif
      </td>
      <td>
        <a href="{{ route('profile.show', $user->id) }}" class="text-decoration-none text-dark fw-bold">
          {{ $user->name }}
        </a>
      </td>
      <td>{{ $user->email }}</td>
      <td>{{ $user->created_at }}</td>
      <td>
        @if($user->status === 'active')
          <i class="fa-solid fa-circle text-success"></i>&nbsp;Active
        @else
          <i class="fa-solid fa-circle text-secondary"></i>&nbsp;Inactive
        @endif
      </td>
      <td>
        @if(Auth::user()->id !== $user->id)
          <div class="dropdown">
            <button class="btn btn-sm" data-bs-toggle="dropdown">
              <i class="fa-solid fa-ellipsis"></i>
            </button>
            <div class="dropdown-menu">
              <button class="dropdown-item text-danger" data-bs-toggle="modal" data-bs-target="#deactivate-user-{{ $user->id }}">
                <i class="fa-solid fa-user-slash"></i> Deactivate {{ $user->name }}
              </button>
            </div>
          </div>
          {{-- Include the modal here --}}
        @endif
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

<div class="d-flex justify-content-center">
  {{ $all_users->appends(request()->query())->links() }}
</div>

@endsection
