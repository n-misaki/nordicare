<?php
require_once('./lib/vendor/pChart/pChart.class.php');
require_once('./config/sd.config.php');
require_once('./lib/sd.lib.php');

class GrowthChart extends pChart
{
    public function __construct($width, $height)
    {
        parent::pChart($width, $height);
    }

    public function drawFilledCircle($centerX, $centerY, $radiusY, $red, $green, $blue, $radiusX = 0)
    {
        if ($radiusX == 0) {
            $radiusX = $radiusY;
        }
        $red = max(0, min(255, $red));
        $green = max(0, min(255, $green));
        $blue = max(0, min(255, $blue));

        $color = $this->AllocateColor($this->Picture, $red, $green, $blue);
        $step = 360 / (2 * 3.1418 * max($radiusX, $radiusY));

        for ($angle = 90; $angle <= 270; $angle += $step) {
            $leftX = cos($angle * 3.1418 / 180) * $radiusY + $centerX;
            $leftY = sin($angle * 3.1418 / 180) * $radiusX + $centerY;
            $rightX = cos((180 - $angle) * 3.1418 / 180) * $radiusY + $centerX;
            $rightY = sin((180 - $angle) * 3.1418 / 180) * $radiusX + $centerY;

            $this->drawAntialiasPixel($leftX - 1, $leftY - 1, $red, $green, $blue);
            $this->drawAntialiasPixel($rightX - 1, $rightY - 1, $red, $green, $blue);

            if (($leftY - 1) > $centerY - max($radiusX, $radiusY)) {
                imageline($this->Picture, (int)$leftX, (int)($leftY - 1), (int)($rightX - 1), (int)($rightY - 1), $color);
            }
        }
    }
}

$type = filter_input(INPUT_GET, "type");
if ($type==null) {
    $type = "screen";
}

$dates = filter_input_array(INPUT_GET, array(
    'measuringdates' => array(
        'flags' => FILTER_REQUIRE_ARRAY
    )
));
$dates = array_values($dates['measuringdates']);

$params = array(
    "gender" => filter_input(INPUT_GET, "gender"),
    "birthday" => filter_input(INPUT_GET, "birthday"),
    "measuringdates" => $dates
);

$invalids = validate($params);
$isvalid = (count($invalids)==0);
if ($isvalid) {
    $result = getResult($params);
    if ($result == null) {
        $isvalid = false;
        $invalids[] = SD_DATE_OUT_OF_RANGE;
    }
}
if ($isvalid) {
    $template = null;
    if ($type=="pdf") { //PDF用
        if ($params['gender']==1) { //おんなのこ用
            if ($result->month<=6*12) {   //6歳まで用
                $template = $TEMPLATE_VALUES[TEMPLATE_FEMALE_UNDER_PRINT];
            } else {
                $template = $TEMPLATE_VALUES[TEMPLATE_FEMALE_OVER_PRINT];
            }
        } else {
            if ($result->month<=6*12) {
                $template = $TEMPLATE_VALUES[TEMPLATE_MALE_UNDER_PRINT];
            } else {
                $template = $TEMPLATE_VALUES[TEMPLATE_MALE_OVER_PRINT];
            }
        }
    } else {
        if ($result->month<=6*12) {
            if ($params['gender']==1) {
                $template = $TEMPLATE_VALUES[TEMPLATE_FEMALE_UNDER_SCREEN];
            } else {
                $template = $TEMPLATE_VALUES[TEMPLATE_MALE_UNDER_SCREEN];
            }
        } else {
            if ($params['gender']==1) {
                $template = $TEMPLATE_VALUES[TEMPLATE_FEMALE_OVER_SCREEN];
            } else {
                $template = $TEMPLATE_VALUES[TEMPLATE_MALE_OVER_SCREEN];
            }
        }
    }
    

    $template_path = sprintf("%s%s", TEMPLATE_DIR, $template["FILENAME"]);

    $pchart = new GrowthChart($template["WIDTH"], $template["HEIGHT"]);
    $pchart->drawFromPNG($template_path, 0, 0, 100);
    $pchart->setLineStyle($template["LINE_WIDTH"], 0);

    $px = $py = null;

    foreach ($params['measuringdates'] as $item) {
        $height = $item['height'];
        $month = getMonth($params['birthday'], $item['date']);

        $x = $template["MARGIN"]["X"] + $template["SCALE"]["X"] * $month;
        $y = $template["MARGIN"]["Y"] + $template["SCALE"]["Y"] * ($template["MAX_HEIGHT"] -$height);
    
        $pchart->drawFilledCircle($x, $y, $template["POINT_RADIUS"], 32, 32, 32);

        if ($px!=null && $py!=null) {
            $pchart->drawLine($px, $py, $x, $y, 32, 32, 32);
        }
        $px = $x;
        $py = $y;
    }

    if ($type!="pdf") {
        $pchart->Stroke();
    } else {
        require_once(__DIR__ . '/vendor/autoload.php');

        $pchart->setFontProperties($template["TEXTBOX"]["FONT"], $template["TEXTBOX"]["FONT_SIZE"]);
        $pchart->drawTextBox(
            $template["TEXTBOX"]["GENDER"][0],
            $template["TEXTBOX"]["GENDER"][1],
            $template["TEXTBOX"]["GENDER"][2],
            $template["TEXTBOX"]["GENDER"][3],
            $CAPTIONS["SD_GENDER"][$params['gender']],
            0,
            0,
            0,
            0,
            ALIGN_LEFT,
            false
        );
        $pchart->drawTextBox(
            $template["TEXTBOX"]["BIRTHDAY"][0],
            $template["TEXTBOX"]["BIRTHDAY"][1],
            $template["TEXTBOX"]["BIRTHDAY"][2],
            $template["TEXTBOX"]["BIRTHDAY"][3],
            date('Y.n.j', strtotime($params['birthday'])),
            0,
            0,
            0,
            0,
            ALIGN_LEFT,
            false
        );
        $pchart->drawTextBox(
            $template["TEXTBOX"]["HEIGHT"][0],
            $template["TEXTBOX"]["HEIGHT"][1],
            $template["TEXTBOX"]["HEIGHT"][2],
            $template["TEXTBOX"]["HEIGHT"][3],
            sprintf("%s cm", @round($params['measuringdates'][0]['height'], 2)),
            0,
            0,
            0,
            0,
            ALIGN_LEFT,
            false
        );
        $pchart->drawTextBox(
            $template["TEXTBOX"]["DATE"][0],
            $template["TEXTBOX"]["DATE"][1],
            $template["TEXTBOX"]["DATE"][2],
            $template["TEXTBOX"]["DATE"][3],
            date('Y.n.j', strtotime($params['measuringdates'][0]['date'])),
            0,
            0,
            0,
            0,
            ALIGN_LEFT,
            false
        );
        $pchart->drawTextBox(
            $template["TEXTBOX"]["SD"][0],
            $template["TEXTBOX"]["SD"][1],
            $template["TEXTBOX"]["SD"][2],
            $template["TEXTBOX"]["SD"][3],
            sprintf("%s", @round($result->sd, 1)),
            0,
            0,
            0,
            0,
            ALIGN_LEFT,
            false
        );

        $tmpfile = tmpfile();
        $tmpinfo = stream_get_meta_data($tmpfile);
        $tmppath = $tmpinfo['uri'];
        $pchart->Render($tmppath);

        $pdf= new TCPDF('P', 'mm', 'A4', true, "UTF-8");
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->setFontSubsetting(false);
    
        //ドキュメントの属性を指定する
        $pdf->SetAuthor('NORDICARE.JP');
        $pdf->SetTitle('成長曲線');
    
        //ページの設定を行う
        $pdf->AddPage('P', 'A4');
        $pdf->SetDisplayMode('real');
    
        // 成長曲線画像配置
        $xoff  = 1;
        $yoff  = 1;
    
        $pdf->SetAutoPageBreak(false, 0);

        $pdf->Image($tmppath, 1, 1, 208, 0, '', '');
    
        $filename = sprintf("%s生まれの%s.pdf", date('Y年n月j日', strtotime($params['birthday'])), $CAPTIONS["SD_GENDER"][$params['gender']]);
        // 成長曲線説明文
        $pdfimage = $pdf->Output(
            mb_convert_encoding($filename, 'SJIS-WIN', 'UTF-8'),
            "S"
        );

        header("Pragma: public");
        header("Expires: 0 ");
        header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
        header("Content-Type: application/pdf");
        header("Content-Disposition: inline; filename=\"{$filename}\"");
        echo $pdfimage;
    }
}
