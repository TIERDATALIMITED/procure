<?php


use \Illuminate\Support\Facades\Config;
use \Illuminate\Support\Facades\DB;
use App\models\entities\company_settings;
use Illuminate\Support\Facades\Artisan;

function findAllTags($doc)
{
  preg_match_all("/\[[^\]]*\]/ ", $doc, $matches);

  return array_chunk($matches[0], 2);
}

function replaceTagsWithValueLof($vals, $doc)
{
  $parsed_doc = $doc;

  foreach ($vals as  $val) {
    $search_array = array_keys($val);

    $search_str = implode(" - ", $search_array);

    $parsed_doc = str_replace($search_str, $val[$search_array[0]], $parsed_doc);
  }

  return $parsed_doc;
}

function formatPhoneNumberMpesa($phone_number)
{
  //check if number is not formated

  $phone_number = str_replace(' ', '', $phone_number);

  if (substr($phone_number, 0, 1) == "0") {
    if (strlen($phone_number) == 10) {
      return "254" . substr($phone_number, 1, 9);
    }
  } else {
    return $phone_number;
  }
}

function stkPushInstallments($phone_number, $amount)
{
  $client = new \GuzzleHttp\Client();

  try {
    $client->request('GET', 'http://localhost:8085/api/stkPushInstallmentsProcure/' . $phone_number . '/' . $amount);

    return returnSuccess();
  } catch (\GuzzleHttp\Exception\GuzzleException $e) {
    return returnFailure($e->getMessage());
  }
}

function encryptIt($q)
{
  return encrypt($q);
}

function decryptIt($q)
{
  return decrypt($q);
}


/*function sendMessage($recipient, $message)
{
    $auth_key = base64_encode("CentumRE:Centum123!");
    $curl = curl_init();

    $recipient = formatPhoneNumber($recipient);

    curl_setopt_array($curl, array(
        CURLOPT_URL => "http://api.infobip.com/sms/1/text/single",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => "{ \"from\":\"Centum\", \"to\":\"$recipient\", \"text\":\"$message.\" }",
        CURLOPT_HTTPHEADER => array(
            "accept: application/json",
            "authorization: Basic ".$auth_key,
            "content-type: application/json"
        ),
    ));

    $response = curl_exec($curl);
    $err = curl_error($curl);

    curl_close($curl);
}*/



function sendMessage($recipient, $message)
{

  $headers = [
    'Content-Type' => 'application/x-www-form-urlencoded',
    'apiKey' => 'f4800ea0a1f4f17aa4cb31fc3fab2ac48cb1f934c6164507a58043a54b33957d'
  ];


  $client = new \GuzzleHttp\Client();


  try {

    $client->request(
      'POST',
      'https://api.africastalking.com/version1/messaging',
      [
        'form_params' => [
          'username' => "CBSolutions",
          'to' => formatPhoneNumber($recipient),
          'message' => $message,
          'from' => "CENTUM_RE"
        ],
        'headers' => $headers,
      ]
    );

    //dd($response->getBody()->getContents());

  } catch (\GuzzleHttp\Exception\GuzzleException $e) {
    dd($e->getMessage());
  }
}

function formatPhoneNumber($phone_number)
{
  //check if number is not formated

  $phone_number = str_replace(' ', '', $phone_number);

  if (substr($phone_number, 0, 1) == "0") {
    if (strlen($phone_number) == 10) {
      return "+254" . substr($phone_number, 1, 9);
    }
  } else {
    return $phone_number;
  }
}

function sendEmailWithAttachment($to_email, $message, $subject, $mailAttachments)
{
  $client = new \GuzzleHttp\Client();

  try {

    $client->request('POST', 'http://105.27.226.135:8082/api/sendEmail', [
      'json' => [
        'from_email' => "support@centum.co.ke",
        'to_email' => $to_email,
        'app_password' => "klhtyfvndwghkdcr",
        'message' => $message,
        'mailAttachments' => $mailAttachments,
        'subject' => $subject
      ]
    ]);

    return returnSuccess();
  } catch (\GuzzleHttp\Exception\GuzzleException $e) {
    return returnFailure($e->getMessage());
  }
}

function getAccessToken($to_email, $message, $subject, $mailAttachments)
{
  $client = new \GuzzleHttp\Client();

  try {

    $client->request('POST', 'http://105.27.226.135:8082/api/sendEmail', [
      'json' => [
        'from_email' => "support@centum.co.ke",
        'to_email' => $to_email,
        'app_password' => "klhtyfvndwghkdcr",
        'message' => $message,
        'mailAttachments' => $mailAttachments,
        'subject' => $subject
      ]
    ]);

    return returnSuccess();
  } catch (\GuzzleHttp\Exception\GuzzleException $e) {
    return returnFailure($e->getMessage());
  }
}

function postToQB($qb_data)
{

  $headers = [
    'Authorization' => 'Bearer eyJlbmMiOiJBMTI4Q0JDLUhTMjU2IiwiYWxnIjoiZGlyIn0..AG9fwxNIJfoJPyPN8-ZljA.YBQFZduXSd-0wfGaeAHmUtwh-1chF4NTE2iC8umX-RAw7c1SF2Eo0ttItORbHFdBdfMEUXABOMC4i1vjvoAAt2zFXm0TsRPg8Hfa8L8VPVh73ot6baJLHi0izHph3Z0J7ONS1xQzjBg5I9UmQRfK7sYtO4CzN4fIkAs5wAkyaIBvYWQVKEmGFzM0N2ms1YL2piuBiNFylS5Ourxldp--zciMBQcdm-FROODCjNNYuKy2kTxoPSBTuEEB0QLQ2OGEY0Kc4hxB8DoyR3xMjsRrIHK12bWvKM_Z8NkGxkJdLzG41NkWBh_RsnEvqXl1IEPSgzau50kozfhlzag5ms4wBhvNmOW8T9vQWrnb5X7VCLRxScbTgQLx_2-JbFFIcFyHlCQb5DEU_J0symmKsS6pRXJXRqUP1aB55pd1LA9CmeOa5-xDn2c1oCXyL_VCxKZ9kR2n-BrPgbwqLkULoN7TdBczJbYIWnfT0jC9DEX_OVeLzoVQ32TXMB_vHzxub6dBN-EVFtVmdCWHLxK_Y8vFXNCd48qE6ASkXf7ZTtDSgWgFP7NoDjsb3LGmapVQJGx743m0i-lKGtFbt5HaEeyvx6lNj-f0FVZUyK-8FqcVDgBtCJQRWiPBFjlp9hEDpcmHQvbpEyJO1TLTLukz2ze2XbpAlyb71K2Mg2z5lXmybDpim2kQDiMrLJoJcp0BJD2WeMn5K1XsGSdr6QgLmNWluqhoHUJ4YFmHbcjSmfpSoto-Zaf-jMMGvERm_rU5Bs9v.o0umoxD6XIx23evL9YV2Aw',
    'Content-Type' => 'application/json'
  ];
  $client = new \GuzzleHttp\Client(['headers' => $headers]);

  try {


    $response = $client->request('POST', 'https://sandbox-quickbooks.api.intuit.com/v3/company/4620816365167536140/purchaseorder?minorversion=12', [
      'json' => $qb_data,
    ]);

    return $response->getBody()->getContents();
  } catch (\GuzzleHttp\Exception\GuzzleException $e) {
    return returnFailure($e->getMessage());
  }
}


function sendEmail($to_email, $message, $subject)
{
  $client = new \GuzzleHttp\Client();

  /*$account_id = 0;

    setAdminConnection();

    if(!is_null(auth()->user())){
        $user = DB::table("users")->where("email","=",auth()->user()->email)->first();
        $company = DB::table("company")->where("database_name", $user->current_database)->first();

        $account_id = $company->account_id;

    }

    $account = DB::table("accounts")->where("id", $account_id)->first();*/

  try {

    /*if(!is_null($account)){

            if(!is_null($account->smtp_host)){
                $email_details = array(
                    'from_email' => $account->smtp_email,
                    'to_email' => $to_email,
                    'app_password' => $account->smtp_password,
                    'smtp_port' => $account->smtp_port,
                    'smtp_host' => $account->smtp_host,
                    'smtp_email_provider' => $account->smtp_email_provider,
                    'message' => $message,
                    'mailAttachments' => array(),
                    'subject' => $subject
                );
            }
            else{
                $email_details = array(
                    'from_email' => "support@centum.co.ke",
                    'to_email' => $to_email,
                    'smtp_host' => "smtp.office365.com",
                    'smtp_port' => "587",
                    'smtp_email_provider' => "outlook",
                    'app_password' => "klhtyfvndwghkdcr",
                    'message' => $message,
                    'mailAttachments' => array(),
                    'subject' => $subject
                );
            }
        }
        else{
            $email_details = array(
                'from_email' => "support@centum.co.ke",
                'to_email' => $to_email,
                'smtp_host' => "smtp.office365.com",
                'smtp_port' => "587",
                'smtp_email_provider' => "outlook",
                'app_password' => "klhtyfvndwghkdcr",
                'message' => $message,
                'mailAttachments' => array(),
                'subject' => $subject
            );
        }*/

    $email_arr = explode("@", $to_email);
    info($email_arr);

    if ($email_arr[1] == "beenergy.co") {
      $email_details = array(
        'from_email' => "info@procure.ke",
        'to_email' => $to_email,
        'smtp_host' => "smtp.office365.com",
        'smtp_port' => "587",
        'smtp_email_provider' => "outlook",
        'app_password' => "qggdvnckcdrzzqbv",
        'message' => $message,
        'mailAttachments' => array(),
        'subject' => $subject
      );
      // $email_details = array(
      //   'from_email' => "procurement@beenergy.co",
      //   'to_email' => $to_email,
      //   'smtp_host' => "smtp.bizmail.yahoo.com",
      //   'smtp_port' => "587",
      //   'smtp_email_provider' => "custom",
      //   'app_password' => "kvybhyoneezkaxpw",
      //   'message' => $message,
      //   'mailAttachments' => array(),
      //   'subject' => $subject
      // );
    } else {
      $email_details = array(
        'from_email' => "info@procure.ke",
        'to_email' => $to_email,
        'smtp_host' => "smtp.office365.com",
        'smtp_port' => "587",
        'smtp_email_provider' => "outlook",
        'app_password' => "qggdvnckcdrzzqbv",
        'message' => $message,
        'mailAttachments' => array(),
        'subject' => $subject
      );
    }

    $emailResponse =   $client->request('POST', 'http://64.23.226.7:4040/api/sendCustomEmail', [
      'json' => $email_details
    ]);
    info('REsponse');
    info("Email response: " . print_r($emailResponse, true));

    $emailResponseBody = json_decode($emailResponse->getBody(), true);

    return returnSuccess();
  } catch (\GuzzleHttp\Exception\GuzzleException $e) {
    info("Error");
    info($e);
    return returnFailure($e->getMessage());
  }
}

function sendAndroidPushNotification($registration_ids, $data, $notification)
{
  try {
    define('GOOGLE_API_KEY', env("GOOGLE_API_KEY", ""));

    $url = env("FCM_URL", "");

    $result_arr = array();

    $partialTokens = array_chunk($registration_ids, 1000, false);

    ignore_user_abort();
    ob_start();

    foreach ($partialTokens as $tokens) {
      $fields = array(
        'registration_ids' => $tokens,
        'notification' => $notification,
        'data' => $data
      );

      $fields = json_encode($fields);

      $headers = array(
        'Authorization:key=' . GOOGLE_API_KEY,
        'Content-Type: application/json'
      );

      $ch = curl_init();

      curl_setopt($ch, CURLOPT_URL, $url);
      curl_setopt($ch, CURLOPT_POST, true);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
      curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
      curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);

      $result = curl_exec($ch);

      curl_close($ch);

      array_push($result_arr, json_decode($result, true));


      if ($result === false)
        return returnFailure(curl_error());
    }

    ob_flush();

    return  returnSuccess();
  } catch (Exception $e) {
    return returnFailure($e->getMessage());
  }
}


function returnSuccess()
{
  return array("success" => true);
}

function returnSuccessJson()
{
  return array("status_code" => 200);
}

function returnFailure($message)
{
  return array("success" => false, "message" => $message);
}

function returnFailureJson($message)
{
  return array("status_code" => 300, "message" => $message);
}


function setAdminConnection()
{
  DB::purge("mysql");

  Config::set('database.connections.mysql.host', "127.0.0.1");
  Config::set('database.connections.mysql.database', "proc_main_db");
  Config::set('database.connections.mysql.username', "root");
  Config::set('database.connections.mysql.password',  config('database.admin_connection_db_password'));
  // Config::set('database.connections.mysql.password', "Inc0rr3ct!");
  // Config::set('database.connections.mysql.password', "");

  //DB::setDefaultConnection("mysql");
  DB::reconnect('mysql');
}

function setTenantConnection($database)
{
  DB::purge("mysql");

  Config::set('database.connections.mysql.host', "127.0.0.1");
  Config::set('database.connections.mysql.database', $database);
  Config::set('database.connections.mysql.username', "root");
  Config::set('database.connections.mysql.password',  config('database.tenant_connection_db_password'));
  // Config::set('database.connections.mysql.password', "Inc0rr3ct!");
  // Config::set('database.connections.mysql.password', "");

  DB::reconnect('mysql');
}

function getDefaultCurrency()
{

  $company_settings = \App\company_details::first();
  $currencies = array(
    "United Arab Emirates Dirham" => "AED",
    "Afghan Afghani" => "AFN",
    "Albanian Lek" => "ALL",
    "Armenian Dram" => "AMD",
    "Netherlands Antillean Guilder" => "ANG",
    "Angolan Kwanza" => "AOA",
    "Argentine Peso" => "ARS",
    "Australian Dollar" => "AUD",
    "Aruban Florin" => "AWG",
    "Azerbaijani Manat" => "AZN",
    "Bosnia-Herzegovina Convertible Mark" => "BAM",
    "Barbadian Dollar" => "BBD",
    "Bangladeshi Taka" => "BDT",
    "Bulgarian Lev" => "BGN",
    "Bahraini Dinar" => "BHD",
    "Burundian Franc" => "BIF",
    "Bermudan Dollar" => "BMD",
    "Brunei Dollar" => "BND",
    "Bolivian Boliviano" => "BOB",
    "Brazilian Real" => "BRL",
    "Bahamian Dollar" => "BSD",
    "Bitcoin" => "BTC",
    "Bhutanese Ngultrum" => "BTN",
    "Botswanan Pula" => "BWP",
    "Belarusian Ruble" => "BYN",
    "Belize Dollar" => "BZD",
    "Canadian Dollar" => "CAD",
    "Congolese Franc" => "CDF",
    "Swiss Franc" => "CHF",
    "Chilean Unit of Account (UF)" => "CLF",
    "Chilean Peso" => "CLP",
    "Chinese Yuan (Offshore)" => "CNH",
    "Chinese Yuan" => "CNY",
    "Colombian Peso" => "COP",
    "Costa Rican Colón" => "CRC",
    "Cuban Convertible Peso" => "CUC",
    "Cuban Peso" => "CUP",
    "Cape Verdean Escudo" => "CVE",
    "Czech Republic Koruna" => "CZK",
    "Djiboutian Franc" => "DJF",
    "Danish Krone" => "DKK",
    "Dominican Peso" => "DOP",
    "Algerian Dinar" => "DZD",
    "Egyptian Pound" => "EGP",
    "Eritrean Nakfa" => "ERN",
    "Ethiopian Birr" => "ETB",
    "Euro" => "EUR",
    "Fijian Dollar" => "FJD",
    "Falkland Islands Pound" => "FKP",
    "British Pound Sterling" => "GBP",
    "Georgian Lari" => "GEL",
    "Guernsey Pound" => "GGP",
    "Ghanaian Cedi" => "GHS",
    "Gibraltar Pound" => "GIP",
    "Gambian Dalasi" => "GMD",
    "Guinean Franc" => "GNF",
    "Guatemalan Quetzal" => "GTQ",
    "Guyanaese Dollar" => "GYD",
    "Hong Kong Dollar" => "HKD",
    "Honduran Lempira" => "HNL",
    "Croatian Kuna" => "HRK",
    "Haitian Gourde" => "HTG",
    "Hungarian Forint" => "HUF",
    "Indonesian Rupiah" => "IDR",
    "Israeli New Sheqel" => "ILS",
    "Manx pound" => "IMP",
    "Indian Rupee" => "INR",
    "Iraqi Dinar" => "IQD",
    "Iranian Rial" => "IRR",
    "Icelandic Króna" => "ISK",
    "Jersey Pound" => "JEP",
    "Jamaican Dollar" => "JMD",
    "Jordanian Dinar" => "JOD",
    "Japanese Yen" => "JPY",
    "Kenyan Shilling" => "KES",
    "Kyrgystani Som" => "KGS",
    "Cambodian Riel" => "KHR",
    "Comorian Franc" => "KMF",
    "North Korean Won" => "KPW",
    "South Korean Won" => "KRW",
    "Kuwaiti Dinar" => "KWD",
    "Cayman Islands Dollar" => "KYD",
    "Kazakhstani Tenge" => "KZT",
    "Laotian Kip" => "LAK",
    "Lebanese Pound" => "LBP",
    "Sri Lankan Rupee" => "LKR",
    "Liberian Dollar" => "LRD",
    "Lesotho Loti" => "LSL",
    "Libyan Dinar" => "LYD",
    "Moroccan Dirham" => "MAD",
    "Moldovan Leu" => "MDL",
    "Malagasy Ariary" => "MGA",
    "Macedonian Denar" => "MKD",
    "Myanma Kyat" => "MMK",
    "Mongolian Tugrik" => "MNT",
    "Macanese Pataca" => "MOP",
    "Mauritanian Ouguiya (pre-2018)" => "MRO",
    "Mauritanian Ouguiya" => "MRU",
    "Mauritian Rupee" => "MUR",
    "Maldivian Rufiyaa" => "MVR",
    "Malawian Kwacha" => "MWK",
    "Mexican Peso" => "MXN",
    "Malaysian Ringgit" => "MYR",
    "Mozambican Metical" => "MZN",
    "Namibian Dollar" => "NAD",
    "Nigerian Naira" => "NGN",
    "Nicaraguan Córdoba" => "NIO",
    "Norwegian Krone" => "NOK",
    "Nepalese Rupee" => "NPR",
    "New Zealand Dollar" => "NZD",
    "Omani Rial" => "OMR",
    "Panamanian Balboa" => "PAB",
    "Peruvian Nuevo Sol" => "PEN",
    "Papua New Guinean Kina" => "PGK",
    "Philippine Peso" => "PHP",
    "Pakistani Rupee" => "PKR",
    "Polish Zloty" => "PLN",
    "Paraguayan Guarani" => "PYG",
    "Qatari Rial" => "QAR",
    "Romanian Leu" => "RON",
    "Serbian Dinar" => "RSD",
    "Russian Ruble" => "RUB",
    "Rwandan Franc" => "RWF",
    "Saudi Riyal" => "SAR",
    "Solomon Islands Dollar" => "SBD",
    "Seychellois Rupee" => "SCR",
    "Sudanese Pound" => "SDG",
    "Swedish Krona" => "SEK",
    "Singapore Dollar" => "SGD",
    "Saint Helena Pound" => "SHP",
    "Sierra Leonean Leone" => "SLL",
    "Somali Shilling" => "SOS",
    "Surinamese Dollar" => "SRD",
    "South Sudanese Pound" => "SSP",
    "São Tomé and Príncipe Dobra (pre-2018)" => "STD",
    "São Tomé and Príncipe Dobra" => "STN",
    "Salvadoran Colón" => "SVC",
    "Syrian Pound" => "SYP",
    "Swazi Lilangeni" => "SZL",
    "Thai Baht" => "THB",
    "Tajikistani Somoni" => "TJS",
    "Turkmenistani Manat" => "TMT",
    "Tunisian Dinar" => "TND",
    "Tongan Pa'anga" => "TOP",
    "Turkish Lira" => "TRY",
    "Trinidad and Tobago Dollar" => "TTD",
    "New Taiwan Dollar" => "TWD",
    "Tanzanian Shilling" => "TZS",
    "Ukrainian Hryvnia" => "UAH",
    "Ugandan Shilling" => "UGX",
    "US Dollar" => "USD",
    "Uruguayan Peso" => "UYU",
    "Uzbekistan Som" => "UZS",
    "Venezuelan Bolívar Fuerte" => "VEF",
    "Vietnamese Dong" => "VND",
    "Vanuatu Vatu" => "VUV",
    "Samoan Tala" => "WST",
    "CFA Franc BEAC" => "XAF",
    "Silver Ounce" => "XAG",
    "Gold Ounce" => "XAU",
    "East Caribbean Dollar" => "XCD",
    "Special Drawing Rights" => "XDR",
    "CFA Franc BCEAO" => "XOF",
    "Palladium Ounce" => "XPD",
    "CFP Franc" => "XPF",
    "Platinum Ounce" => "XPT",
    "Yemeni Rial" => "YER",
    "South African Rand" => "ZAR",
    "Zambian Kwacha" => "ZMW",
    "Zimbabwean Dollar" => "ZWL"
  );
  return $currencies[$company_settings->default_currency];
}


function switchCompany($database)
{

  $user = DB::table("users")->where("email", "=", auth()->user()->email)->first();

  DB::table("users")->where("email", "=", auth()->user()->email)->update(["current_database" => $database]);

  DB::commit();

  setTenantConnection($database);

  $user = \App\User::where("email", $user->email)->first();

  \Illuminate\Support\Facades\Artisan::call('cache:clear');

  auth()->logout();

  \Illuminate\Support\Facades\Auth::login($user);
}

function getCurrentCompanyDetails()
{
  setAdminConnection();

  $user = DB::table("users")->where("email", "=", auth()->user()->email)->first();

  $company = DB::table("company")->where("database_name", "=", $user->current_database)->first();
  info('company');
  info(json_encode($company));

  setTenantConnection($user->current_database);

  return $company;
}


function sendNewUserEmail($to_email, $subject)
{
  Artisan::call('log:clear');
  $password_reset_link = url("/") . "/resetPassword/" . encrypt($to_email) . "/" . encrypt(\Carbon\Carbon::now());
  info($password_reset_link);
  $message = "<!DOCTYPE html>
<html>

<head>

  <meta charset =\"utf-8\">
  <meta http-equiv=\"x-ua-compatible\" content=\"ie=edge\">
  <title>Password Reset</title>
  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
  <style type=\"text/css\">
    /**
     * Google webfonts. Recommended to include the .woff version for cross-client compatibility.
     */
    @media screen {
      @font-face {
        font-family: 'Source Sans Pro';
        font-style: normal;
        font-weight: 400;
        src: local('Source Sans Pro Regular'), local('SourceSansPro-Regular'), url(https://fonts.gstatic.com/s/sourcesanspro/v10/ODelI1aHBYDBqgeIAH2zlBM0YzuT7MdOe03otPbuUS0.woff) format('woff');
      }

      @font-face {
        font-family: 'Source Sans Pro';
        font-style: normal;
        font-weight: 700;
        src: local('Source Sans Pro Bold'), local('SourceSansPro-Bold'), url(https://fonts.gstatic.com/s/sourcesanspro/v10/toadOcfmlt9b38dHJxOBGFkQc6VGVFSmCnC_l7QZG60.woff) format('woff');
      }
    }

    /**
     * Avoid browser level font resizing.
     * 1. Windows Mobile
     * 2. iOS / OSX
     */
    body,
    table,
    td,
    a {
      -ms-text-size-adjust: 100%;
      /* 1 */
      -webkit-text-size-adjust: 100%;
      /* 2 */
    }

    /**
     * Remove extra space added to tables and cells in Outlook.
     */
    table,
    td {
      mso-table-rspace: 0pt;
      mso-table-lspace: 0pt;
    }

    /**
     * Better fluid images in Internet Explorer.
     */
    img {
      -ms-interpolation-mode: bicubic;
    }

    /**
     * Remove blue links for iOS devices.
     */
    a[x-apple-data-detectors] {
      font-family: inherit !important;
      font-size: inherit !important;
      font-weight: inherit !important;
      line-height: inherit !important;
      color: inherit !important;
      text-decoration: none !important;
    }

    /**
     * Fix centering issues in Android 4.4.
     */
    div[style*=\"margin: 16px 0;\"] {
      margin: 0 !important;

    }

    body {
      width: 100% !important;
      height: 100% !important;
      padding: 0 !important;
      margin: 0 !important;
    }

    /**
     * Collapse table borders to avoid space between cells.
     */
    table {
      border-collapse: collapse !important;
    }

    a {
      color: #1a82e2;
    }

    img {
      height: auto;
      line-height: 100%;
      text-decoration: none;
      border: 0;
      outline: none;
    }
  </style>

</head>

<body style=\"background-color: #e9ecef;\">

  <!-- start preheader -->
  <div class=\"preheader\" style=\"display: none; max-width: 0; max-height: 0; overflow: hidden; font-size: 1px; line-height: 1px; color: #fff; opacity: 0;\">
    Click the button below to reset your customer account password.
  </div>
  <!-- end preheader -->

  <!-- start body -->
  <table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">
    <!-- start logo -->
    <tr>
      <td align=\"center\" bgcolor=\"#e9ecef\">
        <!--[if (gte mso 9)|(IE)]>
        <table align=\"center\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"600\">
        <tr>
        <td align=\"center\" valign=\"top\" width=\"600\">
        <![endif]-->
        <table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" style=\"max-width: 600px;\">
          <tr>
            <td align=\"center\" valign=\"top\" style=\"padding: 36px 24px;\">
              <a href=\"" . url("/") . "\" target=\"_blank\" style=\"display: inline-block;\">
                <img src=\"" . url("/") . "/images/procure_logo.png\" alt=\"Logo\" border=\"0\" width=\"200\" style=\"display: block; width: 200px; max-width: 200px; min-width: 200px;\">
              </a>
            </td>
          </tr>
        </table>
        <!--[if (gte mso 9)|(IE)]>
        </td>
        </tr>
        </table>
        <![endif]-->
      </td>
    </tr>
    <!-- end logo -->
    <!-- start hero -->
    <tr>
      <td align=\"center\" bgcolor=\"#e9ecef\">
        <!--[if (gte mso 9)|(IE)]>
        <table align=\"center\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"600\">
        <tr>
        <td align=\"center\" valign=\"top\" width=\"600\">
        <![endif]-->
        <table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\"
          style=\"max-width: 600px;\">
          <tr>
            <td align=\"left\" bgcolor=\"#ffffff\"
              style=\"padding: 36px 24px 0; font-family: 'Source Sans Pro', Helvetica, Arial, sans-serif; border-top: 3px solid #d4dadf;\">
              <h1
                style=\"margin: 0; font-size: 32px; font-weight: 700; letter-spacing: -1px; line-height: 48px;\">
                Welcome to Procure!</h1>
            </td>
          </tr>
        </table>
        <!--[if (gte mso 9)|(IE)]>
        </td>
        </tr>
        </table>
        <![endif]-->
      </td>
    </tr>
    <!-- end hero -->
    <!-- start copy block -->

    <tr>
      <td align=\"center\" bgcolor=\"#e9ecef\">
        <!--[if (gte mso 9)|(IE)]>
        <table align=\"center\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"600\">
        <tr>
        <td align=\"center\" valign=\"top\" width=\"600\">
        <![endif]-->
        <table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\"
          style=\"max-width: 600px;\">
          <!-- start copy -->
          <tr>
            <td align=\"left\" bgcolor=\"#ffffff\"
              style=\"padding: 24px; font-family: 'Source Sans Pro', Helvetica, Arial, sans-serif; font-size: 16px; line-height: 24px;\">
              <p style=\"margin: 0;\">Hi there,</p>
              <p style=\"margin: 0;\">Welcome to Procure! We're thrilled to have you on board. First, you need to confirm your account. Just press the button below.</p>
            </td>
          </tr>
          <!-- end copy -->
          <!-- start button -->
          <tr>
            <td align=\"left\" bgcolor=\"#ffffff\">
              <table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">
                <tr>
                  <td align=\"center\" bgcolor=\"#ffffff\" style=\"padding: 12px;\">
                    <table border=\"0\" cellpadding=\"0\" cellspacing=\"0\">
                      <tr>
                        <td align=\"center\" bgcolor=\"#1a82e2\" style=\"border-radius: 6px;\">
                          <a href=\"" . $password_reset_link . "\" target=\"_blank\" style=\"display: inline-block; padding: 16px 36px; font-family: 'Source Sans Pro', Helvetica, Arial, sans-serif; font-size: 16px; color: #ffffff; text-decoration: none; border-radius: 6px;\">
                            Confirm Account
                          </a>
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- end button -->
          <!-- start copy -->
          <tr>
            <td align=\"left\" bgcolor=\"#ffffff\"
              style=\"padding: 24px; font-family: 'Source Sans Pro', Helvetica, Arial, sans-serif; font-size: 16px; line-height: 24px;\">
              <p style=\"margin: 0;\">If that doesn't work, copy and paste the following link in your browser:</p>
              <p style=\"margin: 0;\"><a href=\"" . $password_reset_link . "\" target=\"_blank\">" . $password_reset_link . "</a></p>
            </td>
          </tr>
          <!-- end copy -->
          <!-- start copy -->
          <tr>
            <td align=\"left\" bgcolor=\"#ffffff\"
              style=\"padding: 24px; font-family: 'Source Sans Pro', Helvetica, Arial, sans-serif; font-size: 16px; line-height: 24px;\">
              <p style=\"margin: 0;\">If you have any questions, just reply to this email—we're always happy to help out.</p>
              <p style=\"margin: 0;\">Cheers,<br>Procure Team</p>
            </td>
          </tr>
          <!-- end copy -->
          <!-- start copy -->

          <!-- end copy -->
          <!-- start copy -->

          <!-- end copy -->
        </table>
        <!--[if (gte mso 9)|(IE)]>
        </td>
        </tr>
        </table>
        <![endif]-->
      </td>
    </tr>

    <!-- end copy block -->
    <!-- start footer -->
    
    <!-- end footer -->
  </table>
  <!-- end body -->

</body>

</html>";

  sendEmail($to_email, $message, $subject);
}

function switchToCurrentDatabaseConnection()
{
  setAdminConnection();

  $user = DB::table("users")->where("email", "=", auth()->user()->email)->first();

  setTenantConnection($user->current_database);
}
function sendForgotPasswordEmail($to_email, $subject)
{
  Artisan::call('log:clear');
  $password_reset_link = url("/") . "/resetPassword/" . encrypt($to_email) . "/" . encrypt(\Carbon\Carbon::now());
  info($password_reset_link);
  $message = "<!DOCTYPE html>
<html>
<head>

  <meta charset=\"utf-8\">
  <meta http-equiv=\"x-ua-compatible\" content=\"ie=edge\">
  <title>Password Reset</title>
  <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
  <style type=\"text/css\">
  /**
   * Google webfonts. Recommended to include the .woff version for cross-client compatibility.
   */
  @media screen {
    @font-face {
      font-family: 'Source Sans Pro';
      font-style: normal;
      font-weight: 400;
      src: local('Source Sans Pro Regular'), local('SourceSansPro-Regular'), url(https://fonts.gstatic.com/s/sourcesanspro/v10/ODelI1aHBYDBqgeIAH2zlBM0YzuT7MdOe03otPbuUS0.woff) format('woff');
    }
    @font-face {
      font-family: 'Source Sans Pro';
      font-style: normal;
      font-weight: 700;
      src: local('Source Sans Pro Bold'), local('SourceSansPro-Bold'), url(https://fonts.gstatic.com/s/sourcesanspro/v10/toadOcfmlt9b38dHJxOBGFkQc6VGVFSmCnC_l7QZG60.woff) format('woff');
    }
  }
  /**
   * Avoid browser level font resizing.
   * 1. Windows Mobile
   * 2. iOS / OSX
   */
  body,
  table,
  td,
  a {
    -ms-text-size-adjust: 100%; /* 1 */
    -webkit-text-size-adjust: 100%; /* 2 */
  }
  /**
   * Remove extra space added to tables and cells in Outlook.
   */
  table,
  td {
    mso-table-rspace: 0pt;
    mso-table-lspace: 0pt;
  }
  /**
   * Better fluid images in Internet Explorer.
   */
  img {
    -ms-interpolation-mode: bicubic;
  }
  /**
   * Remove blue links for iOS devices.
   */
  a[x-apple-data-detectors] {
    font-family: inherit !important;
    font-size: inherit !important;
    font-weight: inherit !important;
    line-height: inherit !important;
    color: inherit !important;
    text-decoration: none !important;
  }
  /**
   * Fix centering issues in Android 4.4.
   */
  div[style*=\"margin: 16px 0;\"] {
    margin: 0 !important;
  }
  body {
    width: 100% !important;
    height: 100% !important;
    padding: 0 !important;
    margin: 0 !important;
  }
  /**
   * Collapse table borders to avoid space between cells.
   */
  table {
    border-collapse: collapse !important;
  }
  a {
    color: #1a82e2;
  }
  img {
    height: auto;
    line-height: 100%;
    text-decoration: none;
    border: 0;
    outline: none;
  }
  </style>

</head>
<body style=\"background-color: #e9ecef;\">

  <!-- start preheader -->
  <div class=\"preheader\" style=\"display: none; max-width: 0; max-height: 0; overflow: hidden; font-size: 1px; line-height: 1px; color: #fff; opacity: 0;\">
    Click the button below to reset your customer account password.
  </div>
  <!-- end preheader -->

  <!-- start body -->
  <table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">
    <!-- start logo -->
    <tr>
      <td align=\"center\" bgcolor=\"#e9ecef\">
        <!--[if (gte mso 9)|(IE)]>
        <table align=\"center\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"600\">
        <tr>
        <td align=\"center\" valign=\"top\" width=\"600\">
        <![endif]-->
        <table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" style=\"max-width: 600px;\">
          <tr>
            <td align=\"center\" valign=\"top\" style=\"padding: 36px 24px;\">
              <a href=\"" . url("/") . "\" target=\"_blank\" style=\"display: inline-block;\">
                <img src=\"" . url("/") . "/images/procure_logo.png\" alt=\"Logo\" border=\"0\" width=\"200\" style=\"display: block; width: 200px; max-width: 200px; min-width: 200px;\">
              </a>
            </td>
          </tr>
        </table>
        <!--[if (gte mso 9)|(IE)]>
        </td>
        </tr>
        </table>
        <![endif]-->
      </td>
    </tr>
    <!-- end logo -->

    <!-- start hero -->
    <tr>
      <td align=\"center\" bgcolor=\"#e9ecef\">
        <!--[if (gte mso 9)|(IE)]>
        <table align=\"center\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"600\">
        <tr>
        <td align=\"center\" valign=\"top\" width=\"600\">
        <![endif]-->
        <table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" style=\"max-width: 600px;\">
          <tr>
            <td align=\"left\" bgcolor=\"#ffffff\" style=\"padding: 36px 24px 0; font-family: 'Source Sans Pro', Helvetica, Arial, sans-serif; border-top: 3px solid #d4dadf;\">
              <h1 style=\"margin: 0; font-size: 32px; font-weight: 700; letter-spacing: -1px; line-height: 48px;\">Reset Your Password</h1>
            </td>
          </tr>
        </table>
        <!--[if (gte mso 9)|(IE)]>
        </td>
        </tr>
        </table>
        <![endif]-->
      </td>
    </tr>
    <!-- end hero -->

    <!-- start copy block -->
    <tr>
      <td align=\"center\" bgcolor=\"#e9ecef\">
        <!--[if (gte mso 9)|(IE)]>
        <table align=\"center\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"600\">
        <tr>
        <td align=\"center\" valign=\"top\" width=\"600\">
        <![endif]-->
        <table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" style=\"max-width: 600px;\">

          <!-- start copy -->
          <tr>
            <td align=\"left\" bgcolor=\"#ffffff\" style=\"padding: 24px; font-family: 'Source Sans Pro', Helvetica, Arial, sans-serif; font-size: 16px; line-height: 24px;\">
              <p style=\"margin: 0;\">Click the button below to reset your customer account password. If you didn't request a new password, you can safely delete this email.</p>
            </td>
          </tr>
          <!-- end copy -->

          <!-- start button -->
          <tr>
            <td align=\"left\" bgcolor=\"#ffffff\">
              <table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\">
                <tr>
                  <td align=\"center\" bgcolor=\"#ffffff\" style=\"padding: 12px;\">
                    <table border=\"0\" cellpadding=\"0\" cellspacing=\"0\">
                      <tr>
                        <td align=\"center\" bgcolor=\"#1a82e2\" style=\"border-radius: 6px;\">
                          <a href=\"" . $password_reset_link . "\" target=\"_blank\" style=\"display: inline-block; padding: 16px 36px; font-family: 'Source Sans Pro', Helvetica, Arial, sans-serif; font-size: 16px; color: #ffffff; text-decoration: none; border-radius: 6px;\">Reset Password</a>
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
          <!-- end button -->

         
          

        </table>
        <!--[if (gte mso 9)|(IE)]>
        </td>
        </tr>
        </table>
        <![endif]-->
      </td>
    </tr>
    <!-- end copy block -->

  </table>
  <!-- end body -->

</body>
</html>";

  sendEmail($to_email, $message, $subject);
}

function restorePurchaseOrder($purchase_order)
{
  $client = new \GuzzleHttp\Client();

  try {

    $client->request('POST', 'https://app.procure.ke/api/recoverPo', [
      'json' => $purchase_order
    ]);

    return returnSuccess();
  } catch (\GuzzleHttp\Exception\GuzzleException $e) {
    return returnFailure($e->getMessage());
  }
}
