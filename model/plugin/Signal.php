<?php
namespace MiMFa\Plugin;

use MiMFa\Library\Contact;
use MiMFa\Library\Convert;
use MiMFa\Library\Struct;

class Signal extends \MiMFa\Library\Revise
{
    public $IsActive = true;

    public function CheckSignals()
    {
        $rss = [];
        $dbss = [];
        if (
            $this->IsActive &&
            $signals = table("Signal")->Select("*", "(Path IS NULL OR Path IN (:Path, '')) AND (Method IS NULL OR Method IN (:Method, '')) AND " . authCondition(true, true), [":Path" => \_::$Address->UrlPath, ":Method" => getMethodName()])
        )
            foreach ($signals as $key => $signal)
                if (!$signal["Table"] && !$signal["Command"])
                    $rss[] = $signal;
                else
                    $dbss[] = $signal;
        $s = 0;
        if ($rss)
            $s += $this->RequestSignals(...$rss);
        if ($dbss)
            $s += $this->DataBaseSignals(...$dbss);

        return $s;
    }
    public function RequestSignals(...$signals)
    {
        $i = 0;
        foreach ($signals as $key => $signal) {
            if ($signal["Pattern"]) {
                if (isPattern($signal["Pattern"])) {
                    if (!preg_match($signal["Pattern"], \_::$Address->UrlRequest))
                        continue;
                } elseif (!preg_match("/^" . preg_quote($signal["Pattern"]) . "/i", \_::$Address->UrlRequest))
                    continue;
            }
            $params = received();
            if ($signal["Graph"])
                if ($signal["Force"]) {
                    if (!graphAnd($params, Convert::FromJson($signal["Graph"])))
                        continue;
                } else {
                    if (!graphOr($params, Convert::FromJson($signal["Graph"])))
                        continue;
                }
            if ($this->SendSignal($signal, message: Struct::Division($signal["Message"]) . Struct::Collection($params)))
                $i++;
        }
        return $i;
    }
    public function DataBaseSignals(...$signals)
    {
        \_::$Back->DataBase->ExecutedHandlers[] = function ($db, $q, $p, $succeed, $statements) use ($signals) {
            if ($succeed !== false) {
                foreach ($signals as $key => $signal) {
                    if (is_string($q)) {
                        if ($signal["Pattern"]) {
                            if (isPattern($signal["Pattern"])) {
                                if (!preg_match($signal["Pattern"], $q))
                                    continue;
                            } elseif (!preg_match("/" . preg_quote($signal["Pattern"]) . "/i", $q))
                                continue;
                        }
                        if ($signal["Table"]) {
                            if (!preg_match("/\b(TABLE|FROM|INTO|CREATE)\W+" . $signal["Table"] . "\b/i", $q))
                                continue;
                        }
                        if ($signal["Command"]) {
                            if (!preg_match("/^\W*" . $signal["Command"] . "/i", $q))
                                continue;
                        }
                    }
                    if ($signal["Graph"])
                        if ($signal["Force"]) {
                            if (!graphAnd($p, Convert::FromJson($signal["Graph"])))
                                continue;
                        } else {
                            if (!graphOr($p, Convert::FromJson($signal["Graph"])))
                                continue;
                        }
                    $this->SendSignal($signal, message: Struct::Division($signal["Message"]) . Struct::Collection($p));
                }
            }
            return $statements;
        };
        return 1;
    }

    public function SendSignal($signal, $subject = null, $message = null)
    {
        $res = false;
        $contact = $signal["Contact"] ?: \_::$User->ReceiverEmail;
        if ($contact) {
            $res = Contact::SendHtmlEmail(
                \_::$User->SenderEmail,
                $contact,
                Convert::FromDynamicString($subject ?: ($signal["Name"] . ":" . $signal["Subject"])),
                Convert::FromDynamicString($message ?: $signal["Message"]),
                \_::$User->Email
            );
        }
        if ($res || !$contact)
            $res = table("Signal")->Set($signal["Id"], [
                "Numbers"=>($signal["Numbers"] ?: 0) + 1,
                "UpdateTime"=>Convert::ToDateTimeString()
            ]) || $res;
        return $res;
    }
}