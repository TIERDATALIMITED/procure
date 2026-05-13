@extends('layouts.master')

@section('content')

    <div class="container-fluid" id="purchase_order_details">

        @if( $flash = session("message"))
            <div class="alert {{ session("alert-class") }} alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                {{ $flash }}
            </div>
        @endif

            <?php
            if(in_array("Inventory", $modules)){
            ?>
            <edit_po_irf></edit_po_irf>
            <?php
            }
            else{

            ?>
            <edit_po></edit_po>
            <?php
            }
            ?>

    </div>
@endsection