<?php

require_once ("class/JsonHeader.php");
require_once ("class/Logger.php");

$returnData = [
  "Title" => "How to do OOP in PHP",
  "Author" => "Generous Internet Users",
  "Content" => [
    "Preface",
    "Introduction",
    "So You Want to Object-Orientate Your PHP",
    "Prerequisites",
    "What is OOP",
    "What are Classes and Objects",
    "How to put into practice",
    "Troubleshooting",
    "Maintennance",
    "Feedback and Complains",
    "Copyright Notices",
  ],
  "ISBN" => "1234-5678-9012",
  "Publisher" => "Learning Matrix",
  "Release Date" => [
    "Year" => "2015",
    "Month" => "03",
    "Date" => "29",
    "Hour" => "23",
    "Minute" => "59",
    "Second" => "59",
  ],
];

$log = new Logger ("index.log");
$log->write ("Title: " . $returnData["Title"]);
$log->write ("Author: " . $returnData["Author"]);
$log->write ("ISBN: " . $returnData["ISBN"]);
$log->write ("Publisher: " . $returnData["Publisher"]);
$log->write ("Year: " . $returnData["Release Date"]["Year"]);

$returner = new JsonHeader;
// $returner->whatAmI ();
$returner->data = $returnData;
$returner->returnJson ();

?>