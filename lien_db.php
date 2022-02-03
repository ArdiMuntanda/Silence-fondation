<?php try
{
	$bdd= new PDO('mysql: host= localhost; dbname=u759399243_silence; charset=utf8', 'u759399243_sophos', 'Silence250', array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));}
catch (Exception $e)
{
	die('Erreur : '.$e->getMessage());
}

?>