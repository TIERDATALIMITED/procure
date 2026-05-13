@extends('layouts.master')

@section('content')





        <div class="container-fluid" id="purchase_orders1">
            <div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">PURCHASE ORDERS</h3>
                </div>


            </div>
            <div class="row">

                <div class="col-lg-12 col-md-12">
                    <div class="card">
                        @if( $flash = session("message"))
                            <div class="alert alert-success alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                {{ $flash }}
                            </div>
                        @endif

                        <div class="card-body">

                            <div class="table-responsive">

                                <?php
                                if(in_array("Inventory", $modules)){
                                ?>
                                    <all_purchase_orders_irf></all_purchase_orders_irf>
                                <?php
                                }
                                else{

                                ?>
                                    <all_purchase_orders></all_purchase_orders>
                                <?php
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
  {{--  @else
        <div class="alert alert-danger">
            <i class="fa fa-exclamation"></i> You have no permissions for this view. Contact system administrator.
        </div>
    @endcan--}}

@endsection