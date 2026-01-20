<?php

namespace RedJasmine\Admin\UI\Http\Admin;

use RedJasmine\UserCore\UI\Http\UserCoreRoutes;

class AdminRoute extends UserCoreRoutes
{

    public static function name() : string
    {
        return 'admin';
    }

    public static function guard() : string
    {
        return 'admin';
    }

    public static function namespace() : string
    {
        return 'RedJasmine\Admin\UI\Http\Admin';
    }

}
