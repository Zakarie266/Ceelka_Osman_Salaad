<?php
 require_once __DIR__ . '/conn.php';
 require_once __DIR__ . '/libirary/functions.php';
    error_reporting(0);

   include 'backup_function.php';

      $server = 'localhost';
      $username = 'u682984824_va8Qg';
      $password = 'Cw!7vQ#2mL9@xR4$kN8pT6zH';
      $dbname = 'u682984824_WMBVe';

      
      backDb($server, $username, $password, $dbname);

      exit();
    

?>
