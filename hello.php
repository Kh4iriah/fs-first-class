<?php
/* 
DFP40443 : Full Stack Web Development
Activity : My First PHP Script
Name : Zaidatul
*/

//This line prints a message to the browser
echo "Hello World !";

$nama = "khairiah"; //string or text
$umur = 11;
$berat = 30.5;
$isStudent = true;

# You can also include HTML tags inside echo
echo "<h1>Welcome to Full Stack Web Development class</h1>";
echo "<br>";
echo "<h2>Selamat Datang $nama</h2>";

echo "<hr>";


//Display output
echo $umur ."<br>";
echo $berat ."<br>";
echo $isStudent;

echo "<hr>";
echo "Name $nama" ."<br>";
echo 'Name $nama';

define("SITE_URL", "https://pkt.mypolycc.edu.my");

echo "<hr>";
echo 'Thank you for visiting - ' . SITE_URL;

define("TAX_RATE", 0.06);

$itemName = "Laptop";
$price = 2500;

$totalTax = $price * TAX_RATE;
$totalPrice = $price + $totalTax;

echo "<hr>";
echo "Item : " . $price . "<br>";
echo "Base Price : RM " . $price . "<br>";
echo "Total with Tax: RM " . $totalPrice;

?>