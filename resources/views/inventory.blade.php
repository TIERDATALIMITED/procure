@extends('layouts.master')

@section('content')


        <div class="container-fluid" >

            <div class="row ">

                <div class="col-md-12">
                    <div class="card " style="padding: 20px;">

                        <ul class="nav nav-pills " role="tablist">

                            <li class="nav-item"> <a style="font-weight: 700;font-size:1.2em;" class="nav-link active" data-toggle="tab" href="#sales_order_approval" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Sales Orders</span></a> </li>
                            <li class="nav-item"> <a style="font-weight: 700;font-size:1.2em;" class="nav-link" data-toggle="tab" href="#stock_transfer" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Stock Transfer</span></a> </li>
                            <li class="nav-item"> <a style="font-weight: 700;font-size:1.2em;" class="nav-link" data-toggle="tab" href="#inventory" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Inventory items</span></a> </li>
                            <li class="nav-item"> <a style="font-weight: 700;font-size:1.2em;" class="nav-link" data-toggle="tab"  href="#customers" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Customers</span></a> </li>
                            <li class="nav-item"> <a style="font-weight: 700;font-size:1.2em;" class="nav-link" data-toggle="tab"  href="#stations" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Stations</span></a> </li>
                            <li class="nav-item"> <a style="font-weight: 700;font-size:1.2em;"   class="nav-link" data-toggle="tab" href="#internal_requisition" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Loading Orders</span></a> </li>
                            <li class="nav-item"> <a style="font-weight: 700;font-size:1.2em;" class="nav-link" data-toggle="tab"  href="#inventory_reports" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Reports</span></a> </li>
                        </ul>
                        <!-- Tab panes -->
                        <div class="tab-content">
                            <div class="tab-pane active" id="sales_order_approval" role="tabpanel">
                                <div class="p-20">
                                    <sales_orders></sales_orders>
                                </div>
                            </div>
                            <div class="tab-pane" id="stock_transfer" role="tabpanel">
                                <div class="p-20">
                                    <stock_transfer></stock_transfer>
                                </div>
                            </div>
                            <div class="tab-pane" id="inventory" role="tabpanel">
                                <div class="p-20">
                                    <inventory_items></inventory_items>
                                </div>
                            </div>
                            <div class="tab-pane" id="customers" role="tabpanel">
                                <div class="p-20">
                                    <customers></customers>
                                </div>
                            </div>
                            <div class="tab-pane" id="stations" role="tabpanel">
                                <div class="p-20">
                                    <stations></stations>
                                </div>
                            </div>
                            <div class="tab-pane" id="internal_requisition" role="tabpanel">
                                <div class="p-20">
                                    <items_request></items_request>
                                </div>
                            </div>
                            <div class="tab-pane" id="inventory_reports" role="tabpanel">
                                <div class="p-20">
                                    <inventory_reports></inventory_reports>
                                </div>
                            </div>

                        </div>




                    </div>
                </div>
            </div>
        </div>
   {{-- @else
        <div class="alert alert-danger">
            <i class="fa fa-exclamation"></i> You have no permissions for this view. Contact system administrator.
        </div>
    @endcan--}}

@endsection