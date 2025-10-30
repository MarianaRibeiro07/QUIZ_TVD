<?php

$total_questions - $_SESSION['game']['total_questions']; 

$correct_answers = $_SESSION['game']['correct_answer'];

$incorrect_answers = $_SESSION['game']['incorrect_answers'];

?>


<div class="result-container">   
  
    <h1>Quiz de TVD</h1>
    <hr>  
   
    <h3>Total de Questoes: <strong class="result-value"><?= $total_questions?></strong> </h3>

  
    <h3>Respostas corretas: <strong class="result-value"><?= $correct_answers ?></strong></h3>

   
     <h3>Respostas erradas: <strong class="result-value"><?= $incorrect_answers ?></strong></h3>

     
    <div>
    <a href="index.php?route=start" class="btn btn secondary p-3 w-50">Jogar novamente</a>
    </div>
</div>