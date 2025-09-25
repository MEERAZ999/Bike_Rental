<?php
$host='localhost';
$db='bikerental_esewa';
$user='bikerental_esewa';
$password='12345678';


$conn = new mysql ($host,$bd,$user,$password);
if($conn ->connecr-error)
{
    echo='Failed to connect to mysql'. $conn ->connecr-error;
    exit;
}