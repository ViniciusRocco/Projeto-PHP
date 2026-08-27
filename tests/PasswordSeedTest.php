<?php

declare(strict_types=1);

$hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

if (!password_verify('password', $hash)) {
    fwrite(STDERR, 'A senha de demonstração não corresponde ao hash do schema.' . PHP_EOL);
    exit(1);
}

echo 'PasswordSeed: senha de demonstração validada.' . PHP_EOL;
