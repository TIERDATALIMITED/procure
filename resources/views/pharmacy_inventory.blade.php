@extends('layouts.master')

@section('content')

        <div class="container-fluid" id="inventory">
            <div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Pharmacy Inventory</h3>
                </div>

            </div>

            <div class="row">

                <div class="col-md-12">


                    <div class="card ">
                        <div class="card-body">
                            @include('layouts.errors')

                            @if( $flash = session("message"))
                                <div class="alert alert-success alert-dismissible">
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    {{ $flash }}
                                </div>
                            @endif



                            <ul class="nav nav-tabs customtab" role="tablist">
                                <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#inventory_items" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Inventory items</span></a> </li>
                                <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#issued_items" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Issued Items</span></a> </li>
                            </ul>
                            <!-- Tab panes -->
                            <div class="tab-content">
                                <div class="tab-pane active" id="inventory_items" role="tabpanel">
                                    <div class="p-20">
                                        <div class="row" style="margin-top: 10px;">

                                            <div class="col-md-12" >
                                                <a style="margin-right:20px;" href="/addPharmacyItem" class="btn waves-effect waves-light  btn-danger pull-right btn-sm"><i class="fa fa-plus-circle"></i> Add New Item</a> &nbsp;&nbsp; <a style="margin-right:20px;" href="/importDataPharmacyInventory" class="btn btn-sm waves-effect waves-light  btn-info pull-right"><i class="fa fa-download"></i> Import Data</a> &nbsp;&nbsp;
                                            </div>
                                        </div>
                                        <div class="card-body">

                                            <div class="table-responsive">

                                                <pharmacy_inventory_items></pharmacy_inventory_items>


                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane  p-20" id="issued_items" role="tabpanel">

                                    <div class="card-body">

                                        <div class="table-responsive">

                                            <pharmacy_items_issued></pharmacy_items_issued>


                                        </div>
                                    </div>

                                </div>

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