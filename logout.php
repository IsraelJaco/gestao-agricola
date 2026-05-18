<?php

session_start();

// destruir todas as sessões
session_unset();

session_destroy();

// redirecionar
header("Location: login.php");
exit();

?>