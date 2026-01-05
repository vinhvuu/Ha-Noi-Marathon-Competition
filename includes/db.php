<?php
$conn = new mysqli("localhost","root","Vinhmaxdz192005@","hanoi_marathon");
if($conn->connect_error) die("Lỗi kết nối CSDL");
session_start();
