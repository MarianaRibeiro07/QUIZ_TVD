<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $total_questions = intval($_POST['text_total_questions']) ?? 10;

    prepare_game($total_questions);

    header('Location: index.php?route=game');
    exit; 
}


function prepare_game($total_questions)
{
 
    global $capitals;
    $ids = [];

   
    while (count($ids) < $total_questions) {
     
        $id = rand(0, count($capitals) - 1);

        if (!in_array($id, $ids)) {
            $ids[] = $id;
        }
    }

    $questions = [];
    foreach ($ids as $id) {

     
        $answers = [];

        $answers[] = $id;

      
        while (count($answers) < 3) {
            $tmp = rand(0, count($capitals) - 1);
          
            if (!in_array($tmp, $answers)) {
                $answers[] = $tmp;
            }
        }

   
        shuffle($answers);

        $questions[] = [
            'question' => $capitals[$id][0],   
            'correct_answer' => $id,          
            'answers' => $answers            
        ];
    }

    
    $_SESSION['questions'] = $questions;


    $_SESSION['game'] = [
        'total_questions' => $total_questions, 
        'current_question' => 0,               
        'correct_answers' => 0,                
        'incorrect_answers' => 0,             
    ];
}


?>

<div class="container">
    <div class="row">
        <!-- Titulo principal -->
         <h1>Quiz de TVD</h1
         <hr>
         <!-- Formulario para o usuario definir o numero de questoes e iniciar o jogo -->

         <form action="index.php?route=start"method="post">
            <!-- Pergunta sobre o numero de questoes, com um campo de input de tipo number -->
             <h3><label for="text_total_questions" class="form-laber">Numero de questões:
             </label>
            <!-- O valor inicial é de 10, o minimo é 1 e o maximo é 20 --> 
            <input type="number" class="form-control" id="text_total_questions" name="text_total_questions" value="10" min="1" max="20"> </h3>

            <!-- Botão para submeter o formulario e iniciar o jogo -->
             <div>
                <button type="submit" class="btn">Iniciar</button>
             </div>
         </form>
    </div>
</div>