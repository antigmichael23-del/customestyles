<?php

include 'db.php';

if(isset($_POST['name'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $sql = "INSERT INTO contacts(name,email,message)
    VALUES('$name','$email','$message')";

    if(mysqli_query($conn,$sql)){
        echo "Message Sent Successfully!";
    } else {
        echo "Database Error";
    }

} else {

    echo "No Data Submitted";

}

?>