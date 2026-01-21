<?php

namespace RedJasmine\Admin\Domain\Models;

use RedJasmine\Permission\HasRoles;
use RedJasmine\Support\Presets\Category\Domain\Models\BaseCategoryModel;


class AdminGroup extends BaseCategoryModel
{

    use HasRoles;
}