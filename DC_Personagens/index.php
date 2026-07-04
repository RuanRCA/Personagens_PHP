<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personagens DC</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
 
    <h2>Crie o seu Personagem</h2>
   
    <img src="Imagens/DC-removebg-preview.png" class="logo">
   
      <form action="Personagens.php" method="GET" class="forms">
        <div class="forms">
           <select name="mocinho" id="mocinho" class="form-control">
                    <option value="0">Selecione 1 Héroi:</option>
                    <option value="Superman">Superman</option>
                    <option value="Batman">Batman</option>
                    <option value="Mulher_Maravilha">Mulher Maravilha</option>
                    <option value="Flash">Flash</option>
                    <option value="Cyborg">Cyborg</option>
                    <option value="Lanterna_Verde">Lanterna Verde</option>
                    <option value="Aquaman">Aquaman</option>
                    <option value="Senhor_Destino">Senhor Destino</option>
                    <option value="Shazam">Shazam</option>
                    <option value="Arqueiro_Verde">Arqueiro Verde</option>
                    <option value="Cacador_De_Marte">Caçador De Marte</option>
                    <option value="Mulher_Gaviao">Mulher Gavião</option>
                     <option value="Ravena">Ravena</option>
                    <option value="Supergril">Supergril</option>
                    <option value="Asa_Noturna">Asa Noturna</option>
                       </select> <br>
 
      <br>  <select name="cidades" id="cidades" class="form-control">
                    <option value="0">Selecione a cidade:</option>
                    <option value="Gotham_City">Gotham City</option>
                    <option value="Metropolis">Metropolis</option>
                    <option value="Star_City">Star City</option>
                    <option value="Starlem_City">Starlem City</option>
                    <option value="Themyscira">Themyscira</option>
                  </select>  <br>  
 
          <br>  <select name="Vilao" id="Vilao" class="form-control">
                    <option value="0">Selecione 1 Vilão:</option>
                    <option value="Coringa">Coringa</option>
                    <option value="Lex_Luthor">Lex Luthor</option>
                    <option value="Mulher_Gato">Mulher Gato</option>
                    <option value="Exterminador">Exterminador</option>
                    <option value="Lobo">Lobo</option>
                    <option value="Adao_Negro">Adão Negro</option>
                    <option value="Flash_Reverso">Flash Reverso</option>
                    <option value="Arraia_Negra">Árraia Negra</option>
                    <option value="Sinestro">Sinestro</option>
                    <option value="Arlequina">Arlequina</option>
                  </select>  <br>  
                 
                   <button class=" btnCriar "
                  type="submit">Duelar</button>
 
                      <!-- <a href="Personagens.php" class="btnCriar">Duelar</a> -->
 
        </div>
       
           
      </form>
    </div>
</body>
</html>