@extends('layouts.master')

@section('content')

    <div class="container-fluid" id="sales_order_details">

        @if( $flash = session("message"))
            <div class="alert {{ session("alert-class") }} alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                {{ $flash }}
            </div>
        @endif

            <?php
            if(in_array("Inventory", $modules)){
            ?>
                <sales_order_details :sales_order="{{ json_encode($salesOrderData) }}"></sales_order_details>
            <?php
            }
            else{

            ?>
                <sales_order_details :sales_order="{{ json_encode($salesOrderData) }}"></sales_order_details>
            <?php
            }
            ?>


    </div>
@endsection