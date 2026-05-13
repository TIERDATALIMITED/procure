
    <!DOCTYPE html>

    <html lang="en">

    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <link href="/css/pdf.css" rel="stylesheet" media="screen" />

        <style>
            body {
                margin: 3mm 3mm 3mm 3mm;
            }

            body {
                padding: 10px;
                font-family: Arial, sans-serif;
                line-height: 21px;
                color: #000;
                font-size: 12px;
            }

            table tr td,table tr th {
                font-family: "Helvetica", sans-serif;
                padding: 4px;
                font-size:10px;
            }


            <?php
                    if($purchase_order_arr["po_details"]->status == "pending"){
                ?>
                    div.invoiceWrapper{

                        background-image: url("/pending_bg.png");
                        background-repeat: no-repeat;
                        background-position: center;
                        background-size:auto;
                        z-index: 10000;

                    }
            <?php
            }
            ?>

        </style>
</head>
<body>

    <div class="invoiceWrapper" id="invoiceWrapper">
        <?php
            echo $page_content;
        ?>
    </div>
</body>
</html>


