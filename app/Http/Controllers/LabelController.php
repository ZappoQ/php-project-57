<?php

namespace App\Http\Controllers;

use App\Models\Label;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class LabelController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', Label::class);

        $labels = Label::orderBy('id')->paginate(15);

        return view('labels.index', compact('labels'));
    }

    public function create(): View
    {
        Gate::authorize('create', Label::class);

        return view('labels.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Label::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:labels,name'],
            'description' => ['nullable', 'string'],
        ], [
            'name.unique' => __('flash.label.name_taken'),
        ]);

        Label::create($validated);

        flash(__('flash.label.created'))->success();

        return redirect()->route('labels.index');
    }

    public function edit(Label $label): View
    {
        Gate::authorize('update', $label);

        return view('labels.edit', compact('label'));
    }

    public function update(Request $request, Label $label): RedirectResponse
    {
        Gate::authorize('update', $label);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:labels,name,'.$label->id],
            'description' => ['nullable', 'string'],
        ], [
            'name.unique' => __('flash.label.name_taken'),
        ]);

        $label->update($validated);

        flash(__('flash.label.updated'))->success();

        return redirect()->route('labels.index');
    }

    public function destroy(Label $label): RedirectResponse
    {
        Gate::authorize('delete', $label);

        if ($label->tasks()->exists()) {
            flash(__('flash.label.delete_failed'))->error();

            return redirect()->route('labels.index');
        }

        $label->delete();

        flash(__('flash.label.deleted'))->success();

        return redirect()->route('labels.index');
    }
}
