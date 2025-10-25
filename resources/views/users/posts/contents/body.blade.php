
{{-- Clickable image --}}
<div class="container p-0">
    <a href="{{ route('post.show', $post->id) }}">
        <img src="{{ $post->image }}" alt="post id {{ $post->id }}" class="w-100">
    </a>
</div>

<div class="card-body">
    {{-- heart button + no. of likes + categories --}}
    <div class="row align-items-center">
        <div class="col-auto">
          @if($post->isLiked())
            <form action="{{  route('like.destroy', $post->id) }}" method="post">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-sm  p-0">
                    <i class="fa-solid fa-heart"></i>
                </button>
            </form>
            @else
            <form action="{{route('like.store', $post->id) }}" method="post">
            @csrf

            <button type="submit" class="btn btn-sm p-0">
              <i class="fa-regular fa-heart"></i>
            </button>
            </form>
          @endif
        </div>

         <div class="col-auto px-0">
                @php
                    $likeUsers = $post->likes()->with('user')->get()->pluck('user.name')->toArray();
                    $likeCount = count($likeUsers);
                @endphp

                @if($likeCount > 0)
                    <span>
                        @if($likeCount <= 2)
                            {{ implode(', ', $likeUsers) }}
                        @else
                            {{ implode(', ', array_slice($likeUsers, 0, 2)) }} 他{{ $likeCount - 2 }}人
                        @endif
                    </span>
                @endif
            </div>


        <div class="col text-end">
            @foreach ($post->categoryPost as $category_post)
                <div class="badge bg-secondary bg-opacity-50">
                    {{ $category_post->category->name }}
                </div>
            @endforeach
        </div>
    </div>

    {{-- owner + description --}}
    <a href="{{ route('profile.show', $post->user->id) }}" class="text-decoration-none text-dark fw-bold">
        {{ $post->user->name }}
    </a>
    &nbsp;
    <p class="d-inline fw-light">{{ $post->description }}</p>
    <p class="text-uppercase text-muted xsmall">{{ date('M d, Y', strtotime($post->created_at)) }}</p>

  
    {{--  comments --}}
    @include('users.posts.contents.comments')
</div>