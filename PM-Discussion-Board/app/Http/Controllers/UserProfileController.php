<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\View\View;

class UserProfileController extends Controller
{
    public function show(User $user): View
    {
        $user->loadCount([
            'threads',
            'replies' => function (Builder $query): void {
                $query->withTrashed();
            },
        ]);

        $threads = $user->threads()
            ->with([
                'user',
                'category',
                'tags',
                'votes' => function (HasMany $query): void {
                    $query->where('user_id', auth()->id());
                },
            ])
            ->withCount([
                'replies' => function (Builder $query): void {
                    $query->withTrashed();
                },
            ])
            ->withSum('votes', 'vote_type')
            ->latest()
            ->paginate(10);

        return view('users.profile', compact('user', 'threads'));
    }
}
