<!-- Using jQuery AJAX (POST method), send form data (student name and 
age) to a PHP file and display
 the response message on the same page without refreshing. -->

<?php
    $name=$_POST['stdName'];
    $age=$_POST['stdAge'];

    echo "student : $name & age : $age added successfully!"; 

?>
