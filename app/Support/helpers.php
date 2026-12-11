<?php

use Illuminate\Support\Str;

if (! function_exists('frontend_page_title')) {
    function frontend_page_title(string $title): string
    {
        return $title === 'Kshetram Realty' ? $title : $title.' – Kshetram Realty';
    }
}

if (! function_exists('abs_url')) {
    function abs_url(string $path = ''): string
    {
        return url($path);
    }
}

if (! function_exists('nav_is')) {
    function nav_is(string $key): bool
    {
        $route = request()->route()?->getName();

        return $route === ($key === 'home' ? 'home' : 'frontend.'.Str::replace('_', '-', $key));
    }
}

if (! function_exists('nav_li')) {
    function nav_li(string $key): string
    {
        return nav_is($key) ? ' current-menu-item page_item current_page_item' : '';
    }
}

if (! function_exists('nav_a')) {
    function nav_a(string $key): string
    {
        return nav_is($key) ? ' elementor-item-active' : '';
    }
}

if (! function_exists('nav_aria')) {
    function nav_aria(string $key): string
    {
        return nav_is($key) ? ' aria-current="page"' : '';
    }
}
