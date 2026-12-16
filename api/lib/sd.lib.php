<?php
/**
 * Undocumented function
 *
 * @param [type] $input
 * @return void
 */
date_default_timezone_set('Asia/Tokyo');

function getResult($input)
{
    global $COMMENTS;
    $month = null;
    $standard = null;
    $sd = null;
    $height = null;
    $pngpath = null;
    $pdfpath = null;
    $comment = "";

    $result = null;

    $month = getMonth($input['birthday'], $input["measuringdates"][0]["date"]);
    $standard = getStandard(intval($input['gender']), $month);
    if ($standard!=null) {
        $sd = (intval($input["measuringdates"][0]["height"]) - $standard["height"]) / $standard["deviation"];
        $sd = @round($sd, 1);
        $height = $standard["height"];
        $height = @round($height, 2);

        $basepath = (empty($_SERVER['HTTPS']) ? 'http://' : 'https://') . $_SERVER['HTTP_HOST'];
        $pngpath = sprintf('%s%s?%s', $basepath, API_CHART, http_build_query($input));
        $pdfpath = sprintf('%s%s?type=pdf&%s', $basepath, API_CHART, http_build_query($input));

        if ($sd<=-2) {
            $comment = $COMMENTS[SD_COMMENT1];
        } elseif ($sd<-1) {
            $comment = $COMMENTS[SD_COMMENT2];
        } elseif ($sd<=1) {
            $comment = $COMMENTS[SD_COMMENT3];
        } elseif ($sd<2) {
            $comment = $COMMENTS[SD_COMMENT4];
        } elseif ($sd>=2) {
            $comment = $COMMENTS[SD_COMMENT5];
        }

        $result = (object)array(
        "month" => $month,
        "standard" => $height,
        "sd" => $sd,
        "image" => $pngpath,
        "pdf" => $pdfpath,
        "evaluation" => $comment
    );
    }

    return $result;
}

/**
 * Undocumented function
 *
 * @param [type] $input
 * @return void
 */
function validate($input)
{
    $invalids = array();

    if (!isset($input["gender"]) || trim($input["gender"])=="") {
        $invalids[] = SD_GENDER_EMPTY;
    } elseif (false===is_numeric($input["gender"])) {
        $invalids[] = SD_GENDER_INVALID;
    } elseif (false===filter_var($input["gender"], FILTER_VALIDATE_INT, array('options' => array('min_range' => 0, 'max_range' => 1)))) {
        $invalids[] = SD_GENDER_INVALID;
    }
    
    if (!isset($input["birthday"]) || trim($input["birthday"])=="") {
        $invalids[] = SD_BIRTHDAY_EMPTY;
    } elseif (false===filter_var($input["birthday"], FILTER_CALLBACK, array('options' => "validateDate"))) {
        $invalids[] = SD_BIRTHDAY_INVALID;
    }
    
    if (!isset($input["measuringdates"]) || count($input["measuringdates"])==0) {
        $invalids[] = SD_DATES_EMPTY;
    } else {
        foreach ($input["measuringdates"] as $item) {
            if (!isset($item["date"]) || trim($item["date"])=="") {
                $invalids[] = SD_DATE_EMPTY;
            } elseif (false===filter_var($item["date"], FILTER_CALLBACK, array('options' => "validateDate"))) {
                $invalids[] = SD_DATE_INVALID;
            }
            if (!isset($item["height"]) || trim($item["height"])=="") {
                $invalids[] = SD_HEIGHT_EMPTY;
            } elseif (false===is_numeric($item["height"])) {
                $invalids[] = SD_HEIGHT_INVALID;
            }
        }
    }
    return $invalids;
}

/**
 * validateDate function
 *
 * @param [type] $date
 * @param string $format
 * @return void
 */
function validateDate($date, $format = 'Y/m/d')
{
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) == $date;
}

/**
 * getMonth
 *
 * @param [type] $birthday
 * @param [type] $date
 * @return void
 */
function getMonth($birthday, $date)
{
    $d = date_diff(date_create($date), date_create($birthday));
    
    $m = $d->format("%Y") * 12 + $d->format("%M");
    return $m;
}

/**
 * getStandard
 *
 * @param [type] $gender
 * @param [type] $month
 * @return void
 */
function getStandard($gender, $month)
{
    $standard = array_filter(
        array(
            array("gender"=>0,  "month"=>0,  "height"=>48.95880317,  "deviation"=>2.1387425846),
            array("gender"=>0,  "month"=>1,  "height"=>53.47431414,  "deviation"=>2.1746825846),
            array("gender"=>0,  "month"=>2,  "height"=>57.86463368,  "deviation"=>2.2118205846),
            array("gender"=>0,  "month"=>3,  "height"=>61.36626421,  "deviation"=>2.24776058459999),
            array("gender"=>0,  "month"=>4,  "height"=>64.16396772,  "deviation"=>2.2848985846),
            array("gender"=>0,  "month"=>5,  "height"=>66.20459099,  "deviation"=>2.3208385846),
            array("gender"=>0,  "month"=>6,  "height"=>67.82675248,  "deviation"=>2.3579765846),
            array("gender"=>0,  "month"=>7,  "height"=>69.17092983,  "deviation"=>2.39391658460001),
            array("gender"=>0,  "month"=>8,  "height"=>70.47684041,  "deviation"=>2.43105458460001),
            array("gender"=>0,  "month"=>9,  "height"=>71.65184047,  "deviation"=>2.4669945846),
            array("gender"=>0,  "month"=>10,  "height"=>72.78005446,  "deviation"=>2.50293458459998),
            array("gender"=>0,  "month"=>11,  "height"=>73.9117838,  "deviation"=>2.5400725846),
            array("gender"=>0,  "month"=>12,  "height"=>74.97145332,  "deviation"=>2.57601258460001),
            array("gender"=>0,  "month"=>13,  "height"=>75.9860461,  "deviation"=>2.61315058460002),
            array("gender"=>0,  "month"=>14,  "height"=>76.91077467,  "deviation"=>2.6490905846),
            array("gender"=>0,  "month"=>15,  "height"=>77.84969771,  "deviation"=>2.6862285846),
            array("gender"=>0,  "month"=>16,  "height"=>78.74606507,  "deviation"=>2.72216858460001),
            array("gender"=>0,  "month"=>17,  "height"=>79.63173319,  "deviation"=>2.7581085846),
            array("gender"=>0,  "month"=>18,  "height"=>80.53531666,  "deviation"=>2.79524658459999),
            array("gender"=>0,  "month"=>19,  "height"=>81.39702509,  "deviation"=>2.8311865846),
            array("gender"=>0,  "month"=>20,  "height"=>82.27205743,  "deviation"=>2.86832458460002),
            array("gender"=>0,  "month"=>21,  "height"=>83.1071748,  "deviation"=>2.9042645846),
            array("gender"=>0,  "month"=>22,  "height"=>83.91099889,  "deviation"=>2.94140258459998),
            array("gender"=>0,  "month"=>23,  "height"=>84.67197266,  "deviation"=>2.97734258460001),
            array("gender"=>0,  "month"=>24,  "height"=>85.44016437,  "deviation"=>3.01448058460001),
            array("gender"=>0,  "month"=>25,  "height"=>86.17611493,  "deviation"=>3.05094470959999),
            array("gender"=>0,  "month"=>26,  "height"=>86.89390104,  "deviation"=>3.0874088346),
            array("gender"=>0,  "month"=>27,  "height"=>87.58672797,  "deviation"=>3.12349858460001),
            array("gender"=>0,  "month"=>28,  "height"=>88.26958581,  "deviation"=>3.15996270959999),
            array("gender"=>0,  "month"=>29,  "height"=>88.9361121,  "deviation"=>3.1964268346),
            array("gender"=>0,  "month"=>30,  "height"=>89.58086595,  "deviation"=>3.23251658460001),
            array("gender"=>0,  "month"=>31,  "height"=>90.21859809,  "deviation"=>3.26898070960002),
            array("gender"=>0,  "month"=>32,  "height"=>90.8440902,  "deviation"=>3.3054448346),
            array("gender"=>0,  "month"=>33,  "height"=>91.45800727,  "deviation"=>3.3415345846),
            array("gender"=>0,  "month"=>34,  "height"=>92.09045542,  "deviation"=>3.37799870959999),
            array("gender"=>0,  "month"=>35,  "height"=>92.71470199,  "deviation"=>3.4144628346),
            array("gender"=>0,  "month"=>36,  "height"=>93.3449173,  "deviation"=>3.45175058459999),
            array("gender"=>0,  "month"=>37,  "height"=>93.95360308,  "deviation"=>3.4882147096),
            array("gender"=>0,  "month"=>38,  "height"=>94.55510343,  "deviation"=>3.52467883460001),
            array("gender"=>0,  "month"=>39,  "height"=>95.14368296,  "deviation"=>3.5607685846),
            array("gender"=>0,  "month"=>40,  "height"=>95.73188619,  "deviation"=>3.59723270959999),
            array("gender"=>0,  "month"=>41,  "height"=>96.31390911,  "deviation"=>3.63369683460002),
            array("gender"=>0,  "month"=>42,  "height"=>96.88420088,  "deviation"=>3.6697865846),
            array("gender"=>0,  "month"=>43,  "height"=>97.4549266,  "deviation"=>3.7062507096),
            array("gender"=>0,  "month"=>44,  "height"=>98.02047713,  "deviation"=>3.74271483459999),
            array("gender"=>0,  "month"=>45,  "height"=>98.59380034,  "deviation"=>3.7800025846),
            array("gender"=>0,  "month"=>46,  "height"=>99.14991123,  "deviation"=>3.81646670960001),
            array("gender"=>0,  "month"=>47,  "height"=>99.70186311,  "deviation"=>3.85293083459999),
            array("gender"=>0,  "month"=>48,  "height"=>100.2443828,  "deviation"=>3.88902058459999),
            array("gender"=>0,  "month"=>49,  "height"=>100.7890593,  "deviation"=>3.92548470960001),
            array("gender"=>0,  "month"=>50,  "height"=>101.3305819,  "deviation"=>3.96194883459999),
            array("gender"=>0,  "month"=>51,  "height"=>101.8637691,  "deviation"=>3.9980385846),
            array("gender"=>0,  "month"=>52,  "height"=>102.4083495,  "deviation"=>4.03450270960001),
            array("gender"=>0,  "month"=>53,  "height"=>102.9507812,  "deviation"=>4.07096683460001),
            array("gender"=>0,  "month"=>54,  "height"=>103.503593,  "deviation"=>4.1082545846),
            array("gender"=>0,  "month"=>55,  "height"=>104.0427062,  "deviation"=>4.1447187096),
            array("gender"=>0,  "month"=>56,  "height"=>104.5806867,  "deviation"=>4.18118283459999),
            array("gender"=>0,  "month"=>57,  "height"=>105.1123585,  "deviation"=>4.2172725846),
            array("gender"=>0,  "month"=>58,  "height"=>105.6490854,  "deviation"=>4.25373670959999),
            array("gender"=>0,  "month"=>59,  "height"=>106.1856848,  "deviation"=>4.2902008346),
            array("gender"=>0,  "month"=>60,  "height"=>106.7169793,  "deviation"=>4.32629058459999),
            array("gender"=>0,  "month"=>61,  "height"=>107.2543249,  "deviation"=>4.36275470960001),
            array("gender"=>0,  "month"=>62,  "height"=>107.7925481,  "deviation"=>4.39921883459999),
            array("gender"=>0,  "month"=>63,  "height"=>108.3441862,  "deviation"=>4.4365065846),
            array("gender"=>0,  "month"=>64,  "height"=>108.8852122,  "deviation"=>4.47297070960001),
            array("gender"=>0,  "month"=>65,  "height"=>109.4281319,  "deviation"=>4.5094348346),
            array("gender"=>0,  "month"=>66,  "height"=>109.9676721,  "deviation"=>4.5455245846),
            array("gender"=>0,  "month"=>67,  "height"=>110.5153598,  "deviation"=>4.5819887096),
            array("gender"=>0,  "month"=>68,  "height"=>111.0659465,  "deviation"=>4.61845283460001),
            array("gender"=>0,  "month"=>69,  "height"=>111.6140646,  "deviation"=>4.65454258460001),
            array("gender"=>0,  "month"=>70,  "height"=>112.1714193,  "deviation"=>4.69100670959999),
            array("gender"=>0,  "month"=>71,  "height"=>112.7326779,  "deviation"=>4.72747083460001),
            array("gender"=>0,  "month"=>72,  "height"=>113.3110015,  "deviation"=>4.7647585846),
            array("gender"=>0,  "month"=>73,  "height"=>113.881184,  "deviation"=>4.8012227096),
            array("gender"=>0,  "month"=>74,  "height"=>114.4562867,  "deviation"=>4.83768683459999),
            array("gender"=>0,  "month"=>75,  "height"=>115,  "deviation"=>4.873333),
            array("gender"=>0,  "month"=>76,  "height"=>115.5667,  "deviation"=>4.902222),
            array("gender"=>0,  "month"=>77,  "height"=>116.1333,  "deviation"=>4.931111),
            array("gender"=>0,  "month"=>78,  "height"=>116.7,  "deviation"=>4.96),
            array("gender"=>0,  "month"=>79,  "height"=>117.1833,  "deviation"=>4.975),
            array("gender"=>0,  "month"=>80,  "height"=>117.6667,  "deviation"=>4.99),
            array("gender"=>0,  "month"=>81,  "height"=>118.15,  "deviation"=>5.005),
            array("gender"=>0,  "month"=>82,  "height"=>118.6333,  "deviation"=>5.02),
            array("gender"=>0,  "month"=>83,  "height"=>119.1167,  "deviation"=>5.035),
            array("gender"=>0,  "month"=>84,  "height"=>119.6,  "deviation"=>5.05),
            array("gender"=>0,  "month"=>85,  "height"=>120.0833,  "deviation"=>5.065),
            array("gender"=>0,  "month"=>86,  "height"=>120.5667,  "deviation"=>5.08),
            array("gender"=>0,  "month"=>87,  "height"=>121.05,  "deviation"=>5.095),
            array("gender"=>0,  "month"=>88,  "height"=>121.5333,  "deviation"=>5.11),
            array("gender"=>0,  "month"=>89,  "height"=>122.0167,  "deviation"=>5.125),
            array("gender"=>0,  "month"=>90,  "height"=>122.5,  "deviation"=>5.14),
            array("gender"=>0,  "month"=>91,  "height"=>122.9667,  "deviation"=>5.165833),
            array("gender"=>0,  "month"=>92,  "height"=>123.4333,  "deviation"=>5.191667),
            array("gender"=>0,  "month"=>93,  "height"=>123.9,  "deviation"=>5.2175),
            array("gender"=>0,  "month"=>94,  "height"=>124.3667,  "deviation"=>5.243333),
            array("gender"=>0,  "month"=>95,  "height"=>124.8333,  "deviation"=>5.269167),
            array("gender"=>0,  "month"=>96,  "height"=>125.3,  "deviation"=>5.295),
            array("gender"=>0,  "month"=>97,  "height"=>125.7667,  "deviation"=>5.320833),
            array("gender"=>0,  "month"=>98,  "height"=>126.2333,  "deviation"=>5.346667),
            array("gender"=>0,  "month"=>99,  "height"=>126.7,  "deviation"=>5.3725),
            array("gender"=>0,  "month"=>100,  "height"=>127.1667,  "deviation"=>5.398333),
            array("gender"=>0,  "month"=>101,  "height"=>127.6333,  "deviation"=>5.424167),
            array("gender"=>0,  "month"=>102,  "height"=>128.1,  "deviation"=>5.45),
            array("gender"=>0,  "month"=>103,  "height"=>128.5583,  "deviation"=>5.474167),
            array("gender"=>0,  "month"=>104,  "height"=>129.0167,  "deviation"=>5.498333),
            array("gender"=>0,  "month"=>105,  "height"=>129.475,  "deviation"=>5.5225),
            array("gender"=>0,  "month"=>106,  "height"=>129.9333,  "deviation"=>5.546667),
            array("gender"=>0,  "month"=>107,  "height"=>130.3917,  "deviation"=>5.570833),
            array("gender"=>0,  "month"=>108,  "height"=>130.85,  "deviation"=>5.595),
            array("gender"=>0,  "month"=>109,  "height"=>131.3083,  "deviation"=>5.619167),
            array("gender"=>0,  "month"=>110,  "height"=>131.7667,  "deviation"=>5.643333),
            array("gender"=>0,  "month"=>111,  "height"=>132.225,  "deviation"=>5.6675),
            array("gender"=>0,  "month"=>112,  "height"=>132.6833,  "deviation"=>5.691667),
            array("gender"=>0,  "month"=>113,  "height"=>133.1417,  "deviation"=>5.715833),
            array("gender"=>0,  "month"=>114,  "height"=>133.6,  "deviation"=>5.74),
            array("gender"=>0,  "month"=>115,  "height"=>134.0583,  "deviation"=>5.7725),
            array("gender"=>0,  "month"=>116,  "height"=>134.5167,  "deviation"=>5.805),
            array("gender"=>0,  "month"=>117,  "height"=>134.975,  "deviation"=>5.8375),
            array("gender"=>0,  "month"=>118,  "height"=>135.4333,  "deviation"=>5.87),
            array("gender"=>0,  "month"=>119,  "height"=>135.8917,  "deviation"=>5.9025),
            array("gender"=>0,  "month"=>120,  "height"=>136.35,  "deviation"=>5.935),
            array("gender"=>0,  "month"=>121,  "height"=>136.8083,  "deviation"=>5.9675),
            array("gender"=>0,  "month"=>122,  "height"=>137.2667,  "deviation"=>6.),
            array("gender"=>0,  "month"=>123,  "height"=>137.725,  "deviation"=>6.0325),
            array("gender"=>0,  "month"=>124,  "height"=>138.1833,  "deviation"=>6.065),
            array("gender"=>0,  "month"=>125,  "height"=>138.6417,  "deviation"=>6.0975),
            array("gender"=>0,  "month"=>126,  "height"=>139.1,  "deviation"=>6.13),
            array("gender"=>0,  "month"=>127,  "height"=>139.6167,  "deviation"=>6.214167),
            array("gender"=>0,  "month"=>128,  "height"=>140.1333,  "deviation"=>6.298333),
            array("gender"=>0,  "month"=>129,  "height"=>140.65,  "deviation"=>6.3825),
            array("gender"=>0,  "month"=>130,  "height"=>141.1667,  "deviation"=>6.466667),
            array("gender"=>0,  "month"=>131,  "height"=>141.6833,  "deviation"=>6.550833),
            array("gender"=>0,  "month"=>132,  "height"=>142.2,  "deviation"=>6.635),
            array("gender"=>0,  "month"=>133,  "height"=>142.7167,  "deviation"=>6.719167),
            array("gender"=>0,  "month"=>134,  "height"=>143.2333,  "deviation"=>6.803333),
            array("gender"=>0,  "month"=>135,  "height"=>143.75,  "deviation"=>6.8875),
            array("gender"=>0,  "month"=>136,  "height"=>144.2667,  "deviation"=>6.971667),
            array("gender"=>0,  "month"=>137,  "height"=>144.7833,  "deviation"=>7.055833),
            array("gender"=>0,  "month"=>138,  "height"=>145.3,  "deviation"=>7.14),
            array("gender"=>0,  "month"=>139,  "height"=>145.9333,  "deviation"=>7.216667),
            array("gender"=>0,  "month"=>140,  "height"=>146.5667,  "deviation"=>7.293333),
            array("gender"=>0,  "month"=>141,  "height"=>147.2,  "deviation"=>7.37),
            array("gender"=>0,  "month"=>142,  "height"=>147.8333,  "deviation"=>7.446667),
            array("gender"=>0,  "month"=>143,  "height"=>148.4667,  "deviation"=>7.523333),
            array("gender"=>0,  "month"=>144,  "height"=>149.1,  "deviation"=>7.6),
            array("gender"=>0,  "month"=>145,  "height"=>149.7333,  "deviation"=>7.676667),
            array("gender"=>0,  "month"=>146,  "height"=>150.3667,  "deviation"=>7.753333),
            array("gender"=>0,  "month"=>147,  "height"=>151,  "deviation"=>7.83),
            array("gender"=>0,  "month"=>148,  "height"=>151.6333,  "deviation"=>7.906667),
            array("gender"=>0,  "month"=>149,  "height"=>152.2667,  "deviation"=>7.983333),
            array("gender"=>0,  "month"=>150,  "height"=>152.9,  "deviation"=>8.06),
            array("gender"=>0,  "month"=>151,  "height"=>153.4917,  "deviation"=>8.029167),
            array("gender"=>0,  "month"=>152,  "height"=>154.0833,  "deviation"=>7.998333),
            array("gender"=>0,  "month"=>153,  "height"=>154.675,  "deviation"=>7.9675),
            array("gender"=>0,  "month"=>154,  "height"=>155.2667,  "deviation"=>7.936667),
            array("gender"=>0,  "month"=>155,  "height"=>155.8583,  "deviation"=>7.905833),
            array("gender"=>0,  "month"=>156,  "height"=>156.45,  "deviation"=>7.875),
            array("gender"=>0,  "month"=>157,  "height"=>157.0417,  "deviation"=>7.844167),
            array("gender"=>0,  "month"=>158,  "height"=>157.6333,  "deviation"=>7.813333),
            array("gender"=>0,  "month"=>159,  "height"=>158.225,  "deviation"=>7.7825),
            array("gender"=>0,  "month"=>160,  "height"=>158.8167,  "deviation"=>7.751667),
            array("gender"=>0,  "month"=>161,  "height"=>159.4083,  "deviation"=>7.720833),
            array("gender"=>0,  "month"=>162,  "height"=>160,  "deviation"=>7.69),
            array("gender"=>0,  "month"=>163,  "height"=>160.4583,  "deviation"=>7.59),
            array("gender"=>0,  "month"=>164,  "height"=>160.9167,  "deviation"=>7.49),
            array("gender"=>0,  "month"=>165,  "height"=>161.375,  "deviation"=>7.39),
            array("gender"=>0,  "month"=>166,  "height"=>161.8333,  "deviation"=>7.29),
            array("gender"=>0,  "month"=>167,  "height"=>162.2917,  "deviation"=>7.19),
            array("gender"=>0,  "month"=>168,  "height"=>162.75,  "deviation"=>7.09),
            array("gender"=>0,  "month"=>169,  "height"=>163.2083,  "deviation"=>6.99),
            array("gender"=>0,  "month"=>170,  "height"=>163.6667,  "deviation"=>6.89),
            array("gender"=>0,  "month"=>171,  "height"=>164.125,  "deviation"=>6.79),
            array("gender"=>0,  "month"=>172,  "height"=>164.5833,  "deviation"=>6.69),
            array("gender"=>0,  "month"=>173,  "height"=>165.0417,  "deviation"=>6.59),
            array("gender"=>0,  "month"=>174,  "height"=>165.5,  "deviation"=>6.49),
            array("gender"=>0,  "month"=>175,  "height"=>165.7583,  "deviation"=>6.44),
            array("gender"=>0,  "month"=>176,  "height"=>166.0167,  "deviation"=>6.39),
            array("gender"=>0,  "month"=>177,  "height"=>166.275,  "deviation"=>6.34),
            array("gender"=>0,  "month"=>178,  "height"=>166.5333,  "deviation"=>6.29),
            array("gender"=>0,  "month"=>179,  "height"=>166.7917,  "deviation"=>6.24),
            array("gender"=>0,  "month"=>180,  "height"=>167.05,  "deviation"=>6.19),
            array("gender"=>0,  "month"=>181,  "height"=>167.3083,  "deviation"=>6.14),
            array("gender"=>0,  "month"=>182,  "height"=>167.5667,  "deviation"=>6.09),
            array("gender"=>0,  "month"=>183,  "height"=>167.825,  "deviation"=>6.04),
            array("gender"=>0,  "month"=>184,  "height"=>168.0833,  "deviation"=>5.99),
            array("gender"=>0,  "month"=>185,  "height"=>168.3417,  "deviation"=>5.94),
            array("gender"=>0,  "month"=>186,  "height"=>168.6,  "deviation"=>5.89),
            array("gender"=>0,  "month"=>187,  "height"=>168.725,  "deviation"=>5.881667),
            array("gender"=>0,  "month"=>188,  "height"=>168.85,  "deviation"=>5.873333),
            array("gender"=>0,  "month"=>189,  "height"=>168.975,  "deviation"=>5.865),
            array("gender"=>0,  "month"=>190,  "height"=>169.1,  "deviation"=>5.856667),
            array("gender"=>0,  "month"=>191,  "height"=>169.225,  "deviation"=>5.848333),
            array("gender"=>0,  "month"=>192,  "height"=>169.35,  "deviation"=>5.84),
            array("gender"=>0,  "month"=>193,  "height"=>169.475,  "deviation"=>5.831667),
            array("gender"=>0,  "month"=>194,  "height"=>169.6,  "deviation"=>5.823333),
            array("gender"=>0,  "month"=>195,  "height"=>169.725,  "deviation"=>5.815),
            array("gender"=>0,  "month"=>196,  "height"=>169.85,  "deviation"=>5.806667),
            array("gender"=>0,  "month"=>197,  "height"=>169.975,  "deviation"=>5.798333),
            array("gender"=>0,  "month"=>198,  "height"=>170.1,  "deviation"=>5.79),
            array("gender"=>0,  "month"=>199,  "height"=>170.1583,  "deviation"=>5.793333),
            array("gender"=>0,  "month"=>200,  "height"=>170.2167,  "deviation"=>5.796667),
            array("gender"=>0,  "month"=>201,  "height"=>170.275,  "deviation"=>5.8),
            array("gender"=>0,  "month"=>202,  "height"=>170.3333,  "deviation"=>5.803333),
            array("gender"=>0,  "month"=>203,  "height"=>170.3917,  "deviation"=>5.806667),
            array("gender"=>0,  "month"=>204,  "height"=>170.45,  "deviation"=>5.81),
            array("gender"=>0,  "month"=>205,  "height"=>170.5083,  "deviation"=>5.813333),
            array("gender"=>0,  "month"=>206,  "height"=>170.5667,  "deviation"=>5.816667),
            array("gender"=>0,  "month"=>207,  "height"=>170.625,  "deviation"=>5.82),
            array("gender"=>0,  "month"=>208,  "height"=>170.6833,  "deviation"=>5.823333),
            array("gender"=>0,  "month"=>209,  "height"=>170.7417,  "deviation"=>5.826667),
            array("gender"=>0,  "month"=>210,  "height"=>170.8,  "deviation"=>5.83),
            array("gender"=>1,  "month"=>0,  "height"=>48.40312175,  "deviation"=>2.07851873000001),
            array("gender"=>1,  "month"=>1,  "height" =>52.60148127,  "deviation"=>2.11367873),
            array("gender"=>1,  "month"=>2,  "height" =>56.67782986,  "deviation"=>2.15001072999999),
            array("gender"=>1,  "month"=>3,  "height" =>59.95675396,  "deviation"=>2.18517073),
            array("gender"=>1,  "month"=>4,  "height" =>62.61894524,  "deviation"=>2.22150273),
            array("gender"=>1,  "month"=>5,  "height" =>64.60760626,  "deviation"=>2.25666273),
            array("gender"=>1,  "month"=>6,  "height" =>66.23034838,  "deviation"=>2.29299473000001),
            array("gender"=>1,  "month"=>7,  "height" =>67.53821287,  "deviation"=>2.32815472999999),
            array("gender"=>1,  "month"=>8,  "height" =>68.85190665,  "deviation"=>2.36448673),
            array("gender"=>1,  "month"=>9,  "height" =>70.03460238,  "deviation"=>2.39964672999999),
            array("gender"=>1,  "month"=>10,  "height" =>71.16701651,  "deviation"=>2.43480672999999),
            array("gender"=>1,  "month"=>11,  "height" =>72.30293726,  "deviation"=>2.47113872999999),
            array("gender"=>1,  "month"=>12,  "height" =>73.37528489,  "deviation"=>2.50629873),
            array("gender"=>1,  "month"=>13,  "height" =>74.45677126,  "deviation"=>2.54263073),
            array("gender"=>1,  "month"=>14,  "height" =>75.47857512,  "deviation"=>2.57779073),
            array("gender"=>1,  "month"=>15,  "height" =>76.50780049,  "deviation"=>2.61412273000001),
            array("gender"=>1,  "month"=>16,  "height" =>77.46173334,  "deviation"=>2.64928273000001),
            array("gender"=>1,  "month"=>17,  "height" =>78.39981208,  "deviation"=>2.68444273),
            array("gender"=>1,  "month"=>18,  "height" =>79.35075505,  "deviation"=>2.72077473),
            array("gender"=>1,  "month"=>19,  "height" =>80.25076153,  "deviation"=>2.75593473000001),
            array("gender"=>1,  "month"=>20,  "height" =>81.15696072,  "deviation"=>2.79226672999999),
            array("gender"=>1,  "month"=>21,  "height" =>81.9824347,  "deviation"=>2.82742673),
            array("gender"=>1,  "month"=>22,  "height" =>82.78078145,  "deviation"=>2.86375873),
            array("gender"=>1,  "month"=>23,  "height" =>83.53468428,  "deviation"=>2.89891872999999),
            array("gender"=>1,  "month"=>24,  "height" =>84.29391111,  "deviation"=>2.93525072999999),
            array("gender"=>1,  "month"=>25,  "height" =>85.00792342,  "deviation"=>2.97033748),
            array("gender"=>1,  "month"=>26,  "height" =>85.71484239,  "deviation"=>3.00601023),
            array("gender"=>1,  "month"=>27,  "height" =>86.40748118,  "deviation"=>3.04190273),
            array("gender"=>1,  "month"=>28,  "height" =>87.07436454,  "deviation"=>3.07735573000001),
            array("gender"=>1,  "month"=>29,  "height" =>87.72946076,  "deviation"=>3.11302848000001),
            array("gender"=>1,  "month"=>30,  "height" =>88.36766572,  "deviation"=>3.14855473),
            array("gender"=>1,  "month"=>31,  "height" =>88.99869563,  "deviation"=>3.18437398),
            array("gender"=>1,  "month"=>32,  "height" =>89.61678459,  "deviation"=>3.22004673000001),
            array("gender"=>1,  "month"=>33,  "height" =>90.26826832,  "deviation"=>3.25520673000001),
            array("gender"=>1,  "month"=>34,  "height" =>90.92748068,  "deviation"=>3.29139223),
            array("gender"=>1,  "month"=>35,  "height" =>91.57128866,  "deviation"=>3.32706498),
            array("gender"=>1,  "month"=>36,  "height" =>92.2144275,  "deviation"=>3.36303072999999),
            array("gender"=>1,  "month"=>37,  "height" =>92.84138498,  "deviation"=>3.39841048),
            array("gender"=>1,  "month"=>38,  "height" =>93.46794262,  "deviation"=>3.43408323),
            array("gender"=>1,  "month"=>39,  "height" =>94.08774967,  "deviation"=>3.46968273),
            array("gender"=>1,  "month"=>40,  "height" =>94.70475013,  "deviation"=>3.50542873000001),
            array("gender"=>1,  "month"=>41,  "height" =>95.31526931,  "deviation"=>3.54110147999999),
            array("gender"=>1,  "month"=>42,  "height" =>95.91328272,  "deviation"=>3.57633473),
            array("gender"=>1,  "month"=>43,  "height" =>96.52121174,  "deviation"=>3.61244698),
            array("gender"=>1,  "month"=>44,  "height" =>97.11690431,  "deviation"=>3.64811973),
            array("gender"=>1,  "month"=>45,  "height" =>97.71396818,  "deviation"=>3.68415872999999),
            array("gender"=>1,  "month"=>46,  "height" =>98.2944054,  "deviation"=>3.71946523),
            array("gender"=>1,  "month"=>47,  "height" =>98.87648322,  "deviation"=>3.75513798),
            array("gender"=>1,  "month"=>48,  "height" =>99.4542921,  "deviation"=>3.79081073),
            array("gender"=>1,  "month"=>49,  "height" =>100.0279667,  "deviation"=>3.82648347999999),
            array("gender"=>1,  "month"=>50,  "height" =>100.5976416,  "deviation"=>3.86215623),
            array("gender"=>1,  "month"=>51,  "height" =>101.1576616,  "deviation"=>3.89746272999999),
            array("gender"=>1,  "month"=>52,  "height" =>101.7255312,  "deviation"=>3.93350173),
            array("gender"=>1,  "month"=>53,  "height" =>102.2840151,  "deviation"=>3.96917448000001),
            array("gender"=>1,  "month"=>54,  "height" =>102.8458551,  "deviation"=>4.00528673000001),
            array("gender"=>1,  "month"=>55,  "height" =>103.3907345,  "deviation"=>4.04051998),
            array("gender"=>1,  "month"=>56,  "height" =>103.9392393,  "deviation"=>4.07619272999999),
            array("gender"=>1,  "month"=>57,  "height" =>104.4854386,  "deviation"=>4.11193873000001),
            array("gender"=>1,  "month"=>58,  "height" =>105.0490387,  "deviation"=>4.14753823000001),
            array("gender"=>1,  "month"=>59,  "height" =>105.6110136,  "deviation"=>4.18321098),
            array("gender"=>1,  "month"=>60,  "height" =>106.1657519,  "deviation"=>4.21859073),
            array("gender"=>1,  "month"=>61,  "height" =>106.7271387,  "deviation"=>4.25455648000001),
            array("gender"=>1,  "month"=>62,  "height" =>107.2815582,  "deviation"=>4.29022923000001),
            array("gender"=>1,  "month"=>63,  "height" =>107.8416496,  "deviation"=>4.32641473000001),
            array("gender"=>1,  "month"=>64,  "height" =>108.3837844,  "deviation"=>4.36157472999999),
            array("gender"=>1,  "month"=>65,  "height" =>108.9318603,  "deviation"=>4.39724747999999),
            array("gender"=>1,  "month"=>66,  "height" =>109.4803306,  "deviation"=>4.43306672999999),
            array("gender"=>1,  "month"=>67,  "height" =>110.0226111,  "deviation"=>4.46859298),
            array("gender"=>1,  "month"=>68,  "height" =>110.5655554,  "deviation"=>4.50426573),
            array("gender"=>1,  "month"=>69,  "height" =>111.1037267,  "deviation"=>4.53971873),
            array("gender"=>1,  "month"=>70,  "height" =>111.6472547,  "deviation"=>4.57561122999999),
            array("gender"=>1,  "month"=>71,  "height" =>112.1862791,  "deviation"=>4.61128398000001),
            array("gender"=>1,  "month"=>72,  "height" =>112.7330958,  "deviation"=>4.64754273000001),
            array("gender"=>1,  "month"=>73,  "height" =>113.2613506,  "deviation"=>4.68262947999999),
            array("gender"=>1,  "month"=>74,  "height" =>113.797667,  "deviation"=>4.71830223000001),
            array("gender"=>1,  "month"=>75,  "height" =>114.0667,  "deviation"=>4.646667),
            array("gender"=>1,  "month"=>76,  "height" =>114.6444,  "deviation"=>4.721111),
            array("gender"=>1,  "month"=>77,  "height" =>115.2222,  "deviation"=>4.795556),
            array("gender"=>1,  "month"=>78,  "height" =>115.8,  "deviation"=>4.87),
            array("gender"=>1,  "month"=>79,  "height" =>116.2917,  "deviation"=>4.891667),
            array("gender"=>1,  "month"=>80,  "height" =>116.7833,  "deviation"=>4.913333),
            array("gender"=>1,  "month"=>81,  "height" =>117.275,  "deviation"=>4.935),
            array("gender"=>1,  "month"=>82,  "height" =>117.7667,  "deviation"=>4.956667),
            array("gender"=>1,  "month"=>83,  "height" =>118.2583,  "deviation"=>4.978333),
            array("gender"=>1,  "month"=>84,  "height" =>118.75,  "deviation"=>5.),
            array("gender"=>1,  "month"=>85,  "height" =>119.2417,  "deviation"=>5.021667),
            array("gender"=>1,  "month"=>86,  "height" =>119.7333,  "deviation"=>5.043333),
            array("gender"=>1,  "month"=>87,  "height" =>120.225,  "deviation"=>5.065),
            array("gender"=>1,  "month"=>88,  "height" =>120.7167,  "deviation"=>5.086667),
            array("gender"=>1,  "month"=>89,  "height" =>121.2083,  "deviation"=>5.108333),
            array("gender"=>1,  "month"=>90,  "height" =>121.7,  "deviation"=>5.13),
            array("gender"=>1,  "month"=>91,  "height" =>122.1833,  "deviation"=>5.166667),
            array("gender"=>1,  "month"=>92,  "height" =>122.6667,  "deviation"=>5.203333),
            array("gender"=>1,  "month"=>93,  "height" =>123.15,  "deviation"=>5.24),
            array("gender"=>1,  "month"=>94,  "height" =>123.6333,  "deviation"=>5.276667),
            array("gender"=>1,  "month"=>95,  "height" =>124.1167,  "deviation"=>5.313333),
            array("gender"=>1,  "month"=>96,  "height" =>124.6,  "deviation"=>5.35),
            array("gender"=>1,  "month"=>97,  "height" =>125.0833,  "deviation"=>5.386667),
            array("gender"=>1,  "month"=>98,  "height" =>125.5667,  "deviation"=>5.423333),
            array("gender"=>1,  "month"=>99,  "height" =>126.05,  "deviation"=>5.46),
            array("gender"=>1,  "month"=>100,  "height" =>126.5333,  "deviation"=>5.496667),
            array("gender"=>1,  "month"=>101,  "height" =>127.0167,  "deviation"=>5.533333),
            array("gender"=>1,  "month"=>102,  "height" =>127.5,  "deviation"=>5.57),
            array("gender"=>1,  "month"=>103,  "height" =>128,  "deviation"=>5.62),
            array("gender"=>1,  "month"=>104,  "height" =>128.5,  "deviation"=>5.67),
            array("gender"=>1,  "month"=>105,  "height" =>129,  "deviation"=>5.72),
            array("gender"=>1,  "month"=>106,  "height" =>129.5,  "deviation"=>5.77),
            array("gender"=>1,  "month"=>107,  "height" =>130,  "deviation"=>5.82),
            array("gender"=>1,  "month"=>108,  "height" =>130.5,  "deviation"=>5.87),
            array("gender"=>1,  "month"=>109,  "height" =>131,  "deviation"=>5.92),
            array("gender"=>1,  "month"=>110,  "height" =>131.5,  "deviation"=>5.97),
            array("gender"=>1,  "month"=>111,  "height" =>132,  "deviation"=>6.02),
            array("gender"=>1,  "month"=>112,  "height" =>132.5,  "deviation"=>6.07),
            array("gender"=>1,  "month"=>113,  "height" =>133,  "deviation"=>6.12),
            array("gender"=>1,  "month"=>114,  "height" =>133.5,  "deviation"=>6.17),
            array("gender"=>1,  "month"=>115,  "height" =>134.0667,  "deviation"=>6.221667),
            array("gender"=>1,  "month"=>116,  "height" =>134.6333,  "deviation"=>6.273333),
            array("gender"=>1,  "month"=>117,  "height" =>135.2,  "deviation"=>6.325),
            array("gender"=>1,  "month"=>118,  "height" =>135.7667,  "deviation"=>6.376667),
            array("gender"=>1,  "month"=>119,  "height" =>136.3333,  "deviation"=>6.428333),
            array("gender"=>1,  "month"=>120,  "height" =>136.9,  "deviation"=>6.48),
            array("gender"=>1,  "month"=>121,  "height" =>137.4667,  "deviation"=>6.531667),
            array("gender"=>1,  "month"=>122,  "height" =>138.0333,  "deviation"=>6.583333),
            array("gender"=>1,  "month"=>123,  "height" =>138.6,  "deviation"=>6.635),
            array("gender"=>1,  "month"=>124,  "height" =>139.1667,  "deviation"=>6.686667),
            array("gender"=>1,  "month"=>125,  "height" =>139.7333,  "deviation"=>6.738333),
            array("gender"=>1,  "month"=>126,  "height" =>140.3,  "deviation"=>6.79),
            array("gender"=>1,  "month"=>127,  "height" =>140.8667,  "deviation"=>6.78),
            array("gender"=>1,  "month"=>128,  "height" =>141.4333,  "deviation"=>6.77),
            array("gender"=>1,  "month"=>129,  "height" =>142,  "deviation"=>6.76),
            array("gender"=>1,  "month"=>130,  "height" =>142.5667,  "deviation"=>6.75),
            array("gender"=>1,  "month"=>131,  "height" =>143.1333,  "deviation"=>6.74),
            array("gender"=>1,  "month"=>132,  "height" =>143.7,  "deviation"=>6.73),
            array("gender"=>1,  "month"=>133,  "height" =>144.2667,  "deviation"=>6.72),
            array("gender"=>1,  "month"=>134,  "height" =>144.8333,  "deviation"=>6.71),
            array("gender"=>1,  "month"=>135,  "height" =>145.4,  "deviation"=>6.7),
            array("gender"=>1,  "month"=>136,  "height" =>145.9667,  "deviation"=>6.69),
            array("gender"=>1,  "month"=>137,  "height" =>146.5333,  "deviation"=>6.68),
            array("gender"=>1,  "month"=>138,  "height" =>147.1,  "deviation"=>6.67),
            array("gender"=>1,  "month"=>139,  "height" =>147.5167,  "deviation"=>6.608333),
            array("gender"=>1,  "month"=>140,  "height" =>147.9333,  "deviation"=>6.546667),
            array("gender"=>1,  "month"=>141,  "height" =>148.35,  "deviation"=>6.485),
            array("gender"=>1,  "month"=>142,  "height" =>148.7667,  "deviation"=>6.423333),
            array("gender"=>1,  "month"=>143,  "height" =>149.1833,  "deviation"=>6.361667),
            array("gender"=>1,  "month"=>144,  "height" =>149.6,  "deviation"=>6.3),
            array("gender"=>1,  "month"=>145,  "height" =>150.0167,  "deviation"=>6.238333),
            array("gender"=>1,  "month"=>146,  "height" =>150.4333,  "deviation"=>6.176667),
            array("gender"=>1,  "month"=>147,  "height" =>150.85,  "deviation"=>6.115),
            array("gender"=>1,  "month"=>148,  "height" =>151.2667,  "deviation"=>6.053333),
            array("gender"=>1,  "month"=>149,  "height" =>151.6833,  "deviation"=>5.991667),
            array("gender"=>1,  "month"=>150,  "height" =>152.1,  "deviation"=>5.93),
            array("gender"=>1,  "month"=>151,  "height" =>152.35,  "deviation"=>5.885833),
            array("gender"=>1,  "month"=>152,  "height" =>152.6,  "deviation"=>5.841667),
            array("gender"=>1,  "month"=>153,  "height" =>152.85,  "deviation"=>5.7975),
            array("gender"=>1,  "month"=>154,  "height" =>153.1,  "deviation"=>5.753333),
            array("gender"=>1,  "month"=>155,  "height" =>153.35,  "deviation"=>5.709167),
            array("gender"=>1,  "month"=>156,  "height" =>153.6,  "deviation"=>5.665),
            array("gender"=>1,  "month"=>157,  "height" =>153.85,  "deviation"=>5.620833),
            array("gender"=>1,  "month"=>158,  "height" =>154.1,  "deviation"=>5.576667),
            array("gender"=>1,  "month"=>159,  "height" =>154.35,  "deviation"=>5.5325),
            array("gender"=>1,  "month"=>160,  "height" =>154.6,  "deviation"=>5.488333),
            array("gender"=>1,  "month"=>161,  "height" =>154.85,  "deviation"=>5.444167),
            array("gender"=>1,  "month"=>162,  "height" =>155.1,  "deviation"=>5.4),
            array("gender"=>1,  "month"=>163,  "height" =>155.2417,  "deviation"=>5.391667),
            array("gender"=>1,  "month"=>164,  "height" =>155.3833,  "deviation"=>5.383333),
            array("gender"=>1,  "month"=>165,  "height" =>155.525,  "deviation"=>5.375),
            array("gender"=>1,  "month"=>166,  "height" =>155.6667,  "deviation"=>5.366667),
            array("gender"=>1,  "month"=>167,  "height" =>155.8083,  "deviation"=>5.358333),
            array("gender"=>1,  "month"=>168,  "height" =>155.95,  "deviation"=>5.35),
            array("gender"=>1,  "month"=>169,  "height" =>156.0917,  "deviation"=>5.341667),
            array("gender"=>1,  "month"=>170,  "height" =>156.2333,  "deviation"=>5.333333),
            array("gender"=>1,  "month"=>171,  "height" =>156.375,  "deviation"=>5.325),
            array("gender"=>1,  "month"=>172,  "height" =>156.5167,  "deviation"=>5.316667),
            array("gender"=>1,  "month"=>173,  "height" =>156.6583,  "deviation"=>5.308333),
            array("gender"=>1,  "month"=>174,  "height" =>156.8,  "deviation"=>5.3),
            array("gender"=>1,  "month"=>175,  "height" =>156.8417,  "deviation"=>5.293333),
            array("gender"=>1,  "month"=>176,  "height" =>156.8833,  "deviation"=>5.286667),
            array("gender"=>1,  "month"=>177,  "height" =>156.925,  "deviation"=>5.28),
            array("gender"=>1,  "month"=>178,  "height" =>156.9667,  "deviation"=>5.273333),
            array("gender"=>1,  "month"=>179,  "height" =>157.0083,  "deviation"=>5.266667),
            array("gender"=>1,  "month"=>180,  "height" =>157.05,  "deviation"=>5.26),
            array("gender"=>1,  "month"=>181,  "height" =>157.0917,  "deviation"=>5.253333),
            array("gender"=>1,  "month"=>182,  "height" =>157.1333,  "deviation"=>5.246667),
            array("gender"=>1,  "month"=>183,  "height" =>157.175,  "deviation"=>5.24),
            array("gender"=>1,  "month"=>184,  "height" =>157.2167,  "deviation"=>5.233333),
            array("gender"=>1,  "month"=>185,  "height" =>157.2583,  "deviation"=>5.226667),
            array("gender"=>1,  "month"=>186,  "height" =>157.3,  "deviation"=>5.22),
            array("gender"=>1,  "month"=>187,  "height" =>157.3333,  "deviation"=>5.220833),
            array("gender"=>1,  "month"=>188,  "height" =>157.3667,  "deviation"=>5.221667),
            array("gender"=>1,  "month"=>189,  "height" =>157.4,  "deviation"=>5.2225),
            array("gender"=>1,  "month"=>190,  "height" =>157.4333,  "deviation"=>5.223333),
            array("gender"=>1,  "month"=>191,  "height" =>157.4667,  "deviation"=>5.224167),
            array("gender"=>1,  "month"=>192,  "height" =>157.5,  "deviation"=>5.225),
            array("gender"=>1,  "month"=>193,  "height" =>157.5333,  "deviation"=>5.225833),
            array("gender"=>1,  "month"=>194,  "height" =>157.5667,  "deviation"=>5.226667),
            array("gender"=>1,  "month"=>195,  "height" =>157.6,  "deviation"=>5.2275),
            array("gender"=>1,  "month"=>196,  "height" =>157.6333,  "deviation"=>5.228333),
            array("gender"=>1,  "month"=>197,  "height" =>157.6667,  "deviation"=>5.229167),
            array("gender"=>1,  "month"=>198,  "height" =>157.7,  "deviation"=>5.23),
            array("gender"=>1,  "month"=>199,  "height" =>157.7333,  "deviation"=>5.231667),
            array("gender"=>1,  "month"=>200,  "height" =>157.7667,  "deviation"=>5.233333),
            array("gender"=>1,  "month"=>201,  "height" =>157.8,  "deviation"=>5.235),
            array("gender"=>1,  "month"=>202,  "height" =>157.8333,  "deviation"=>5.236667),
            array("gender"=>1,  "month"=>203,  "height" =>157.8667,  "deviation"=>5.238333),
            array("gender"=>1,  "month"=>204,  "height" =>157.9,  "deviation"=>5.24),
            array("gender"=>1,  "month"=>205,  "height" =>157.9333,  "deviation"=>5.241667),
            array("gender"=>1,  "month"=>206,  "height" =>157.9667,  "deviation"=>5.243333),
            array("gender"=>1,  "month"=>207,  "height" =>158,  "deviation"=>5.245),
            array("gender"=>1,  "month"=>208,  "height" =>158.0333,  "deviation"=>5.246667),
            array("gender"=>1,  "month"=>209,  "height" =>158.0667,  "deviation"=>5.248333),
            array("gender"=>1,  "month"=>210,  "height" =>158.1,  "deviation"=>5.25)
        ),
        call_user_func(
            function ($conditions) {
                return function ($item) use ($conditions) {
                    return $item["gender"] === $conditions["gender"] && $item["month"] === $conditions["month"];
                };
            },
            array('gender'=>$gender, 'month'=>$month)
        )
    );

    $result = null;
    $standard = array_values($standard);
    if (count($standard)>0) {
        $result = array(
            "height"=>$standard[0]["height"],
            "deviation"=>$standard[0]["deviation"]
        );
    }
    return $result;
}
