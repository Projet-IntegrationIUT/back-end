<?php

namespace App\Http\Controllers;
use  App\Models\Note;
use Illuminate\Http\Request;

class NoteCon extends Controller
{
    
public function store(Request $request)
{   $erreur='note indisponible';

    $a=$request->input('id');
     
    
    $NotesCC=Note::where('etudiant_id',$a)
               ->where('type','CC')
               ->get();
                 
    $NotesSythese=Note::where('etudiant_id',$a)
               ->where('type','Synthese')
               ->get();
                 
    $NotesRatrapage=Note::where('etudiant_id',$a)
               ->where('type','Ratrapage')
               ->get();
  return view('Notes',compact('NotesRatrapage','NotesSythese'),compact('NotesCC'));
}}


