<?php

include_once ("class/JsonHeader.php");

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

$returner = new JsonHeader;
$returner->data = $returnData;
$returner->returnJson ();

?>