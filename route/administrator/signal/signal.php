<?php
auth(\_::$User->SuperAccess);
$data = $data ?? [];
$routeHandler = function ($data) {
    return \MiMFa\Library\Revise::ToString(\_::$Joint->Signal);
};
(new Router())
    ->Get(function () use ($routeHandler) {
        (\_::$Front->AdminView)($routeHandler, [
            "Image" => "bell",
            "Title" => "'Signal' Configurations"
        ]);
    })
    ->Default(fn() => response($routeHandler($data)))
    ->Handle();