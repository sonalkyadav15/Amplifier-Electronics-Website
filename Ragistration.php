<?php

    //server connection database
    require_once __DIR__ . '/config/database.php';
    $dbname = "registration";
    
    // Create connection
    $conn = mysqli_connect($servername, $username, $password, $dbname);
    // Check connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $firstname = $_POST["firstname"] ;
    $lastname = $_POST['lastname'] ;
    $email = $_POST['email'];
    $password = $_POST['password01'];
    $gender = $_POST['gender'];
    $state = $_POST['state'];
    $lang = $_POST['lang'];

    $sql = "insert into registration (`firstname`, `lastname`, `email`, `password`, `gender`,`state`,`lang`) VALUES ('".$firstname."', '".$lastname."', '".$email."', '".$password."', '".$gender."', '".$state."', '".$lang."');";

    if (mysqli_query($conn, $sql)) {
        echo "New record created successfully";
      } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
      }
      
     mysqli_close($conn);
?>

