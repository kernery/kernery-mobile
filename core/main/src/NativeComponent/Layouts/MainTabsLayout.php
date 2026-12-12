<?php

namespace Kernery\Main\NativeComponents\Layouts;

use Native\Mobile\Edge\Layouts\Builders\NavBar;
use Native\Mobile\Edge\Layouts\NativeLayout;
use Native\Mobile\Edge\NativeComponent;
use Native\Mobile\Edge\Layouts\Builders\Tab;
use Native\Mobile\Edge\Layouts\Builders\TabBar;
use Closure;

class MainTabsLayout extends NativeLayout
{
    public function navBar(NativeComponent $screen): ?NavBar
    {
        return NavBar::make()
            ->title($screen->navTitle())
            ->displayMode('large');
    }

    /** @var array<int, array{order: int, make: Closure}> */
    protected static array $extraTabs = [];

    /**
     * Shorthand: register an extra tab from anywhere.
     * $badge is lazy so queries only run when the tab bar renders.
     */
    public static function addTab(
        string $label,
        string $path,
        mixed $ios,
        mixed $android,
        ?Closure $badge = null,
        int $order = 50,
    ): void {
        static::$extraTabs[] = [
            'order' => $order,
            'make' => function () use ($label, $path, $ios, $android, $badge) {
                $tab = Tab::link($label, $path, ios: $ios, android: $android);

                if ($badge && ($count = $badge())) {
                    $tab->badge((string) $count);
                }

                return $tab;
            },
        ];
    }

    public function tabBar(NativeComponent $screen): ?TabBar
    {
        if (empty(static::$extraTabs)) {
            return null;
        }

        $bar = TabBar::make()->activeColor(theme('primary'));

        foreach (collect(static::$extraTabs)->sortBy('order') as $entry) {
            $bar->add($entry['make']());
        }

        return $bar;
    }
}
