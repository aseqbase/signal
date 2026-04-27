<?php
plugin("Signal");
\_::$Joint->Signal = new MiMFa\Plugin\Signal();

\_::$Joint->Signal->CheckSignals();

if (\_::$User->HasAccess(\_::$User->AdminAccess) && isset(\_::$Front->AdminMenus["Administrator"])) {
    \_::$Front->AdminMenus["Administrator-System"]["Items"] = [
        array("Name" => "SIGNAL", "Path" => "/administrator/signal/signal", "Access" => \_::$User->SuperAccess, "Image" => "bell", 
        "Items"=>[
            array("Name" => "SIGNALS", "Path" => "/administrator/signal/signals", "Access" => \_::$User->SuperAccess, "Description" => "To manage all sending signals", "Image" => "list"),
            array("Name" => "CONFIGURATIONS", "Path" => "/administrator/signal/signal", "Access" => \_::$User->SuperAccess, "Description" => "To manage the Signal plugin", "Image" => "cog"),
        ]),
        ...\_::$Front->AdminMenus["Administrator-System"]["Items"]
    ];
}