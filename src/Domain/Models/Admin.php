<?php

namespace RedJasmine\Admin\Domain\Models;


use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use RedJasmine\Admin\Database\Factories\AdminFactory;
use RedJasmine\Admin\Domain\Events\AdminCancelEvent;
use RedJasmine\Admin\Domain\Events\AdminLoginEvent;
use RedJasmine\Admin\Domain\Events\AdminRegisteredEvent;
use RedJasmine\Permission\HasRoles;
use RedJasmine\Support\Domain\Contracts\BelongsToOwnerInterface;
use RedJasmine\Support\Domain\Contracts\SystemAdmin;
use RedJasmine\Support\Domain\Contracts\UserInterface;
use RedJasmine\Support\Domain\Data\System;
use RedJasmine\UserCore\Domain\Models\BaseUserModel;


#[UseFactory(AdminFactory::class)]
class Admin extends BaseUserModel implements BelongsToOwnerInterface, SystemAdmin, FilamentUser
{

    use HasRoles;
    

    public $uniqueShortId = true;

    public function canAccessPanel(Panel $panel) : bool
    {

        return true;
    }


    protected $dispatchesEvents = [
        'login'    => AdminLoginEvent::class,
        'register' => AdminRegisteredEvent::class,
        'cancel'   => AdminCancelEvent::class,
    ];

    public function owner() : UserInterface
    {

        return System::make();
    }

    /**
     * 是否为超级管理员
     * @return bool
     */
    public function isAdministrator() : bool
    {
        if ($this->name == 'admin') {
            return true;
        }
        // TODO 跟据角色判断
        return false;
    }


    public function getType() : string
    {
        return 'admin';
    }

    public function getJWTCustomClaims() : array
    {
        return array_merge(parent::getJWTCustomClaims(), [
            'is_system_admin' => $this->isSystemAdmin()
        ]);
    }

    /**
     * 是否是系统管理员
     * @return bool
     */
    public function isSystemAdmin() : bool
    {

        return true;
    }


}
