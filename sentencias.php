<?php
$numero ="123";
$tecto="hola que hace";
$numero="Buenos dias alegria";

echo $numero."a todos <br> <h1>";
print($tecto);
echo"</h1>";

$a[100] = "hola";
$a[100] = "A";
$a[100] = "12345";

$b=["a,1234, 12.12, 'texto'"];
$d=[1=>123,"A"=>789,"pos"=>"otro texto"];

echo "<table>";
foreach($d as $indice=>$valor){
echo "<tr><td>$indice</td><td>$valor</td></tr>";
}

$c=[1,[1,2,4,"abc",123],456,7];

for($i=0; $i<10; $i++){
    $e[$i]=$i+1;
}

print_r($a);
echo "<br>";
print_r($b);
echo "<br>";
print_r($c);
echo "<br>";
print_r($d);

$v1 =1234;
$v2=15;
$v3=$v1*$v2;

echo "<br>";
if($v3>1000){
    echo "es mayor a 1000";
}

echo "<br>"

?>