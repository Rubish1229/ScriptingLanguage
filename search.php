<?php
$names = ["Ram", "Shyam", "Hari", "Sita", "Gita"];

$key = $_POST['key'];

foreach($names as $n){
    if(stripos($n, $key) !== false){
        echo "<p>$n</p>";
    }
}
?>
