<?php
require 'Classes/Classes.php';

$cidades = $_GET['cidades'];

$heroi = str_replace(' ', '_', $_GET['mocinho']);
$mal = str_replace(' ', '_', $_GET['Vilao']);

$personagem = new $heroi();
$vilao = new $mal();

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personagens DC</title>
    <link rel="stylesheet" href="Personagens.css">
</head>
<body>

    <!-- <header class="header">
      <h1>Personagens DC</h1>
    </header> -->
   

    
     
    <div class= "Container">

    <h2 class = "name"><?php echo $heroi?></h2>
     <img src="Imagens/<?php echo $personagem->__get('img');?>.png"alt="Ícone de usuário">

     <div class = "atributos">
     <p class = "forca"><?php echo"<strong>Força: {$personagem->__get('forca')}</strong>"?></p>
     <p class = "defesa"><?php echo"<strong>Defesa: {$personagem->__get('defesa')}</strong>"?></p>
     <p class = "esquiva"><?php echo"<strong>Esquiva: {$personagem->__get('esquiva')}</strong>"?></p>
     <p class = "velocidade"><?php echo"<strong>Velocidade: {$personagem->__get('velocidade')}</strong>"?></p>
     <p class = "inteligencia"><?php echo "<strong> Inteligência: {$personagem->__get('inteligencia')}</strong>"?></p>
     <p class = "vida"><?php echo "<strong> Vida: {$personagem->__get('vida')}</strong>"?></p>
     </div>
    
    
   

     <div class = "Informacoes">
        <hr style="background-color:white ">
         <p class="Descricao"><?php echo"Descrição: {$personagem->__get('descricao')}"?></p>
          <hr style="background-color:white ">
         
          <h2>Ataque Especial:</h2>
         <div class="centro"> <p class="ataque"><?php echo $personagem->ataqueEspecial();?></p></div>
     </div>
    
    </div>

    <div class="container2">
      <h2 class = "name"><?php echo $mal?></h2>
     <img src="Imagens/<?php echo $vilao->__get('imagem');?>.png"alt="Ícone de usuário">

      <div class = "Classificacao">
     <p class = "forca"><?php echo"<strong>Força: {$vilao->__get('Forca')}</strong>"?></p>
     <p class = "defesa"><?php echo"<strong>Defesa: {$vilao->__get('Defesa')}</strong>"?></p>
     <p class = "esquiva"><?php echo"<strong>Esquiva: {$vilao->__get('Esquiva')}</strong>"?></p>
     <p class = "velocidade"><?php echo"<strong>Velocidade: {$vilao->__get('Velocidade')}</strong>"?></p>
     <p class = "inteligencia"><?php echo "<strong> Inteligência: {$vilao->__get('Inteligencia')}</strong>"?></p>
     <p class = "vida"><?php echo "<strong> Vida: {$vilao->__get('Vida')}</strong>"?></p>
     </div>

     
     <div class = "Informacoes2">
        <hr style="background-color:white ">
         <p class="Descricao"><?php echo"Descrição: {$vilao->__get('Descricao')}"?></p>
          <hr style="background-color:white ">
         
         <div class = atack>
        <h2>Ataque Especial:</h2>
         </div> 
         <div class="centralizar"> <p class="ataque"><?php echo $vilao->AtaqueEspecial();?></p></div>
     </div>

    </div>
   

   
</body>
</html>