<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    // Display all movies
    public function index()
    {
        $movies = Movie::with('showtimes')->latest()->paginate(10);
        return view('movies.index', compact('movies'));
    }

    // Show single movie with showtimes
    public function show($id)
    {
        $movie = Movie::with('showtimes')->findOrFail($id);
        return view('movies.show', compact('movie'));
    }

    // Show create form
    public function create()
    {
        return view('movies.create');
    }

    // Store new movie
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'genre' => 'required|string',
            'duration' => 'required|integer',
            'rating' => 'nullable|numeric|min:0|max:5',
            'release_date' => 'required|date',
        ]);

        Movie::create($validated);
        return redirect()->route('movies.index')->with('success', 'Movie created successfully!');
    }

    // Show edit form
    public function edit($id)
    {
        $movie = Movie::findOrFail($id);
        return view('movies.edit', compact('movie'));
    }

    // Update movie
    public function update(Request $request, $id)
    {
        $movie = Movie::findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'genre' => 'required|string',
            'duration' => 'required|integer',
            'rating' => 'nullable|numeric|min:0|max:5',
            'release_date' => 'required|date',
        ]);

        $movie->update($validated);
        return redirect()->route('movies.index')->with('success', 'Movie updated successfully!');
    }

    // Delete movie
    public function destroy($id)
    {
        $movie = Movie::findOrFail($id);
        $movie->delete();
        return redirect()->route('movies.index')->with('success', 'Movie deleted successfully!');
    }
}