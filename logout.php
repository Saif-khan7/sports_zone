<?php
require_once 'includes/auth.php';

auth_logout();
header('Location: /sportzone/upcoming_matches.php');
exit;
