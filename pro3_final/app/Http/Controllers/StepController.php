<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use App\Models\Step;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StepController extends Controller
{
    /**
     * Add a new step (to-do item) to an idea.
     */
    public function store(Request $request, Idea $idea): RedirectResponse
    {
        abort_unless($idea->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'description' => ['required', 'string', 'max:255'],
        ]);

        $idea->steps()->create([
            'description' => $validated['description'],
            'completed' => false,
        ]);

        return back()->with('success', 'Step added!');
    }

    /**
     * Toggle a step's completed state.
     */
    public function update(Step $step): RedirectResponse
    {
        abort_unless($step->idea->user_id === Auth::id(), 403);

        $step->update([
            'completed' => ! $step->completed,
        ]);

        return back();
    }

    /**
     * Delete a step.
     */
    public function destroy(Step $step): RedirectResponse
    {
        abort_unless($step->idea->user_id === Auth::id(), 403);

        $step->delete();

        return back()->with('success', 'Step removed.');
    }
}
