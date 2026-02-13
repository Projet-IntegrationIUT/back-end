<?php

namespace App\Http\Controllers;
use  App\Models\Etudiant;
use  App\Models\User;
use Illuminate\Http\Request;
use Illuminate\support\Facades\Hash;
class EtudiantCon extends Controller
{
public function store(Request $request)
{   $erreur='mot de passe ou email incorect';

    $a=$request->input('u');
    $b=$request->input('u1');
    $exist=User::where('login',$a)
               ->first();
   if($exist&&Hash::check($b,$exist->password))
   {$a=Etudiant::Where('matricule',$a);
     return view('Acceuil',compact('a','exist'));}
   return view('welcome',compact('erreur')); 
}}
