<?php
include 'functions.php';


    if (isset($_GET['function'])) {
        $functionName = $_GET['function'];

        if (function_exits($functionName)){
            $result = $functionName();
            echo $result;
        }else{
            echo "Function does not exist";
        }
    } else{
        echo "No function specified";
    }