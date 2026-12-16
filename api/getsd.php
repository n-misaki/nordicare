<?php
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once('./config/sd.config.php');
require_once('./lib/sd.lib.php');

$input = json_decode(file_get_contents('php://input'), true);

$invalids = validate($input);
$isvalid = (count($invalids)==0);

$result = (object)array(
    "month" => null,
    "standard" => null,
    "sd" => null,
    "image" => null,
    "pdf" => null,
    "evaluation" => null
);

if ($isvalid) {
    $result = getResult($input);
    if ($result == null) {
        $isvalid = false;
        $invalids[] = SD_DATE_OUT_OF_RANGE;
    }
}

$messages = array();
if (!$isvalid) {
    foreach ($invalids as $code) {
        $messages[] = $VALIDATE_MESSAGES[$code];
    }
}

$data = (object)array(
    "message" => $isvalid?'ok':join('|', $messages),
    "result" => $result
);

header("Content-Type: application/json; charset=UTF-8");
echo json_encode($data);//, JSON_UNESCAPED_UNICODE);
