<?php
session_start();
session_destroy();
header('Location: loguin_adoraFilme.html');
exit();