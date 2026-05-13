@extends('layouts.master')

@section('content')

        <div class="container-fluid" id="warehouse">
            <div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">System Settings</h3>
                </div>


            </div>

            <div class="col-lg-12">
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
                            <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#company_settings" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Company Details</span></a> </li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#currency_settings" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Currency </span></a> </li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#budget_settings" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Budget </span></a> </li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#purchase_order_settings" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Purchase Order </span></a> </li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#supplier_settings" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Supplier </span></a> </li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#pdf_settings" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">PDF </span></a> </li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#all_ware_houses" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Warehouses </span></a> </li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#inventory_groups" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Inventory </span></a> </li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#approval_workflows" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Approval Workflows </span></a> </li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#documents" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down"> Document templates </span></a> </li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#roles" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down"> Roles </span></a> </li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#audit_logs" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down"> Audit Logs </span></a> </li>
                        </ul>
                        <!-- Tab panes -->
                        <div class="tab-content">
                            <div class="tab-pane active" id="company_settings" role="tabpanel">
                                <div class="p-20">
                                    <company_settings></company_settings>
                                </div>
                            </div>
                            <div class="tab-pane" id="supplier_settings" role="tabpanel">

                                    <supplier_settings></supplier_settings>

                                <div id="supplier_custom_fields">
                                    <supplier_custom_fields></supplier_custom_fields>
                                </div>

                                <div id="supplier_evaluations">
                                    <supplier_evaluations></supplier_evaluations>
                                </div>
                                <div id="rfq_custom_fields">
                                    <rfq_custom_fields></rfq_custom_fields>
                                </div>

                            </div>
                            <div class="tab-pane p-20" id="audit_logs" role="tabpanel">
                                <audit_logs></audit_logs>
                            </div>
                            <div class="tab-pane p-20" id="currency_settings" role="tabpanel">
                                <currency_settings></currency_settings>
                            </div>
                            <div class="tab-pane p-20" id="budget_settings" role="tabpanel">
                                <budget_settings></budget_settings>
                            </div>
                            <div class="tab-pane p-20" id="purchase_order_settings">
                                <purchase_order_settings></purchase_order_settings>

                                <br/>
                                <br/>

                                <div id="purchase_order_custom_fields">
                                    <purchase_order_custom_fields></purchase_order_custom_fields>
                                </div>

                                <br/>
                                <br/>
                                <div id="purchase_request_custom_fields">
                                    <purchase_request_custom_fields></purchase_request_custom_fields>
                                </div>
                            </div>
                            <div class="tab-pane p-20" id="roles">
                                <roles></roles>
                            </div>
                            <div class="tab-pane p-20" id="pdf_settings">
                                <pdf_settings></pdf_settings>
                            </div>
                            <div class="tab-pane p-20" id="all_ware_houses">
                                <all_ware_houses></all_ware_houses>
                            </div>
                            <div class="tab-pane p-20" id="inventory_groups">


                                <all_inventory_groups></all_inventory_groups>

                                <div id="uoms">
                                    <uoms></uoms>
                                </div>

                                <div id="categories">
                                    <categories></categories>
                                </div>
                                <div id="brands">
                                    <brands></brands>
                                </div>
                            </div>
                            <div class="tab-pane p-20" id="approval_workflows">
                                <div class="row mt-5">
                                    <div class="col-md-4">
                                        <a href="/approvalWorkflow/Purchase_requests">
                                            <div class="card card-icon-bg card-icon-bg-primary o-hidden mb-4">
                                                <div class="card-body text-center"><i class="i-Checkout-Basket"></i>
                                                    <div class="content">
                                                        <p class="text-primary text-18 line-height-1 mb-2">Purchase Requests</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-md-4">
                                        <a href="/approvalWorkflow/Quotations_approval">
                                            <div class="card card-icon-bg card-icon-bg-primary o-hidden mb-4">
                                                <div class="card-body text-center"><i class="i-Checkout-Basket"></i>
                                                    <div class="content">
                                                        <p class="text-primary text-18 line-height-1 mb-2">Quotation Approval</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>

                                    </div>
                                    <div class="col-md-4">
                                        <a href="/approvalWorkflow/Purchase_orders">
                                            <div class="card card-icon-bg card-icon-bg-primary o-hidden mb-4">
                                                <div class="card-body text-center"><i class="i-Checkout-Basket"></i>
                                                    <div class="content">
                                                        <p class="text-primary text-18 line-height-1 mb-2">Purchase Orders</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="col-md-4">
                                        <a href="/approvalWorkflow/Sales_orders">
                                            <div class="card card-icon-bg card-icon-bg-primary o-hidden mb-4">
                                                <div class="card-body text-center"><i class="i-Checkout-Basket"></i>
                                                    <div class="content">
                                                        <p class="text-primary text-18 line-height-1 mb-2">Sales Orders</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="col-md-4">
                                        <a href="/approvalWorkflow/Stock_transfers">
                                            <div class="card card-icon-bg card-icon-bg-primary o-hidden mb-4">
                                                <div class="card-body text-center"><i class="i-Checkout-Basket"></i>
                                                    <div class="content">
                                                        <p class="text-primary text-18 line-height-1 mb-2">Stock Transfers</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>

                                    </div>


                                    <div class="col-md-4">
                                        <a href="/approvalWorkflow/Inventory_requests">
                                            <div class="card card-icon-bg card-icon-bg-primary o-hidden mb-4">
                                                <div class="card-body text-center"><i class="i-Checkout-Basket"></i>
                                                    <div class="content">
                                                        <p class="text-primary text-18 line-height-1 mb-2">Inventory Requests</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>

                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane p-20" id="documents">
                                <documents></documents>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

@endsection