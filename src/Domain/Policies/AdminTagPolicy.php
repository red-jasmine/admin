<?php

namespace RedJasmine\Admin\Domain\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use RedJasmine\Admin\Domain\Models\AdminTag as Model;
use RedJasmine\Support\Domain\Policies\HasDefaultPolicy;


class AdminTagPolicy
{
    use HandlesAuthorization;

    use HasDefaultPolicy;

    public static function getModel() : string
    {
        return Model::class;
    }


}