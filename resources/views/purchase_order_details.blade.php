@extends('layouts.master')

@section('content')

    <div class="container-fluid" id="purchase_order_detail">

        @if( $flash = session("message"))
            <div class="alert {{ session("alert-class") }} alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                {{ $flash }}
            </div>
        @endif

            <?php
            if(in_array("Inventory", $modules)){
            ?>
                <purchase_order_details_irf></purchase_order_details_irf>
            <?php
            }
            else{

            ?>
                <purchase_order_detail></purchase_order_detail>
            <?php
            }
            ?>


    </div>
@endsection