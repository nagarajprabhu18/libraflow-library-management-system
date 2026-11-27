<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

logout_all_roles();
set_flash('success', 'You have been logged out from the lecturer portal.');
redirect('lecturer/login.php');

