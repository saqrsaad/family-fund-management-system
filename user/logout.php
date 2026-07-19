<?php
session_start();
session_destroy();
header("Location: /family_fund/views/users/login_view.php");
exit();
