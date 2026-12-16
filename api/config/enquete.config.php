<?php
const ENQUETE_VALID = 0;
const ENQUETE_NOERROR = 0;
const ENQUETE_ERROR = 1;
const ENQUETE_EMPTY = 10;
const ENQUETE_INVALID = 11;
const ENQUETE_OUT_OF_RANGE = 12;
const ENQUETE_ACCEPTED = 20;

$ENQUETE_MESSAGES = array(
    ENQUETE_NOERROR => "ok",
    ENQUETE_ERROR => "エラー(%s)",
    ENQUETE_EMPTY => "%sを入力してください。",
    ENQUETE_INVALID => "%sを正しく入力してください。",
    ENQUETE_OUT_OF_RANGE => "%sを正しく選択してください。",
    ENQUETE_ACCEPTED => "応募済です。"
);

$CAPTIONS = array(
    "sex"=>array(1=>"男", 2=>"女"),
    "child_sex"=>array(1=>"男子", 2=>"女子")
);
