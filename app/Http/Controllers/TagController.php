<?php

namespace App\Http\Controllers;

use App\Http\Requests\TagFormRequest;
use App\Http\Requests\TagStoreRequest;
use App\Http\Requests\TagUpdateRequest;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tags = Tag::orderBy('id')->paginate(10);

        return view('tags.index', compact('tags'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tags.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TagStoreRequest $request)
    {
        $validatedData = $request->validated();
        $tag = Tag::create($validatedData);

        return redirect()->route('tags.index')->with('success', 'Tag created succesfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tag $tag)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tag $tag)
    {
        return view('tags.edit', compact('tag'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TagUpdateRequest $request, Tag $tag)
    {
        $validatedData = $request->validated();

        $tag->update($validatedData);

        return redirect()->route('tags.index')->with('success', 'Tag updated succesfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tag $tag)
    {
        if ($tag->tasks()->exists()) {
            // dd($tag->tasks()->count());
            return back()->with('error', 'This tag is assigned to tasks and cannot be deleted.');
        }

        $tag->delete();
        return redirect()->route('tags.index')->with('success', 'Tag deleted succesfully.');
    }
}
