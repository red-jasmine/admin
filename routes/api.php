<?php

use RedJasmine\Admin\UI\Http\Admin\AdminRoute;

if (config('admin.routes.enabled', true)) {
    \Illuminate\Support\Facades\Route::group([
        'prefix' => config('admin.routes.prefix', 'api/admin'),
        'middleware' => config('admin.routes.middleware', ['api']),
    ], function () {
        AdminRoute::api();
    });
}