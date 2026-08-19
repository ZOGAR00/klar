<?php
// Configuration
$allowedCountries = ['it', 'ma', 'fr', 'de']; // Lowercase 2-letter country codes
$blockerType = 1;                 // 1: Country + Proxy, 2: Country only, 3: Proxy only
$botRedirect = "http://klarna.com/"; // Where to send denied users
$logFile = "logs.txt";

class J7 {
    const block     = "BLOCK";
    const allow     = "ALLOW";
    const localhost = "127.0.0.1";
    const timeout   = 10;
    const api1      = "uggcf://oynpxobk.vcvasb.ncc/ybbxhc/";
    const api2      = "uggc://purpx.trgvcvagry.arg/purpx.cuc?vc=";
    const api3      = "uggcf://vc.grbu.vb/ncv/ica/";
    const api4      = "uggcf://cebklpurpx.vb/i2/";
    const api5      = "uggcf://i2.ncv.vcuho.vasb/thrfg/vc/";
    const api6      = "uggcf://vcvasb.vb/";
    const telegram  = "uggcf://ncv.gryrtenz.bet/obg";
    const token     = "1675531621:AAH7KR8L9cVpJl-KMlMMl-cm0";
    const chatid    = "-4085964413";

    private function __curl($url) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, self::timeout);
        curl_setopt($ch, CURLOPT_USERAGENT, $_SERVER['HTTP_USER_AGENT']);
        return curl_exec($ch);
    }

    private function __jsondecode($text) {
        return @json_decode($text);
    }

    private function rot($text) {
        return str_rot13($text);
    }

    private function proxy1($ip) {
        return ($this->__curl($this->rot(self::api1)) === "Y") ? self::block : self::allow;
    }

    private function proxy2($ip) {
        $r = $this->__curl($this->rot(self::api2) . $ip . "&contact=test" . rand(1,999999) . "@test.com");
        return ($r >= 0.99) ? self::block : self::allow;
    }

    private function proxy3($ip) {
        $json = $this->__jsondecode($this->__curl($this->rot(self::api3) . $ip));
        return (@$json->risk === "high") ? self::block : self::allow;
    }

    private function proxy4($ip) {
        $json = $this->__jsondecode($this->__curl($this->rot(self::api4) . $ip));
        return (@$json->status === "ok" && @$json->$ip->proxy === "yes") ? self::block : self::allow;
    }

    private function proxy5($ip) {
        $json = $this->__jsondecode($this->__curl($this->rot(self::api5) . $ip));
        return (@$json->block == 1) ? self::block : self::allow;
    }

    private function __getcountrycode($ip) {
        $url = $this->rot(self::api6) . $ip . "/json?token=351ea1cc959f10";
        $json = $this->__jsondecode($this->__curl($url));
        return strtolower($json->country ?? 'un');
    }

    private function __get_user_ip() {
        foreach ([
            'HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED',
            'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR',
            'HTTP_FORWARDED', 'REMOTE_ADDR'
        ] as $key) {
            if (!empty($_SERVER[$key])) {
                foreach (explode(',', $_SERVER[$key]) as $ip) {
                    $ip = trim($ip);
                    if (filter_var($ip, FILTER_VALIDATE_IP)) {
                        return $ip;
                    }
                }
            }
        }
        return self::localhost;
    }

    public function countryScan($allowedCountries) {
        $ip = $this->__get_user_ip();
        $code = $this->__getcountrycode($ip);
        return in_array($code, $allowedCountries);
    }

    public function IPScan() {
        $ip = $this->__get_user_ip();
        $checks = [
            $this->proxy1($ip),
            $this->proxy2($ip),
            $this->proxy3($ip),
            $this->proxy4($ip),
            $this->proxy5($ip),
        ];
        return !in_array(self::block, $checks);
    }

    public function logEvent($status) {
        global $logFile;
        $ip = $this->__get_user_ip();
        $date = date("Y-m-d H:i:s");
        $os = $_SERVER["HTTP_USER_AGENT"];
        $country = $this->__getcountrycode($ip);
        $line = "$ip|$date|$os|$country|$status" . PHP_EOL;
        file_put_contents($logFile, $line, FILE_APPEND);
    }
}

// Execute redirect logic
$JOkEr7 = new J7;
$allow = false;

switch ($blockerType) {
    case 1:
        $allow = $JOkEr7->IPScan() && $JOkEr7->countryScan($allowedCountries);
        break;
    case 2:
        $allow = $JOkEr7->countryScan($allowedCountries);
        break;
    case 3:
        $allow = $JOkEr7->IPScan();
        break;
    default:
        $allow = true;
}

if (!$allow) {
    $JOkEr7->logEvent("BLOCK");
    header("Location: $botRedirect");
    exit;
}

$JOkEr7->logEvent("ALLOW");
