<?php

namespace App\Http\Controllers;

use App\Models\Label;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LabelController extends Controller
{
    public function index(): View
    {
        $labels = Label::all();

        return view('labels.index', compact('labels'));
    }

    public function create(): View
    {
        return view('labels.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:labels,name'],
            'description' => ['nullable', 'string'],
        ], [
            'name.unique' => 'Метка с таким именем уже существует',
        ]);

        Label::create($validated);

        flash('Метка успешно создана')->success();

        return redirect()->route('labels.index');
    }

    public function edit(Label $label): View
    {
        return view('labels.edit', compact('label'));
    }

    public function update(Request $request, Label $label): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:labels,name,'.$label->id],
            'description' => ['nullable', 'string'],
        ], [
            'name.unique' => 'Метка с таким именем уже существует',
        ]);

        $label->update($validated);

        flash('Метка успешно изменена')->success();

        return redirect()->route('labels.index');
    }

    public function destroy(Label $label): RedirectResponse
    {
        if ($label->tasks()->exists()) {
            flash('Не удалось удалить метку')->error();

            return redirect()->route('labels.index');
        }

        $label->delete();

        flash('Метка успешно удалена')->error();

        return redirect()->route('labels.index');
    }
}
