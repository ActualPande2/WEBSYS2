@php
    $communityHandle = str_replace(' ', '', $category->name);
    $communityIcon = match ($category->name) {
        'Limbus Company' => asset('images/icons/limbus-company.png'),
        'Library of Ruina' => asset('images/icons/library-of-ruina.webp'),
        'Lobotomy Corporation' => asset('images/icons/lobotomy-corporation.png'),
        default => null,
    };
    $communityCover = match ($category->name) {
        'Limbus Company' => asset('images/Limbus.png'),
        'Library of Ruina' => asset('images/Ruina.jpg'),
        'Lobotomy Corporation' => asset('images/LobCorp.png'),
        default => null,
    };
    $communityDescription = $category->description ?: 'A place to share discussions, questions, theories, and discoveries about '.$category->name.'.';
@endphp

<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#09090b">
        <meta name="description" content="{{ $communityDescription }}">
        <title>r/{{ $communityHandle }} — Project Moon Board</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="discussion-body">
        <x-navbar />
        <x-auth-panel />

        <main class="discussion-page">
            <nav class="discussion-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">World tree</a>
                <span aria-hidden="true">/</span>
                <span>r/{{ $communityHandle }}</span>
            </nav>

            <section class="discussion-community" aria-labelledby="community-title">
                <div
                    class="discussion-community__cover"
                    @if ($communityCover)
                        style="--community-cover: url('{{ $communityCover }}')"
                    @endif
                    aria-hidden="true"
                ></div>

                <div class="discussion-community__identity">
                    @if ($communityIcon)
                        <img class="discussion-community__icon" src="{{ $communityIcon }}" alt="">
                    @else
                        <span class="discussion-community__icon discussion-community__icon--fallback" aria-hidden="true">PM</span>
                    @endif

                    <div class="discussion-community__copy">
                        <p class="discussion-kicker">PROJECT MOON COMMUNITY</p>
                        <h1 id="community-title">r/{{ $communityHandle }}</h1>
                        <p>{{ $communityDescription }}</p>
                    </div>

                    <div class="discussion-community__count">
                        <span>Posts</span>
                        <strong>{{ number_format($threads->total()) }}</strong>
                    </div>
                </div>
            </section>

            <div class="discussion-layout">
                <section class="discussion-feed" aria-labelledby="discussion-feed-title">
                    <div class="discussion-feed__toolbar">
                        <div>
                            <p class="discussion-kicker">COMMUNITY FEED</p>
                            <h2 id="discussion-feed-title">Posts</h2>
                        </div>
                        <span class="discussion-sort-label"><span aria-hidden="true">↓</span> Newest</span>
                    </div>

                    <p class="visually-hidden" data-vote-status role="status" aria-live="polite"></p>

                    @forelse ($threads as $thread)
                        @php
                            $authorInitial = strtoupper(substr($thread->user->name, 0, 1));
                        @endphp

                        <article class="discussion-post">
                            <x-thread-vote :thread="$thread" />

                            <div class="discussion-post__body">
                                <div class="discussion-post__meta">
                                    <span class="discussion-post__avatar" aria-hidden="true">{{ $authorInitial }}</span>
                                    <span>u/{{ $thread->user->name }}</span>
                                    <span aria-hidden="true">·</span>
                                    <time datetime="{{ $thread->created_at->toIso8601String() }}">{{ $thread->created_at->diffForHumans() }}</time>
                                </div>

                                <h3 class="discussion-post__title">
                                    <a href="{{ route('threads.show', $thread) }}">{{ $thread->title }}</a>
                                </h3>

                                <p class="discussion-post__excerpt">{{ \Illuminate\Support\Str::limit(strip_tags($thread->content), 340) }}</p>

                                @if ($thread->tags->isNotEmpty())
                                    <div class="discussion-post__tags" aria-label="Post tags">
                                        @foreach ($thread->tags as $tag)
                                            <span class="discussion-tag{{ $tag->pivot->is_primary ? ' discussion-tag--primary' : '' }}">{{ $tag->name }}</span>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="discussion-post__actions">
                                    <a href="{{ route('threads.show', $thread) }}#comments">
                                        <span aria-hidden="true">▤</span>
                                        {{ $thread->replies_count }} {{ $thread->replies_count === 1 ? 'comment' : 'comments' }}
                                    </a>
                                    <span class="discussion-post__community">r/{{ $communityHandle }}</span>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="discussion-empty-state">
                            <span class="discussion-empty-state__icon" aria-hidden="true">✦</span>
                            <p class="discussion-kicker">A QUIET CORNER OF THE CITY</p>
                            <h2>No posts here yet.</h2>
                            <p>When a discussion starts in r/{{ $communityHandle }}, it will appear here.</p>
                        </div>
                    @endforelse

                    @if ($threads->hasPages())
                        <div class="discussion-pagination">
                            {{ $threads->links() }}
                        </div>
                    @endif
                </section>

                <aside class="discussion-sidebar" aria-label="Community information">
                    <section class="discussion-side-card">
                        <p class="discussion-kicker">ABOUT COMMUNITY</p>
                        <h2>r/{{ $communityHandle }}</h2>
                        <p>{{ $communityDescription }}</p>
                        <div class="discussion-side-card__stat">
                            <span aria-hidden="true">▤</span>
                            <span>{{ number_format($threads->total()) }} {{ $threads->total() === 1 ? 'post' : 'posts' }}</span>
                        </div>
                    </section>

                    @if ($otherCommunities->isNotEmpty())
                        <section class="discussion-side-card">
                            <p class="discussion-kicker">OTHER COMMUNITIES</p>
                            <ul class="discussion-community-list">
                                @foreach ($otherCommunities as $otherCommunity)
                                    <li>
                                        <a href="{{ route('categories.show', $otherCommunity) }}">
                                            <span class="discussion-community-list__seal" aria-hidden="true">{{ strtoupper(substr($otherCommunity->name, 0, 1)) }}</span>
                                            <span>r/{{ str_replace(' ', '', $otherCommunity->name) }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    <p class="discussion-sidebar__note">A community for thoughtful discussion and shared discoveries.</p>
                </aside>
            </div>
        </main>
    </body>
</html>
