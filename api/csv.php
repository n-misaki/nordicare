<?php
require_once('./config/enquete.config.php');
require_once('./lib/enquete.lib.php');

$from = filter_input(INPUT_POST, 'from');
$to = filter_input(INPUT_POST, 'to');

$enquete = new ENQUETE();
$list = $enquete->selectByPeriod($from, $to);
$list = array_map(
    function ($row) {
        global $CAPTIONS;

        $row['sex'] = $CAPTIONS['sex'][$row['sex']];
        $row['child_sex'] = $CAPTIONS['child_sex'][$row['child_sex']];
        $row['date'] = date('Y/m/d H:i:s', strtotime($row['logged_at']));

        unset($row['id']);
        unset($row['ip']);
        unset($row['logged_at']);
        return $row;
    },
    $list
);

$csv = array(
    // '"保護者のお名前","保護者のお名前（カナ）","保護者の年齢","保護者の性別","郵便番号","ご住所","電話番号","お子様の年齢","お子様の性別"'
    '"タイムスタンプ","保護者のお名前","保護者のお名前（カナ）","郵便番号","ご住所","電話番号"'
);
$csv += array_map(
    function ($row) {
        return sprintf(
            // "\"%s %s\",\"%s %s\",%d,\"%s\",\"%s-%s\",\"%s%s\",\"%s-%s-%s\",%d,\"%s\"",
            "\"%s\",\"%s %s\",\"%s %s\",\"%s-%s\",\"%s%s\",\"%s-%s-%s\"",
            $row['date'],
            $row['family_name'],
            $row['first_name'],
            $row['family_name_kana'],
            $row['first_name_kana'],
            // $row['age'],
            // $row['sex'],
            $row['zip1'],
            $row['zip2'],
            $row['address1'],
            $row['address2'],
            $row['phone1'],
            $row['phone2'],
            $row['phone3']
            // $row['child_age'],
            // $row['child_sex']
        );
    },
    $list
);

$filename = sprintf("nordicare_oubo_%s_%s.csv", preg_replace('/\//', '', $from), preg_replace('/\//', '', $to));

header("Pragma: public");
header("Expires: 0 ");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Type: application/octet-stream");
header("Content-Transfer-Encoding: binary");
header("Content-Disposition: attachment; filename=\"{$filename}\"");

echo mb_convert_encoding(join("\n", $csv), "SJIS-WIN", "UTF-8");
