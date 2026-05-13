@extends('layouts.master')

@section('content')


        <div class="container-fluid" id="inventory">
            <div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Low Stock Inventory Items</h3>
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

                            <div class="p-20">
                                <div class="row" style="margin-top: 10px;">

                                    <div class="col-md-12" >
                                        <a style="margin-right:20px;" href="/addInventoryItem" class="btn waves-effect waves-light  btn-danger pull-right"><i class="fa fa-plus-circle"></i> Add New Item</a> &nbsp;&nbsp;
                                        {{--<a style="margin-right:20px;" href="/exportInventoryItems" class="btn waves-effect waves-light  btn-success pull-right"><i class="fa fa-copy"></i> Export Data</a> &nbsp;&nbsp;--}}
                                    </div>
                                </div>

                                <div class="card-body">

                                    <div class="table-responsive" id="inventory_items">
                                        <low_inventory_items></low_inventory_items>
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