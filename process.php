<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $phone = htmlspecialchars($_POST["phone"]);
    $address = htmlspecialchars($_POST["address"]);

    echo "
    <div style='width:450px;margin:40px auto;padding:20px;background:white;
    border-radius:10px;box-shadow:0 0 12px rgba(0,0,0,0.3);font-family:Arial;'>

        <h2 style='text-align:center;'>Submitted Details</h2>

        <p><strong>Name:</strong> $name</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Phone:</strong> $phone</p>
        <p><strong>Address:</strong> $address</p>

        <a href='index.html' 
        style='display:block;margin-top:20px;text-align:center;background:#1976D2;
        color:white;padding:10px;border-radius:5px;text-decoration:none;'>Go Back</a>
    </div>
    ";
}
?>
 