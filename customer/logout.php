<?php
require_once __DIR__ . '/../config/config.php';start_session();$_SESSION=[];session_destroy();header('Location: ../index.php');exit;
