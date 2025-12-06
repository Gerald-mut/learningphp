<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if(empty($_POST["name"])) {
        $errMsg="Name is required";
        echo $errMsg;
    }
    else {
        $name = htmlspecialchars($_POST["name"]);
        echo $name;
    }
}
