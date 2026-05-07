<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TermCondition;

class TermConditionController extends Controller
{
    public function index()
    {
        $terms = TermCondition::latest()->get();

        return view('admin.terms.index', compact('terms'));
    }

    public function create()
    {
        return view('admin.terms.form', [
            'term' => null
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
        ]);

        TermCondition::create([
            'title' => $request->title,
            'content' => $request->content,
            'is_active' => $request->is_active ?? 0,
        ]);

        return redirect()
            ->route('admin.terms.index')
            ->with('success', 'Terms berhasil dibuat');
    }

    public function edit(TermCondition $term)
    {
        return view('admin.terms.form', compact('term'));
    }

    public function update(Request $request, TermCondition $term)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
        ]);

        $term->update([
            'title' => $request->title,
            'content' => $request->content,
            'is_active' => $request->is_active ?? 0,
        ]);

        return redirect()
            ->route('admin.terms.index')
            ->with('success', 'Terms berhasil diupdate');
    }

    public function destroy(TermCondition $term)
    {
        $term->delete();

        return back()->with('success', 'Terms berhasil dihapus');
    }
}