<?php

if (!defined('USER1')) define('USER1', 'root');
if (!defined('PASS1')) define('PASS1', 'root');
if (!defined('DSN1')) define('DSN1', 'mysql:host=localhost;dbname=ETUDIANTS');

try {
    $mysql = new PDO(DSN1, USER1, PASS1);
    $mysql->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    try {
        $mysql = new PDO(DSN1, USER1, '');
        $mysql->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e2) {
        print "Erreur de connexion Ã  la base de donnÃ©es ! : " . $e2->getMessage() . "<br/>";
        die();
    }
}
?>
