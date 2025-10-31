<?php
// Начальне данные
$host = 'localhost';

$user = 'root';
$password = '';
$dbname = 'school';
// link base
$link = mysqli_connect($host, $user, $password, $dbname);
// try excelend
if (!$link) {
    error_log('DB connect error: ' . mysqli_connect_error());
    http_response_code(500);
    exit('Ошибка соединения с БД');
}


if (!mysqli_set_charset($link, 'utf8mb4')) {
    error_log('Error setting charset: ' . mysqli_error($link));
}
?>