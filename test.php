<?php
    $hash = password_hash("password", PASSWORD_BCRYPT);
    if(password_verify("password", $hash)){
        echo "passwords match";
    }
