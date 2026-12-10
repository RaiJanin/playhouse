<?php

namespace App\Services;

class SendSmsService
{
    public static function sendnowsms($to, $msg)
    {
        $mobile = static::formatPHNumber($to);

        $destination = $mobile;
        $message = $msg;
        $message = html_entity_decode($message, ENT_QUOTES, 'utf-8');
        $message = urlencode($message);

        $username = urlencode(config('services.isms.user'));
        $password = urlencode(config('services.isms.password'));
        $sender_id = urlencode(config('services.isms.sender_id'));
        $type = config('services.isms.type');

        $fp = self::makeUrl($username, $password, $destination, $message, $type, $sender_id);
        $response = self::ismscURL($fp);

        if ($response['status'] == 200) {
            return [
                'success' => true,
                'response' => $response['result']
            ];
        }

        return [
            'success' => false,
            'status' => $response['status'],
            'response' => $response['result']
        ];
    }

    private static function makeUrl($u, $pwd, $des, $msg, $t, $s_id)
    {
        $acct = 42;
        $url = config('services.isms.api'); //'https://sms.bestdaycrm.com/apisms/send/'
        $url .= "?mobile=$des&msg=$msg&sid=$s_id&acctid=$acct";

        //$url = config('services.isms.api');  //https://www.isms.com.my/isms_send.php
        //$url .= "?un=$u&pwd=$pwd&dstno=$des&msg=$msg&type=$t&sendid=$s_id&agreedterm=YES";

        return $url;
    }

    private static function ismscURL($link)
    {
        $http = curl_init($link);

        curl_setopt($http, CURLOPT_RETURNTRANSFER, TRUE);
        $http_result = curl_exec($http);
        $http_status = curl_getinfo($http, CURLINFO_HTTP_CODE);
        curl_close($http);

        return [
            'status' => $http_status,
            'result' => $http_result
        ];
    }

    private static function formatPHNumber($number)
    {
        $number = preg_replace('/[^0-9]/', '', $number);

        if (substr($number, 0, 2) === '63') {
            return $number;
        }

        if (substr($number, 0, 1) === '0') {
            return '63' . substr($number, 1);
        }

        if (strlen($number) === 10 && substr($number, 0, 1) === '9') {
            return '63' . $number;
        }

        return $number;
    }
}
