<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;

class NoteController extends Controller
{
 public function index()
    {
        $notes = Note::all();
        return view('dashboard', compact('notes'));
    }


    public function create()
    {
        return view('partial.create'); 
    }

  
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

        Note::create([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect('/dashboard');
    }
    public  function edit(string $id){
    $note   = Note::find($id);
    return view('partial.edit', compact('note'));
    }

    public function update(Request $request, string $id)
    {
     $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);
        $note = Note::find($id);
        $note->update($request->all());

        return redirect('/dashboard');
    }

public function destroy(string $id)
{
    $note = Note::find($id);

 

    $note->delete();

    return redirect('/dashboard');
}
}


