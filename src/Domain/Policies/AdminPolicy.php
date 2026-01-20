<?php

namespace RedJasmine\Admin\Domain\Policies;


use RedJasmine\Admin\Domain\Models\Admin;
use RedJasmine\UserCore\Domain\Policies\UserCorePolicy;

class AdminPolicy extends UserCorePolicy
{
    public static function getModel() : string
    {
        return Admin::class;
    }

}