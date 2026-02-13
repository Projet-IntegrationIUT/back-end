<!DOCTYPE html>
<html >
   <form method="POST"  action="/Acceuil">
      @csrf
    <input name="u" type=text>
    <input name="u1" type=text>
    <button type=submit>next</button>
   </form>
  
   <a href={{"/passwordOublié"}}>mot de passe oublié</a>
    
   <?php
   if($erreur)
   echo $erreur;
   ?>
</html>
