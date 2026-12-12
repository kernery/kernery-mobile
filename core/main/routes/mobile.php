<?php

use Kernery\Main\NativeComponents\Layouts\MainTabsLayout;

use Illuminate\Support\Facades\Route;

Route::nativeGroup(apply_filters('kernery_native_default_layout', MainTabsLayout::class), function () {
    //
});
