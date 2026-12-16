<?php

/*
 * selfcheck comments
 */
const SD_COMMENT1 = 101;
const SD_COMMENT2 = 102;
const SD_COMMENT3 = 103;
const SD_COMMENT4 = 104;
const SD_COMMENT5 = 105;

/*
 * selfcheck validations
 */
const SD_ERROR = 1000;
const SD_GENDER_EMPTY = 1010;
const SD_GENDER_INVALID = 1011;
const SD_BIRTHDAY_EMPTY = 1020;
const SD_BIRTHDAY_INVALID = 1021;
const SD_DATES_EMPTY = 1030;
const SD_DATE_EMPTY = 1040;
const SD_DATE_INVALID = 1041;
const SD_DATE_OUT_OF_RANGE = 1042;
const SD_HEIGHT_EMPTY = 1050;
const SD_HEIGHT_INVALID = 1051;
const SD_RESULT_ERROR = 1060;

//chartAPI
const API_CHART = "/api/chart.php";

const TEMPLATE_DIR = "./templates/";

const TEMPLATE_MALE_UNDER_SCREEN = 1;
const TEMPLATE_MALE_OVER_SCREEN = 2;
const TEMPLATE_FEMALE_UNDER_SCREEN = 3;
const TEMPLATE_FEMALE_OVER_SCREEN = 4;

const TEMPLATE_MALE_UNDER_PRINT = 5;
const TEMPLATE_MALE_OVER_PRINT = 6;
const TEMPLATE_FEMALE_UNDER_PRINT = 7;
const TEMPLATE_FEMALE_OVER_PRINT = 8;

$TEMPLATE_VALUES = array(
    TEMPLATE_MALE_UNDER_SCREEN => array(
        "FILENAME" => "male-under-screen.png",
        "WIDTH" => 595,
        "HEIGHT" => 775,
        "MARGIN" => array("X"=>38, "Y"=>16),
        "SCALE" => array("X"=>519/7/12, "Y"=>569/105),
        "MAX_HEIGHT" => 135,
        "LINE_WIDTH" => 3,
        "POINT_RADIUS" => 3
    ),
    TEMPLATE_FEMALE_UNDER_SCREEN => array(
        "FILENAME"=>"female-under-screen.png",
        "WIDTH" => 595,
        "HEIGHT" => 775,
        "MARGIN" => array("X"=>38, "Y"=>16),
        "SCALE" => array("X"=>519/7/12, "Y"=>569/105),
        "MAX_HEIGHT" => 135,
        "LINE_WIDTH" => 3,
        "POINT_RADIUS" => 3
    ),
    TEMPLATE_MALE_OVER_SCREEN => array(
        "FILENAME"=>"male-over-screen.png",
        "WIDTH" => 595,
        "HEIGHT" => 842,
        "MARGIN" => array("X"=>42, "Y"=>13),
        "SCALE" => array("X"=>512/20/12, "Y"=>784/150),
        "MAX_HEIGHT" => 190,
        "LINE_WIDTH" => 3,
        "POINT_RADIUS" => 3
    ),

    TEMPLATE_FEMALE_OVER_SCREEN => array(
        "FILENAME"=>"female-over-screen.png",
        "WIDTH" => 595,
        "HEIGHT" => 842,
        "MARGIN" => array("X"=>42, "Y"=>13),
        "SCALE" => array("X"=>512/20/12, "Y"=>784/150),
        "MAX_HEIGHT" => 190,
        "LINE_WIDTH" => 3,
        "POINT_RADIUS" => 3
    ),

    TEMPLATE_MALE_UNDER_PRINT => array(
        "FILENAME"=>"male-under-print.png",
        "WIDTH" => 2480,
        "HEIGHT" => 3508,
        "MARGIN" => array("X"=>134, "Y"=>174),
        "SCALE" => array("X"=>2157/7/12, "Y"=>2373/105),
        "MAX_HEIGHT" => 135,
        "LINE_WIDTH" => 3,
        "POINT_RADIUS" => 3,
        "TEXTBOX" => array(
            "FONT"=>'./assets/Meiryo.ttf',
            "FONT_SIZE"=>36,
            "GENDER"=>array(486, 585, 486, 657),
            "BIRTHDAY"=>array(486, 674, 486, 746),
            "HEIGHT"=>array(486, 757, 486, 829),
            "DATE"=>array(486, 842, 486, 914),
            "SD"=>array(486, 927, 486, 999)
        )
    ),
    TEMPLATE_FEMALE_UNDER_PRINT => array(
        "FILENAME"=>"female-under-print.png",
        "WIDTH" => 2480,
        "HEIGHT" => 3508,
        "MARGIN" => array("X"=>134, "Y"=>174),
        "SCALE" => array("X"=>2157/7/12, "Y"=>2373/105),
        "MAX_HEIGHT" => 135,
        "LINE_WIDTH" => 3,
        "POINT_RADIUS" => 3,
        "TEXTBOX" => array(
            "FONT"=>'./assets/Meiryo.ttf',
            "FONT_SIZE"=>36,
            "GENDER"=>array(486, 585, 486, 657),
            "BIRTHDAY"=>array(486, 674, 486, 746),
            "HEIGHT"=>array(486, 757, 486, 829),
            "DATE"=>array(486, 842, 486, 914),
            "SD"=>array(486, 927, 486, 999)
        )
    ),
    TEMPLATE_MALE_OVER_PRINT => array(
        "FILENAME"=>"male-over-print.png",
        "WIDTH" => 2480,
        "HEIGHT" => 3508,
        "MARGIN" => array("X"=>172, "Y"=>206),
        "SCALE" => array("X"=>2160/20/12, "Y"=>3046/170),
        "MAX_HEIGHT" => 200,
        "LINE_WIDTH" => 3,
        "POINT_RADIUS" => 3,
        "TEXTBOX" => array(
            "FONT"=>'./assets/Meiryo.ttf',
            "FONT_SIZE"=>36,
            "GENDER"=>array(512, 673, 512, 745),
            "BIRTHDAY"=>array(512, 762, 512, 834),
            "HEIGHT"=>array(512, 845, 512, 917),
            "DATE"=>array(512, 930, 512, 1002),
            "SD"=>array(512, 1015, 512, 1087)
        )
    ),
    TEMPLATE_FEMALE_OVER_PRINT => array(
        "FILENAME"=>"female-over-print.png",
        "WIDTH" => 2480,
        "HEIGHT" => 3508,
        "MARGIN" => array("X"=>172, "Y"=>206),
        "SCALE" => array("X"=>2160/20/12, "Y"=>3046/170),
        "MAX_HEIGHT" => 200,
        "LINE_WIDTH" => 3,
        "POINT_RADIUS" => 3,
        "TEXTBOX" => array(
            "FONT"=>'./assets/Meiryo.ttf',
            "FONT_SIZE"=>36,
            "GENDER"=>array(512, 673, 512, 745),
            "BIRTHDAY"=>array(512, 762, 512, 834),
            "HEIGHT"=>array(512, 845, 512, 917),
            "DATE"=>array(512, 930, 512, 1002),
            "SD"=>array(512, 1015, 512, 1087)
        )
    )
);

$CAPTIONS = array(
    "SD_GENDER"=>array(0=>"男子", 1=>"女子")
);

$COMMENTS = array(
    SD_COMMENT1 => "お子様の身長ＳＤスコアは同性同年齢のお子様の中で-２ＳＤ以下です。お子様の成長にご心配があれば、小児科への受診をお勧めします。",
    SD_COMMENT2 => "お子様の身長ＳＤスコアは-２ＳＤから-１ＳＤの範囲内にあります。",
    SD_COMMENT3 => "お子様の身長ＳＤスコアは±１ＳＤの範囲内にあります。",
    SD_COMMENT4 => "お子様の身長スコアは＋１ＳＤから＋２ＳＤの範囲内にあります。",
    SD_COMMENT5 => "お子様の身長ＳＤスコアは同性同年齢のお子様の中で＋２ＳＤ以上です。お子様の成長にご心配があれば、小児科への受診をお勧めします。"
);

$VALIDATE_MESSAGES = array(
    SD_ERROR             => "入力に誤りがあります",
    SD_GENDER_INVALID    => "性別の値が不正です.",
    SD_BIRTHDAY_EMPTY    => "生年月日が選択されていません.",
    SD_BIRTHDAY_INVALID  => "生年月日の値が不正です.",
    SD_DATES_EMPTY       => "測定データがありません.",
    SD_DATE_EMPTY        => "測定日が選択されていません.",
    SD_DATE_INVALID      => "測定日の値が不正です.",
    SD_DATE_OUT_OF_RANGE => "17歳7ヶ月以降のデータはございません.",
    SD_HEIGHT_EMPTY      => "身長が入力されていません.",
    SD_HEIGHT_INVALID    => "身長は数字で入力して下さい."
);
