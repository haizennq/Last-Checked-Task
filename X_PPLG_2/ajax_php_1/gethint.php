<?php
// Array with names
$a[] = "Aerist";
$a[] = "April";
$a[] = "Ahmad";
$a[] = "Carorine";
$a[] = "Dep";
$a[] = "Denis";
$a[] = "Dharma";
$a[] = "Devin";
$a[] = "Felix";
$a[] = "Fenny";
$a[] = "Forbe";
$a[] = "Gabriel";
$a[] = "Gearld";
$a[] = "Joshua";
$a[] = "John";
$a[] = "Valentino";
$a[] = "Juan";
$a[] = "Ryo";
$a[] = "Quin";
$a[] = "Keylen";
$a[] = "Nur azira";
$a[] = "Zanvil Kendew";
$a[] = "Jordan";
$a[] = "Samuel";
$a[] = "Jo calvin";
$a[] = "Regina";
$a[] = "Puspita";
$a[] = "Natan";
$a[] = "Radit";
$a[] = "Marvel";
$a[] = "Moshe";
$a[] = "Reynard";
$a[] = "Niko";


// get the q parameter from URL
$q = $_REQUEST["q"];

$hint = "";

// lookup all hints from array if $q is different from ""
if ($q !== "") {
  $q = strtolower($q);
  $len=strlen($q);
  foreach($a as $name) {
    if (stristr($q, substr($name, 0, $len))) {
      if ($hint === "") {
        $hint = $name;
      } else {
        $hint .= ", $name";
      }
    }
  }
}

// Output "no suggestion" if no hint was found or output correct values
echo $hint === "" ? "no suggestion" : $hint;
?>