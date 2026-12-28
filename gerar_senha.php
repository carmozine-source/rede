<?php

$senha = 'cong@2303';

$hash = password_hash($senha, PASSWORD_BCRYPT);

echo $hash;