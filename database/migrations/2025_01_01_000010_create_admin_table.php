<?php

use RedJasmine\UserCore\Infrastructure\Migrations\UserCoreMigration;

return new class extends UserCoreMigration {
    protected string $name  = 'admin';
    protected string $label = '管理员';
};

