<?php

require_once ("class/JsonHeader.php");
require_once ("class/Logger.php");
require_once ("class/FileIO.php");
require_once ("class/HtmlPrinter.php");

$jsonfile = new FileIO ("data/bookdata.json");
$jsondata = json_decode ($jsonfile->toString (), true);

$logger = new Logger ("index.log");
$logger->log ("START");
/*
foreach ($jsondata["Books"] as $book)
{
  $logger->log ("Title: " . $book["Title"]);
  $logger->log ("Author: " . $book["Author"]);
  $logger->log ("ISBN: " . $book["ISBN"]);
  $logger->log ("Publisher: " . $book["Publisher"]);
  $logger->log ("Year: " . $book["Release Date"]["Year"]);
  $logger->log ("-------", false);
}
$logger->log ("=======", false);
*/

// $returner = new JsonHeader;
// $returner->data = $jsondata;
// $returner->returnJson ();

$logfile = new FileIO ("data/yada.txt");
$htmler = new HtmlPrinter;
$htmler->write ('body { font-family: Arial, Helvetica, sans-serif; color: #002a5b; }', 'style', null, false);
$htmler->write ('Object Oriented PHP', '<h1>');
$htmler->write ($logfile->toString (), 'div', ['class' => 'file-content', 'id' => 'yada']);

$logger->log ("DONE");
?>