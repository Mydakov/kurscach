<?php
//Выход
session_start();
   switch ($_SESSION['user']['role']) {
                case "student":
                    header('Location: ../index.php?page=student');
                    exit();
                case "teacher":
                    header('Location: ../index.php?page=teacher');
                    exit();
                case "admin":
                    header('Location: ../index.php?page=admin');
                    exit();
                default:
                    require('pages/main.php');
                    exit();
            }
?>