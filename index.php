<?php 
 echo "Miau, Miau!";

 $gatinho = "Tom";
 $gatinha = "Mimi";
echo "<br>";
 echo "O gatinho se chama $gatinho e a gatinha se chama $gatinha.";

 $valor1 = 5;
 $valor2 = 3;
 $total = $valor1 + $valor2;
 echo "<br>";
 echo "O total é $total.";

 $nome = "Daniel";
 $sobrenome = "Muniz";
 echo "<br>";
 echo "Meu nome completo é $nome $sobrenome.";  

 echo "<br>";
 $estaComFome = true;
 if ($estaComFome) {
    echo "Hora de miar por comida!";
 } else {
    echo "Hora de tirar uma soneca.";
}
echo "<br>";
$idadeGato = 8;
if ($idadeGato > 7) {
    echo "Sênior";
} else {
    echo "Jovem";
}
echo "<br>";
$favoritos = ["Ratinho de borracha", "Caixa de papelão", "Catnip"];
echo $favoritos[1];

 function fazerCarinho($nomeGatinho) {
    return "{$nomeGatinho} está ronronando... Purrr!";
}
echo fazerCarinho("Mingau");
?>