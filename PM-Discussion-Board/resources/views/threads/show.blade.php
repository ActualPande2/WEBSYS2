@php
    $communityHandle = str_replace(' ', '', $thread->category->name);
    $communityDescription = $thread->category->description ?: 'A place to share discussions, questions, theories, and discoveries about '.$thread->category->name.'.';
@endphp

<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#09090b">
        <title>{{ $thread->title }} — r/{{ $communityHandle }}</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="discussion-body">
        <x-navbar />
        <x-auth-panel />

        <main class="discussion-page discussion-page--thread">
            <nav class="discussion-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">World tree</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('categories.show', $thread->category) }}">r/{{ $communityHandle }}</a>
                <span aria-hidden="true">/</span>
                <span>Post</span>
            </nav>

            <div class="discussion-layout">
                <div class="discussion-thread-main">
                    <article class="discussion-post discussion-post--detail">
                        <x-thread-vote :thread="$thread" />

                        <div class="discussion-post__body">
                            <div class="discussion-post__meta">
                                <span class="discussion-post__avatar" aria-hidden="true">{{ strtoupper(substr($thread->user->name, 0, 1)) }}</span>
                                <span>u/{{ $thread->user->name }}</span>
                                <span aria-hidden="true">·</span>
                                <time datetime="{{ $thread->created_at->toIso8601String() }}">{{ $thread->created_at->diffForHumans() }}</time>
                            </div>

                            <h1 class="discussion-post__title discussion-post__title--detail">{{ $thread->title }}</h1>

                            @if ($thread->tags->isNotEmpty())
                                <div class="discussion-post__tags" aria-label="Post tags">
                                    @foreach ($thread->tags as $tag)
                                        <span class="discussion-tag{{ $tag->pivot->is_primary ? ' discussion-tag--primary' : '' }}">{{ $tag->name }}</span>
                                    @endforeach
                                </div>
                            @endif

                            <div class="discussion-thread-content">{{ $thread->content }}</div>

                            <a class="discussion-post__comments-link" href="#comments">
                                <span aria-hidden="true">▤</span>
                                {{ $replyCount }} {{ $replyCount === 1 ? 'comment' : 'comments' }}
                            </a>
                        </div>
                    </article>

                    <section class="discussion-comments" id="comments" aria-labelledby="comments-title">
                        <div class="discussion-comments__heading">
                            <div>
                                <p class="discussion-kicker">THE CONVERSATION</p>
                                <h2 id="comments-title">{{ $replyCount }} {{ $replyCount === 1 ? 'Comment' : 'Comments' }}</h2>
                            </div>
                            <a href="{{ route('categories.show', $thread->category) }}">Back to r/{{ $communityHandle }}</a>
                        </div>

                        @auth
                            <form method="POST" action="{{ route('threads.replies.store', $thread) }}" class="discussion-comment-form">
                                @csrf
                                <label for="discussion-reply-content">Add to the discussion</label>
                                <textarea id="discussion-reply-content" name="content" rows="4" required placeholder="Share a thought with the community…">{{ old('content') }}</textarea>
                                @error('content')
                                    <p class="discussion-form-error">{{ $message }}</p>
                                @enderror
                                <div class="discussion-comment-form__actions">
                                    <button type="submit" class="discussion-button">Comment</button>
                                </div>
                            </form>
                        @else
                            <div class="discussion-login-prompt">
                                <p>Join the conversation.</p>
                                <a href="{{ route('login') }}">Log in</a>
                                <span>or</span>
                                <a href="{{ route('register') }}">create an account</a>
                                <span>to leave a comment.</span>
                            </div>
                        @endauth

                        <div class="discussion-comment-list">
                            @forelse ($rootReplies as $reply)
                                @include('threads.partials.reply', ['reply' => $reply, 'replyGroups' => $replyGroups])
                            @empty
                                <div class="discussion-empty-state discussion-empty-state--comments">
                                    <h3>No comments yet.</h3>
                                    <p>Be the first to add something to the conversation.</p>
                                </div>
                            @endforelse
                        </div>
                    </section>
                </div>

                <aside class="discussion-sidebar" aria-label="Community information">
                    <section class="discussion-side-card">
                        <p class="discussion-kicker">ABOUT COMMUNITY</p>
                        <h2>r/{{ $communityHandle }}</h2>
                        <p>{{ $communityDescription }}</p>
                        <a class="discussion-side-card__link" href="{{ route('categories.show', $thread->category) }}">Visit community</a>
                    </section>
                </aside>
            </div>
        </main>
    </body>
</html>
