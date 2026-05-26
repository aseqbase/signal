<?php
use MiMFa\Library\Convert;
use MiMFa\Module\Table;
auth(\_::$Joint->Shop->SellingAccess);
$data = $data??[];
$routeHandler = function ($data) {
    module("Table");
    $module = new Table("Signal");
    $module->KeyColumns = ["Name"];
    $module->IncludeColumns = ["Name", 'Numbers', "Path", "Method", "Table", "Command", "Pattern", 'Status', 'Access', 'UpdateTime'];
    $module->AllowServerSide = true;
    $module->Updatable = true;
    $module->UpdateAccess = \_::$User->SuperAccess;
    $superAccess = \_::$User->HasAccess(\_::$User->SuperAccess);
    $module->CellsTypes = [
        "Id" => $superAccess ? "disabled" : false,
        "Table" => [
            ""=>"All tables",
            ...loop(\_::$Back->DataBase->TableNames(), fn($v,$k)=>[$v=>str_replace(\_::$Back->DataBasePrefix,"", $v)])],
        "Command"=>[
            ""=>"All commands",
            "SELECT"=>"SELECT",
            "INSERT"=>"INSERT",
            "REPLACE"=>"REPLACE",
            "DELETE"=>"DELETE",
            "UPDATE"=>"UPDATE",
            "DROP"=>"DROP",
            "TRUNCATE"=>"TRUNCATE",
            "SHOW"=>"SHOW",
            "CREATE"=>"CREATE"
        ],
        "Graph" => "json",
        "UpdateTime" => function ($t, $v) {
            $std = new stdClass();
            $std->Type = \_::$User->HasAccess(\_::$User->SuperAccess) ? "calendar" : "hidden";
            $std->Value = Convert::ToDateTimeString();
            return $std;
        },
        "CreateTime" => function ($t, $v) {
            return \_::$User->HasAccess(\_::$User->SuperAccess) ? "calendar" : (isValid($v) ? "hidden" : false);
        },
        "MetaData" => "json"
    ];
    pod($module, $data);
    return $module->ToString();
};

(new Router())
    ->Get(function () use ($routeHandler) {
        (\_::$Front->AdminView)($routeHandler, [
            "Image" => "list",
            "Title" => "'Signals' Management"
        ]);
    })
    ->Default(fn() => response($routeHandler($data)))
    ->Handle();