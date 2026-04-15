<?php
 $numero_premio = 3;
 $valor1 = 100;switch ( $numero_premio ) {
    case 1:
        $premio = 'uma casa';
        break;
    case 2:
        $premio = '40 mil reais em barras de ouro';
        break;
    case 3:
        $premio = 'um carro zero';
        break;
    case 4:
        $premio = 'uma bicicleta';
        break;
    case 5:
        $premio = 'um conjunto de panelas';
        break;
    default: 
      $premio = 'nada, infelizmente';
 }
 echo "Seu premio é: $premio.";





?>