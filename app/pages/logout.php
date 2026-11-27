<?php
session_destroy();
setcookie('role', '', time() - 60, '/');
header('Location: /');
exit;