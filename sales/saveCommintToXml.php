<?php
// filepath: d:\xampp\htdocs\point-v4\sales\saveCommintToXml.php
$commint = trim($_POST['commint'] ?? '');
$xmlFile = 'commints.xml';
if ($commint) {
    if (!file_exists($xmlFile)) {
        $xml = new SimpleXMLElement('<commints/>');
    } else {
        $xml = simplexml_load_file($xmlFile);
    }
    // تحقق من التكرار
    $exists = false;
    foreach ($xml->commint as $c) {
        if ((string)$c == $commint) {
            $exists = true;
            break;
        }
    }
    if (!$exists) {
        $xml->addChild('commint', $commint);
        $xml->asXML($xmlFile);
    }
    echo "تم الحفظ";
} else {
    echo "تعليق فارغ";
}