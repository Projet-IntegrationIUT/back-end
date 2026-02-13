<?php
use App\Http\Controllers\NoteCon;
use App\Http\Controllers\EtudiantCon;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $erreur='';
    return view('welcome',compact('erreur'));
});
Route::post('/Acceuil',[EtudiantCon::class,'store']);
Route::get('/passwordOublié', function () {
    $erreur='';
    return view('passwordOublié',compact('erreur'));
});
Route::post('/Notes',[NoteCon::class,'store']);
?>