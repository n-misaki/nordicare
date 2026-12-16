<?php
require_once('./config/enquete.config.php');
require_once('./lib/enquete.lib.php');

/**
 *
 */
$status = 200;
$message = 'ok';

$input = json_decode(file_get_contents('php://input'), true);

/*
$input = array(
    "family_name"       => "姓",
    "first_name"        => "名",
    "family_name_kana"  => "セイ",
    "first_name_kana"   => "メイ",
    "age"               => "55",
    "sex"               => "1",
    "zip1"              => "165",
    "zip2"              => "0025",
    "address1"          => "神奈川兼",
    "address2"          => "横浜市港北区",
    "phone1"            => "03",
    "phone2"            => "3333",
    "phone3"            => null,
    "child_age"         => "20",
    "child_sex"         => "2"
);
*/

$enquete = new ENQUETE();
$enquete->setValues($input);

session_start();
if (isset($_SESSION['enquete'])) {
    $status = 400;
    $messageobj = new MESSAGE(ENQUETE_ACCEPTED, 'enquete');
    $message = $messageobj->message();
} elseif (!$enquete->valid()) {
    $status = 400;
    $message = join('|', array_map(function ($message) {
        return $message->message();
    }, $enquete->messages));
} else {
    if (!$enquete->insert()) {
        $status = 400;
        $messageobj = new MESSAGE(ENQUETE_ERROR, 'enquete');
        $message = $messageobj->message();
    } else {
        $_SESSION['enquete'] = true;
        $status = 200;
        $message = 'ok';
    }
}

$responce = (object)array(
    "status" => $status,
    "message" => $message
);

header("Content-Type: application/json; charset=UTF-8");
echo json_encode($responce);//, JSON_UNESCAPED_UNICODE);
