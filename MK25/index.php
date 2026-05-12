<!-- 1. -->
<!-- ZD1 -->
<?php
  $n = "Jan";
  $a = 25;
  $c = "Polska";
  echo "Nazywam się $name, mam $age lat i mieszkam w $country.";
?>

<!-- ZD2 -->
<?php
$wid = 8;
$hei = 5;

$ar = $wid * $hei;

echo "Pole prostokąta wynosi: " . $ar;
?>

<!-- ZD3 -->
<?php
$zm1 = 10;

$zm2 = $zm1 + 1;

echo "wynik: " . $zm2;
?>

<!-- ZD4 -->
<?php
$isMember = false;

var_dump($isMember);
?>

<!-- ZD5 -->
<?php
$zm3 = 50
$zm4 = 4

$wyn1 = $zm3 + $zm4
$wyn2 = $zm3 - $zm4
$wyn3 = $zm3 * $zm4
$wyn4 = $zm3 / $zm4

echo "suma: " . $wyn1 . "<br>"
echo "róznnica: " . $wyn2 . "<br>"
echo "iloczyn: " . $wyn3 . "<br>"
echo "reszta: " . $wyn4 . "<br>"
?>


<!-- 2. -->
<!-- ZD2 -->
<?php
$temp = -5;

if ($temp > 0) {
    echo "Temperatura ($temp) jest dodatnia.";
} elseif ($temp < 0) {
    echo "Temperatura ($temp) jest ujemna.";
} else {
    echo "Temperatura wynosi zero.";
}
?>
<!-- ZD3 -->
<?php
$col = "red";

switch ($col) {
    case "red":
        echo "czerwony";
        break;
    case "green":
        echo "zielony";
        break;
    case "blue":
        echo "niebieski";
        break;
    default:
        echo "inny kolor";
        break;
}
?>
<!-- ZD4 -->
