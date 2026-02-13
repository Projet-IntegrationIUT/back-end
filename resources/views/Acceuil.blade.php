<!DOCTYPE html>
<html >
  <h1>SALUT <?php
  echo $a->value('nom_prenom'),'<p></p>';
  echo  $a->value('date_nais');
  $e=$a->value('id');
  ?></h1>
  <form method="POST"  action="/Notes">

      @csrf

<input type='hidden' value={{ $e }} name=id>
<button type=submit>  AFFICHER LES NOTES </button>
  </form>
      </html>
     