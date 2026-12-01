@php
    $children = $replyGroups->get($reply->getKey(), collect());
    $authorName = $reply->user?->name ?? 'Unknown member';
@endphp

<article class="discussion-comment{{ $reply->trashed() ? ' discussion-comment--deleted' : '' }}">
    <span class="discussion-comment__avatar" aria-hidden="true">{{ strtoupper(substr($authorName, 0, 1)) }}</span>

    <div class="discussion-comment__body">
        <header class="discussion-comment__meta">
            <span>u/{{ $authorName }}</span>
            <span aria-hidden="true">·</span>
            <time datetime="{{ $reply->created_at->toIso8601String() }}">{{ $reply->created_at->diffForHumans() }}</time>
        </header>

        @if ($reply->trashed())
            <p class="discussion-comment__deleted-copy">This comment was removed.</p>
        @else
            <p class="discussion-comment__copy">{{ $reply->content }}</p>
        @endif

        @if ($children->isNotEmpty())
            <div class="discussion-comment__children">
                @foreach ($children as $child)
                    @include('threads.partials.reply', ['reply' => $child, 'replyGroups' => $replyGroups])
                @endforeach
            </div>
        @endif
    </div>
</article>
