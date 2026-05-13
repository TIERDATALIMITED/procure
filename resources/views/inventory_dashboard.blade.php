@extends('layouts.master')

@section('content')

    {{--<div class="container-fluid">
            <div class="row">
                <div class="col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex no-block">
                                    <div class="m-r-20 align-self-center"><span class="lstick m-r-20"></span><img src="/images/icon/expense.png" alt="Income" /></div>
                                    <div class="align-self-center">
                                        <h6 class="text-muted m-t-10 m-b-0">Total Purchase Value</h6>
                                        <h2 class="m-t-0">0</h2></div>
                                </div>
                            </div>
                        </div>
                </div>
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex no-block">
                                <div class="m-r-20 align-self-center"><span class="lstick m-r-20"></span><img src="/images/icon/assets.png" alt="Income" /></div>
                                <div class="align-self-center">
                                    <h6 class="text-muted m-t-10 m-b-0">Total Unique Items</h6>
                                    <h2 class="m-t-0">0</h2></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex no-block">
                                <div class="m-r-20 align-self-center"><span class="lstick m-r-20"></span><img src="/images/icon/staff.png" alt="Income" /></div>
                                <div class="align-self-center">
                                    <h6 class="text-muted m-t-10 m-b-0">Total Quantity items</h6>
                                    <h2 class="m-t-0">0</h2></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

    </div>--}}

    <div class="container" style="margin-top: 40px;">
        <div class="row">
            <div class="col-md-4">
                <div class="text-center" >
                    <div  style="background-color: #fff;padding:20px;height: 230px;width: 230px;text-decoration: underline;box-shadow: -1px 2px 5px 0px rgba(118,115,115,0.75);-webkit-box-shadow: -1px 2px 5px 0px rgba(118,115,115,0.75);-moz-box-shadow: -1px 2px 5px 0px rgba(118,115,115,0.75);">
                        <a style="cursor: pointer;"  href="/inventory" class="thumbnail">
                            <img style="width: 130px;height:130px;"  class="img" src="/images/inventory_items.png" />
                            <h4 style="margin-top:20px;color: blue;">Inventory Items</h4>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center">
                    <div style="background-color: #fff;padding:20px;height: 230px;width: 230px;text-decoration: underline;box-shadow: -1px 2px 5px 0px rgba(118,115,115,0.75);-webkit-box-shadow: -1px 2px 5px 0px rgba(118,115,115,0.75);-moz-box-shadow: -1px 2px 5px 0px rgba(118,115,115,0.75);">
                        <a style="cursor: pointer;"  href="/inventory_requests" class="thumbnail">
                            <img style="width: 130px;height:130px;" class="img" src="/images/department_items.png" />

                            <h4 style="margin-top:20px;color: blue;">Department Requests</h4>
                        </a>
                    </div>


                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center">
                    <div style="background-color: #fff;padding:20px;height: 230px;width: 230px;text-decoration: underline;box-shadow: -1px 2px 5px 0px rgba(118,115,115,0.75);-webkit-box-shadow: -1px 2px 5px 0px rgba(118,115,115,0.75);-moz-box-shadow: -1px 2px 5px 0px rgba(118,115,115,0.75);">
                        <a style="cursor: pointer;"  href="/low_inventory_items" class="thumbnail">
                            <img style="width: 130px;height:130px;" class="img" src="/images/low_inventory_items.png" />
                            <h4 style="margin-top:20px;color: blue;">Low Inventory Items</h4>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>


@endsection