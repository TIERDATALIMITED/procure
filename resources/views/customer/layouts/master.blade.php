<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Procure.KE</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="/web/css/bootstrap.min.css">
    <link rel="stylesheet" href="/web/css/et-line-icons.css"/>
    <link rel="stylesheet" href="/web/css/font-awesome.min.css"/>
    <link rel="stylesheet" href="/web/css/iconmonstr-iconic-font.min.css"/>
    <link rel="stylesheet" href="/web/css/lity.min.css"/>
    <link rel="stylesheet" href="/web/css/animate.css"/>
    <link rel="stylesheet" href="/web/css/owl.carousel.min.css"/>
    <link rel="stylesheet" href="/web/css/owl.theme.default.min.css"/>
    <link rel="stylesheet" href="/web/css/main.css">
    <link rel="stylesheet" href="/web/css/responsive.css">
    <link href="https://fonts.googleapis.com/css?family=Fira+Sans:100,200,300,400,500,600,700,800%7cPoppins:100,200,300,400,500,600,700,800" rel="stylesheet">

    <link rel="apple-touch-icon" sizes="57x57" href="/favicon/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="/favicon/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="/favicon/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="/favicon/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="/favicon/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="/favicon/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="/favicon/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="/favicon/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/favicon/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192"  href="/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="/favicon/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon/favicon-16x16.png">

    <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">

    <link rel="manifest" href="/favicon/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="/favicon/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">

    <style type="text/css">
        .working-process ul li {
            position: relative;
            display: block;
            float: left;
            width: 270px;
            text-align: center;
            margin-right: 30px;
            margin-bottom: 40px;
        }
        .working-process ul li.martop50{
            margin-top: 50px;
        }
        .working-process ul li.arrow:before {
            position: absolute;
            top: 38px;
            right: -68px;
            width: 109px;
            height: 44px;
            background: url(/web/images/arrow-bottom.png);
            background-repeat: no-repeat;
            content: "";
        }
        .working-process ul li.arrow.top:before {
            position: absolute;
            top: -12px;
            right: -68px;
            width: 109px;
            height: 44px;
            background: url(/web/images/arrow-top.png);
            background-repeat: no-repeat;
            content: "";
        }
        .working-process ul li:last-child{
            margin-right: 0;
        }
        .working-process ul li .single-item{}
        .working-process ul li .single-item .icon-holder {
            position: relative;
            display: block;
            width: 80px;
            height: 80px;
            margin: 0 auto;
            border-radius: 50%;
            padding: 24px 0 15px;
            border: 1px solid #f3f3f3;
            transition: all 0.3s ease-in-out 0s;
        }
        .working-process ul li:hover .single-item .icon-holder{
            background: #fec144;
            border-color: #fec144;
        }
        .working-process ul li .single-item .icon-holder span:before{
            color: #222222;
            font-size: 30px;
            line-height: 30px;
        }
        .working-process ul li .single-item .icon-holder .count-box {
            position: absolute;
            top: -1px;
            left: -11px;
            width: 30px;
            height: 30px;
            border: 1px solid #f5f5f4;
            background: #f5f5f4;
            border-radius: 50%;
            transition: all 0.7s ease-in-out 0s;
        }
        .working-process ul li:hover .single-item .icon-holder .count-box{
            background: #ffffff;
        }
        .working-process ul li .single-item .icon-holder .count-box h4 {
            color: #222222;
            font-size: 16px;
            font-weight: 400;
            line-height: 30px;
        }
        .working-process ul li .single-item .text-holder {
            position: relative;
            display: block;
            margin-top: 40px;
            border: 1px solid #f2f2f2;
            padding: 45px 15px 43px;
            border-radius: 4px;
            -webkit-box-shadow: 0px 2px 8px 0px rgba(242,242,242,1);
            -moz-box-shadow: 0px 2px 8px 0px rgba(242,242,242,1);
            box-shadow: 0px 2px 8px 0px rgba(242,242,242,1);
        }
        .working-process ul li .single-item .text-holder h3{
            color: #222222;
            font-size: 18px;
            margin: 0 0 1px;
        }
        .working-process ul li .single-item .text-holder span{
            color: #fec144;
            font-size: 15px;
        }
        .working-process ul li .single-item .text-holder p{
            margin: 13px 0 0;
        }
    </style>


</head>

<body  >

@include('customer.layouts.header')
@yield('content')



@include('customer.layouts.footer')