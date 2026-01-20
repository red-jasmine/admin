<?php

namespace RedJasmine\Admin\Application\Services;

use RedJasmine\Admin\Domain\Models\AdminGroup;
use RedJasmine\Admin\Domain\Repositories\AdminGroupRepositoryInterface;
use RedJasmine\Admin\Domain\Transformers\AdminGroupTransformer;
use RedJasmine\Support\Presets\Category\Application\Services\BaseCategoryApplicationService;

/**
 * 管理员分组应用服务
 *
 * 提供管理员分组相关的业务逻辑操作
 */
class AdminGroupApplicationService extends BaseCategoryApplicationService
{
    public function __construct(
        public AdminGroupRepositoryInterface $repository,
        public AdminGroupTransformer $transformer
    ) {
    }

    protected static string $modelClass = AdminGroup::class;
}