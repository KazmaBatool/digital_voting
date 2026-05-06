<?php
$conn = new mysqli("localhost", "root", "", "digital_voting");
session_start();
function sendESP($cmd){
    $url = 'http://localhost:5000/esp_command';
    $data = http_build_query(['cmd' => $cmd]);
    $options = ['http' => ['method' => 'POST', 'header' => "Content-type: application/x-www-form-urlencoded", 'content' => $data]];
    @file_get_contents($url, false, stream_context_create($options));
}
?>