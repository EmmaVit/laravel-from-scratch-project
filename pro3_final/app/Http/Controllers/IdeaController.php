<?php

namespace App\Http\Controllers;

use App\Actions\CreateIdea;
use App\Http\Requests\StoreIdeaRequest;
use App\IdeaStatus;
use App\Models\Idea;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class IdeaController extends Controller
{
    /**
     * Display a listing of the current user's ideas, with optional status filtering.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $status = $request->query('status');

        // Only filter by status if the query string matches one of our valid IdeaStatus values
        $ideas = $user->ideas()
            ->with('steps')
            ->when(
                in_array($status, IdeaStatus::values()),
                fn ($query) => $query->where('status', $status)
            )
            ->latest()
            ->get();

        return view('idea.index', [
            'ideas' => $ideas,
            'statusCounts' => Idea::statusCounts($user),
        ]);
    }

    /**
     * Store a newly created idea in the database using our CreateIdea action class.
     */
    public function store(StoreIdeaRequest $request, CreateIdea $action): RedirectResponse
    {
        $action->handle($request->safe()->all());

        return to_route('idea.index')->with('success', 'Idea created!');
    }

    /**
     * Display the specified idea.
     */
    public function show(Idea $idea): View
    {
        // Make sure users can only view their own ideas
        abort_unless($idea->user_id === Auth::id(), 403);

        $idea->load('steps');

        return view('idea.show', [
            'idea' => $idea,
        ]);
    }

    /**
     * Update the specified idea in the database.
     */
    public function update(Request $request, Idea $idea): RedirectResponse
    {
        abort_unless($idea->user_id === Auth::id(), 403);

        $validated = $request->validateWithBag('editIdea', [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(IdeaStatus::values())],
            'image' => ['nullable', 'image', 'max:5120'],
            'links' => ['nullable', 'array'],
            'links.*' => ['nullable', 'url', 'max:255'],
        ]);

        $data = [
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
            'links' => array_values(array_filter($validated['links'] ?? [])),
        ];

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('ideas', 'public');
        }

        $idea->update($data);

        return to_route('idea.show', $idea)->with('success', 'Idea updated!');
    }

    /**
     * Remove the specified idea from the database.
     */
    public function destroy(Idea $idea): RedirectResponse
    {
        abort_unless($idea->user_id === Auth::id(), 403);

        $idea->delete();

        return to_route('idea.index')->with('success', 'Idea deleted.');
    }
}
