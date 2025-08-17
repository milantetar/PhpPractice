<?php
    $username = "string milab";
    $Phone =" +91-94294756354 ";

$username = strtolower($username);
$username = strtoupper($username);
$username = trim($username);
$username = str_pad($username,15, "0");
$username = str_replace("-", "", $Phone);
$username = strrev($username);
$username = str_shuffle($username);
$username = strcmp($username, $Phone);
$username = strpos ($Phone, "+91");
$username = substr($username, 0, 5);
$username = explode(",", $username);
$username = implode("-",$username);
echo $username;

