<?php
abstract class Heroi{

    public $forca , $defesa , $esquiva , $inteligencia , $vida , $descricao  , $img;

    public function ataqueComum(){echo('Ataque Comum (60) <br>');}
          public function defender(){echo('Defender (40) <br>');}
        public function esquivar(){echo('Esquivar (55) <br>');}
        public function fugir(){echo('Fugir (-25) <br>');}
      
          public function __set($atributo, $valor) {
        $this->$atributo = $valor;
    }
    public function __get($atributo) {
        return $this->$atributo;
    }
}


class Superman extends Heroi {
    public $forca = 180;
    public $defesa = 100;
    public $esquiva = 110;
    public $velocidade = 130;
    public $inteligencia = 80;
    public $vida = 150;
    public $img = 'Superman01';
    public $descricao = 'Filho de kripton , Vindo a Terra para proteger a Humanidade e ser a esperança para os Humanos.';
 
    public function ataqueEspecial() {
        echo 'Visão Lazer (180)';
      
    }
}


class Batman extends Heroi {
    public $forca = 70;
    public $defesa = 100;
    public $esquiva = 90;
    public $velocidade = 47 ;
    public $inteligencia = 95;
    public $vida = 90;
    public $img = 'Batman01';
    public $descricao = ' Guardião de Gotham City se veste de morcego para amendontrar seus inimigos e usa sua estratégia e seu preparo para combater o crime.';
 
    public function ataqueEspecial() {
        echo 'Noite Dos Morcegos (100)';
      
    }
}

class Mulher_Maravilha extends Heroi {
    public $forca = 87;
    public $defesa = 90;
    public $esquiva = 70;
    public $velocidade = 50;
    public $inteligencia = 40;
    public $vida = 98;
    public $img = 'Mulher_Maravilha01';
    public $descricao = 'Uma amazona com forças de uma semi-deusa usa suas habilidades e força para combater os inimigos e proteger a Humanidade.';
 
    public function ataqueEspecial() {
        echo 'Chicote Da Verdade (130)';
      
    }
}



class Flash extends Heroi {
    public $forca = 87;
    public $defesa = 90;
    public $esquiva = 80;
    public $velocidade = 150;
    public $inteligencia = 93;
    public $vida = 100;
    public $img = 'Flash01';
    public $descricao = 'O Super Velocista Flash usa da sua Velocidade vinda da força de aceleração  para combater os inimigos e defender o mundo.';
 
    public function ataqueEspecial() {
        echo 'Soco Super Sônico (140)';
      
    }
}

class Cyborg extends Heroi {
    public $forca = 77;
    public $defesa = 80;
    public $esquiva = 70;
    public $velocidade = 55;
    public $inteligencia = 94;
    public $vida = 70;
    public $img = 'Cyborg01';
    public $descricao = 'Metate homem e metade máquina Cyborg usa mente tecnológica para se fortelecer em batalhas e se coração humano para agir.';
 
    public function ataqueEspecial() {
        echo 'Canhão Sônico (110)';
      
    }
}

class Lanterna_Verde extends Heroi {
    public $forca = 85;
    public $defesa = 80;
    public $esquiva = 70;
    public $velocidade = 65;
    public $inteligencia = 44;
    public $vida = 92;
    public $img = 'Lanterna01';
    public $descricao = 'Membro da tropa dos Lanternas Verdes Hall Jordan foi escolhido por 1 anel que da ele poderes para proteger a galáxia e combater os inimigos.';
 
    public function ataqueEspecial() {
        echo 'Metralhadora (105)';
      
    }
}

class Aquaman extends Heroi {
    public $forca = 75;
    public $defesa = 60;
    public $esquiva = 70;
    public $velocidade = 55;
    public $inteligencia = 24;
    public $vida = 82;
    public $img = 'Aquaman';
    public $descricao = 'Rei De Atlântis e como atlântico Aquaman usa seus poderes e suas habilidades para proteger os oceanos e a Terra.';
 
    public function ataqueEspecial() {
        echo 'Onda Gigante (100)';
      
    }
}

class Senhor_Destino extends Heroi {
    public $forca = 55;
    public $defesa = 60;
    public $esquiva = 40;
    public $velocidade = 35;
    public $inteligencia = 54;
    public $vida = 62;
    public $img = 'Destino01';
    public $descricao = 'Mestre das artes místicas com os poderes do seu elmo , Destino protege o mundo mistico de forças ocultas.';
 
    public function ataqueEspecial() {
        echo 'Ilusão Global (108)';
      
    }
}

class Shazam extends Heroi {
    public $forca = 91;
    public $defesa = 88;
    public $esquiva = 70;
    public $velocidade = 77;
    public $inteligencia = 24;
    public $vida = 92;
    public $img = 'Shazam01';
    public $descricao = 'Billy é 1 jovem de 10 anos que ao falar a palavra (Shazam) ativa os poderes de semi-deus concebidos de um mago.';
 
    public function ataqueEspecial() {
        echo 'Chuva De Raios (120)';
      
    }
}

class Arqueiro_Verde extends Heroi {
    public $forca = 31;
    public $defesa = 28;
    public $esquiva = 40;
    public $velocidade = 27;
    public $inteligencia = 24;
    public $vida = 62;
    public $img = 'Arqueiro01';
    public $descricao = 'Com arco e flechas em mãos o arqueiro verde faz justiça com as própias mãos e protege a cidade de starlem city.';
 
    public function ataqueEspecial() {
        echo 'Chuva De Flechas Esplosivas (70)';
      
    }
}

class Cacador_De_Marte extends Heroi {
    public $forca = 81;
    public $defesa = 78;
    public $esquiva = 70;
    public $velocidade = 67;
    public $inteligencia = 54;
    public $vida = 90;
    public $img = 'Cacador01';
    public $descricao = 'Vindo do Planeta Marte Procurou refugiu na Terra onde aprendeu os costumes humanos compaixão e justiça então usa suas habilidades para defender a humanidade de ameaças.';
 
    public function ataqueEspecial() {
        echo 'Intangivel (80)';
      
    }
}

class Mulher_Gaviao extends Heroi {
    public $forca = 61;
    public $defesa = 58;
    public $esquiva = 60;
    public $velocidade = 85;
    public $inteligencia = 38;
    public $vida = 85;
    public $img = 'Gaviao01';
    public $descricao = 'Vinda do Egito Shiera Recebeu Assas e poderes do Deus Orus e usa esse dom para proteger a humanidade.';
 
    public function ataqueEspecial() {
        echo 'Ataque do Cèu (80)';
      
    }
}

class Ravena extends Heroi {
    public $forca = 71;
    public $defesa = 68;
    public $esquiva = 60;
    public $velocidade = 55;
    public $inteligencia = 48;
    public $vida = 95;
    public $img = 'Ravena01';
    public $descricao = 'Filha do demônio Trygon Ravena herdou algumas habilidades ocultas de seu pai , porém usa essas habilidades para proteger a humanidade.';
 
    public function ataqueEspecial() {
        echo 'Fúria Do Demônio (95)';
      
    }
}

class Supergril extends Heroi {
    public $forca = 120;
    public $defesa = 98;
    public $esquiva = 100;
    public $velocidade = 110;
    public $inteligencia = 48;
    public $vida = 110;
    public $img = 'Supergril';
    public $descricao = 'Prima de Superman é mais uma filha do planeta Kripton que veio a Terra para proteger a humanidade.';
 
    public function ataqueEspecial() {
        echo 'Sopro Cogelante (125)';
      
    }
}

class Asa_Noturna extends Heroi {
    public $forca = 60;
    public $defesa = 78;
    public $esquiva = 70;
    public $velocidade = 40;
    public $inteligencia = 88;
    public $vida = 70;
    public $img = 'Asa01';
    public $descricao = 'Dick Grayson abondonou seu manto de Robin e o Batman e agora veste a roupa de Asa Noturna e combate o crime .';
 
    public function ataqueEspecial() {
        echo 'Bastão Elétrico (95)';
      
    }
}

abstract class Vilao{

    public $Forca , $Defesa , $Esquiva ,$Velocidade , $Inteligencia , $Vida , $Descricao  , $imagem;

    public function ataqueComum(){echo('Ataque Comum (60) <br>');}
          public function defender(){echo('Defender (40) <br>');}
        public function esquivar(){echo('Esquivar (55) <br>');}
        public function fugir(){echo('Fugir (-25) <br>');}
      
          public function __set($valores, $valor) {
        $this->$valores = $valor;
    }
    public function __get($valores) {
        return $this->$valores;
    }
}

class Coringa extends Vilao{
    public $Forca = 58;
    public $Defesa = 37;
    public $Esquiva = 23;
    public $Velocidade = 37;
    public $Inteligencia = 30;
    public $Vida = 98;
    public $imagem = 'Coringa';
    public $Descricao = 'Louco e Psicotico vem causando caos na cidade de Gotham City e Tirando o sono do Batman.';

    public function AtaqueEspecial() {
        echo 'Morrer de Rir (100)';
      
    }
}

class Lex_Luthor extends Vilao{
    public $Forca = 68;
    public $Defesa = 87;
    public $Esquiva = 43;
     public $Velocidade = 67;
    public $Inteligencia = 130;
    public $Vida = 68;
    public $imagem = 'Lex_Luthor';
    public $Descricao = 'Gênio Biliónario que usa Inteligência e Recursos para Derrotar e Humilhar o Superman.';

    public function AtaqueEspecial() {
        echo 'Canhão de kriptonita (105)';
      
    }
}

class Mulher_Gato extends Vilao{
    public $Forca = 48;
    public $Defesa = 65;
    public $Esquiva = 73;
    public $Velocidade = 67;
    public $Inteligencia = 30;
    public $Vida = 90;
    public $imagem = 'Mulher_Gato';
    public $Descricao = 'Ladra da Cidade de Gotham City , Celina vive uma vida de Liberdade e Idepêndencia causando Terror em Gotham City.';

    public function AtaqueEspecial() {
        echo 'Garras Felinas (85)';
      
    }
}


class Exterminador extends Vilao{
    public $Forca = 68;
    public $Defesa = 75;
     public $Velocidade = 47;
    public $Esquiva = 73;
    public $Inteligencia = 50;
    public $Vida = 80;
    public $imagem = 'Exterminador';
    public $Descricao = 'Mercenário habilidoso Slade Wilson vem matando pessoas em troca de dinheiro não importa quem seja o seu alvo.';

    public function AtaqueEspecial() {
        echo 'Corte Fatal (95)';
      
    }
}

class Lobo extends Vilao{
    public $Forca = 88;
    public $Defesa = 45;
    public $Velocidade = 57;
    public $Esquiva = 73;
    public $Inteligencia = 20;
    public $Vida = 120;
    public $imagem = 'Lobo';
    public $Descricao = 'Mercenário Intergalacteo vem causando caos na Galáxia com seus trabalhos caçando seres vivos que estão na sua lista.';

    public function AtaqueEspecial() {
        echo 'Gancho da morte (105)';
      
    }
}

class Adao_Negro extends Vilao{
    public $Forca = 110;
    public $Defesa = 65;
    public $Velocidade = 77;
    public $Esquiva = 33;
    public $Inteligencia = 60;
    public $Vida = 80;
    public $imagem = 'Adao_Negro';
    public $Descricao = 'Adão Negro de Kendac é 1 vilão cheio de ego e astúcia sempre querendo provar que o melho naquilo que faz .';

    public function AtaqueEspecial() {
        echo 'O rei de kendac (125)';
      
    }
}

class Flash_Reverso extends Vilao{
    public $Forca = 70;
    public $Defesa = 95;
    public $Velocidade = 117;
    public $Esquiva = 85;
    public $Inteligencia = 94;
    public $Vida = 90;
    public $imagem = 'Flash_Reverso01';
    public $Descricao = 'O maior inimigo de Flash , vem viajando no tempo causando caos nas linhas temporais para acabar com a vida de flash e se tornar o melhor velocista .' ;

    public function AtaqueEspecial() {
        echo 'Vibração Fatal (100)';
      
    }
}

class Arraia_Negra extends Vilao{
    public $Forca = 65;
    public $Defesa = 45;
    public $Velocidade = 77;
    public $Esquiva = 55;
    public $Inteligencia = 74;
    public $Vida = 80;
    public $imagem = 'Arraia_Negra';
    public $Descricao = 'O maior inimigo dos oceanos tem como objetivo tomar posse de todos os oceanos da Terra e para isso está disposto a qualquer coisa .';

    public function AtaqueEspecial() {
        echo 'Ferrão de Áraia (90)';
      
    }
}

class Sinestro extends Vilao{
    public $Forca = 80;
    public $Defesa = 45;
    public $Velocidade = 47;
    public $Esquiva = 75;
    public $Inteligencia = 54;
    public $Vida = 78;
    public $imagem = 'Sinestro';
    public $Descricao = 'Ex membro da tropa dos lanterna verdes , sinestro encontrou outra energia para travar suas batalhas a energia do medo e usa a cor amarela .';

    public function AtaqueEspecial() {
        echo 'Sinta o Medo (115)';
      
    }
}


class Arlequina extends Vilao{
    public $Forca = 50;
    public $Defesa = 45;
    public $Velocidade = 37;
    public $Esquiva = 65;
    public $Inteligencia = 34;
    public $Vida = 68;
    public $imagem = 'Arlerquina';
    public $Descricao = 'Junto ao seu Parceiro Coringa ambos vem causando caos na cidade de Gotham city vivendo uma linda locura de amor .';

    public function AtaqueEspecial() {
        echo 'Loucura de Amor(95)';
      
    }
}





?>