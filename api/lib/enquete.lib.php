<?php
date_default_timezone_set('Asia/Tokyo');
require_once('./config/db.config.php');

const TABLE_ENQUETE = 'enquetes2';


/**
 * Undocumented class
 */
class ENQUETE extends TABLE
{
    public function __construct()
    {
        parent::__construct(
            TABLE_ENQUETE,
            (object)array(
                "family_name"       => new Column(PDO::PARAM_STR, null, "保護者のお名前（姓）", array("isRequired")),
                "first_name"        => new Column(PDO::PARAM_STR, null, "保護者のお名前（名）", array("isRequired")),
                "family_name_kana"  => new Column(PDO::PARAM_STR, null, "保護者のお名前（セイ）", array("isRequired")),
                "first_name_kana"   => new Column(PDO::PARAM_STR, null, "保護者のお名前（メイ）", array("isRequired")),
                "age"               => new Column(PDO::PARAM_INT, null, "保護者の年齢", null),
                "sex"               => new Column(PDO::PARAM_INT, null, "保護者の性別", null),
                "zip1"              => new Column(PDO::PARAM_STR, null, "郵便番号1", array("isRequired",)),
                "zip2"              => new Column(PDO::PARAM_STR, null, "郵便番号2", array("isRequired")),
                "address1"          => new Column(PDO::PARAM_STR, null, "ご住所1", array("isRequired")),
                "address2"          => new Column(PDO::PARAM_STR, null, "ご住所2", null),
                "phone1"            => new Column(PDO::PARAM_STR, null, "電話番号1", array("isRequired")),
                "phone2"            => new Column(PDO::PARAM_STR, null, "電話番号2", array("isRequired")),
                "phone3"            => new Column(PDO::PARAM_STR, null, "電話番号3", null),
                "child_age"         => new Column(PDO::PARAM_INT, null, "お子様の年齢", null),
                "child_sex"         => new Column(PDO::PARAM_INT, null, "お子様の性別", null)
            )
        );
    }
}

/**
 * Undocumented class
 */
class TABLE
{
    public $columns;
    public $name;
    public $messages = null;

    private $pdo = null;
        
    public function __construct($name, $columns)
    {
        $this->name = $name;

        $this->columns = $columns;
        foreach ($columns as $key=>$column) {
            $this->{$key} = $column->value;
        }
        try {
            $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8', DB_HOST, DB_NAME);
            $this->pdo = new PDO($dsn, DB_USER, DB_PASSWORD, array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,PDO::ATTR_EMULATE_PREPARES => false));
        } catch (PDOException $e) {
            $this->messages = array(new MESSAGE(ENQUETE_ERROR, $this->name, 'DBエラー:'.$e->getMessage()));
        }
    }

    public function setValues($values)
    {
        if ($values!=null) {
            foreach ($values as $key=>$val) {
                $this->columns->{$key}->value = $val;
                $this->{$key} = $val;
            }
        }
    }

    public function valid()
    {
        $messages = array();
        foreach ($this->columns as $key=>$column) {
            if (!$column->valid()) {
                $messages = array_merge($messages, $column->messages);
            }
        }
        $this->messages = $messages;
        return (count($messages)==0);
    }
    public function selectByPeriod($from="2020/01/01", $to="2099/12/31")
    {
        if ($this->pdo) {
            $sql = sprintf("SELECT * from %s where DATE_FORMAT(logged_at, '%%Y/%%m/%%d') BETWEEN :from AND :to", $this->name);
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue("from", $from);
            $stmt->bindValue("to", $to);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC|PDO::FETCH_UNIQUE);
        }
        return null;
    }
    public function insert()
    {
        if ($this->pdo) {
            $keys = array();
            $vals = array();
            $placeholders = array();
            foreach ($this->columns as $key=>$column) {
                $keys[] = sprintf("%s", $key);
            }
            $keys[] = "ip";

            $sql = sprintf("INSERT INTO `%s` (%s, logged_at) VALUES (:%s, NOW());", $this->name, join(', ', $keys), join(', :', $keys));
            $stmt = $this->pdo->prepare($sql);

            foreach ($this->columns as $key=>$column) {
                $stmt->bindValue($key, $column->getValue());
            }
            $stmt->bindValue("ip", $_SERVER['REMOTE_ADDR']);
            return $stmt->execute();
        }
        return false;
    }
}

/**
 * Undocumented class
 */
class Column
{
    public $type = null;
    public $value = null;
    public $name = null;
    public $validators = null;
    public $messages = null;

    public function __construct($type, $value, $name, $validators)
    {
        $this->type = $type;
        $this->value = $value;
        $this->name = $name;
        $this->validators = $validators;
    }

    public function setValue($val)
    {
        $this->value = $val;
    }

    public function getValue()
    {
        return $this->value;
    }

    public function valid()
    {
        $messages = array();
        if ($this->validators!=null) {
            foreach ($this->validators as $validator) {
                $code = $validator($this->value);
                if ($code!=ENQUETE_VALID) {
                    $messages[] = new MESSAGE($code, $this->name);
                }
            }
        }
        $this->messages = $messages;
        return (count($messages)==0);
    }
}

class MESSAGE
{
    public $code = null;
    public $key = null;
    public $info = null;

    public function __construct($code, $key, $info = null)
    {
        $this->code = $code;
        $this->key = $key;
        $this->info = $info;
    }

    public function message()
    {
        global $ENQUETE_MESSAGES;
        return sprintf($ENQUETE_MESSAGES[$this->code], $this->key, $this->info);
    }
}


/**
 * Undocumented function
 *
 * @param [type] $val
 * @return boolean
 */
function isRequired($val)
{
    return (isset($val) && $val!="" && $val!=null)?ENQUETE_VALID:ENQUETE_EMPTY;
}

/**
 * Undocumented function
 *
 * @param [type] $val
 * @return boolean
 */
function isNumber($val)
{
    return (!isset($val) || $val=="" || $val==null || is_numeric($val))?ENQUETE_VALID:ENQUETE_INVALID;
}

/**
 * Undocumented function
 *
 * @param [type] $val
 * @return boolean
 */
function is1or2($val)
{
    return (!isset($val) || $val=="" || $val==null ||$val==1 || $val==2)?ENQUETE_VALID:ENQUETE_OUT_OF_RANGE;
}
