<?php
declare(strict_types=1);

require __DIR__ . '/../../app/bootstrap.php';

csrf_check();
sign_out();
flash('Anda sudah keluar.', '');
redirect('login.php');
