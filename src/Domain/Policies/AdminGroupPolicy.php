<?php

namespace RedJasmine\Admin\Domain\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use RedJasmine\Support\Domain\Policies\HasDefaultPolicy;
use RedJasmine\Admin\Domain\Models\AdminGroup as Model;

class AdminGroupPolicy
{
    use HandlesAuthorization;

    public static function getModel() : string
    {
        return Model::class;
    }

    use HasDefaultPolicy;
}
