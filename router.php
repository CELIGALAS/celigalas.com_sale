<?php

if (file_exists($_SERVER['REQUEST_URI'])) {
    return false;
}


include 'index.php';