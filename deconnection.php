<?php
session_start();      // OBLIGATOIRE
session_unset();      // Vide la session
session_destroy();    // Détruit la session
header("Location: index.php");
exit;
