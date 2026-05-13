@extends('layouts.master')

@section('content')

    <div class="container-fluid" id="stock_transfer_details">

        @if( $flash = session("message"))
            <div class="alert {{ session("alert-class") }} alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                {{ $flash }}
            </div>
        @endif

            <?php
            if(in_array("Inventory", $modules)){
            ?>
                <stock_transfer_details :stock_transfer="{{ json_encode($stockTransferData) }}"></stock_transfer_details>
            <?php
            }
            else{

            ?>
                <stock_transfer_details :stock_transfer="{{ json_encode($stockTransferData) }}"></stock_transfer_details>
            <?php
            }
            ?>


    </div>
@endsection