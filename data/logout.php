<?php
session_start();
session_destroy();
header('Location: ../Users/main.php');