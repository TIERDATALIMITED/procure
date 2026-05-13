@extends('layouts.master')

@section('content')
    <div class="container-fluid" >
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">

            </div>

        </div>
        <div class="row">
                <div class="col-lg-12 col-md-12">
                    <div class="card" id="warehouse_requests">

                        <ul class="nav nav-pills " role="tablist">

                            <li class="nav-item"> <a style="font-weight: 700;font-size:1.2em;" class="nav-link active" data-toggle="tab" href="#inventory" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Inventory items</span></a> </li>
                            <li class="nav-item"> <a style="font-weight: 700;font-size:1.2em;" class="nav-link" data-toggle="tab"   href="#customers" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Customers</span></a> </li>
                            <li class="nav-item"> <a style="font-weight: 700;font-size:1.2em;"   class="nav-link" data-toggle="tab" href="#internal_requisition" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Inventory Requests</span></a> </li>
                            <li class="nav-item"> <a style="font-weight: 700;font-size:1.2em;" class="nav-link" data-toggle="tab"  href="#inventory_reports" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Reports</span></a> </li>
                        </ul>
                        <!-- Tab panes -->
                        <div class="tab-content">
                            <div class="tab-pane active" id="inventory" role="tabpanel">
                                <div class="p-20">
                                    <inventory_items></inventory_items>
                                </div>
                            </div>

                            <div class="tab-pane" id="customers" role="tabpanel">
                                <div class="p-20">
                                    <customers></customers>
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

@endsection