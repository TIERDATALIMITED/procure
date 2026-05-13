@extends('layouts.master')

@section('content')


    <div class="container" style="margin-top: 40px;">
        <div class="row">
            <div class="col-md-4">
                <div class="text-center" >
                    <div  style="background-color: #fff;padding:20px;height: 230px;width: 230px;text-decoration: underline;box-shadow: -1px 2px 5px 0px rgba(118,115,115,0.75);-webkit-box-shadow: -1px 2px 5px 0px rgba(118,115,115,0.75);-moz-box-shadow: -1px 2px 5px 0px rgba(118,115,115,0.75);">
                        <a style="cursor: pointer;"  href="/reports/inventoryTransaction" class="thumbnail">
                            <img style="width: 130px;height:130px;"  class="img" src="/images/inventory_items.png" />
                            <h4 style="margin-top:20px;color: blue;">Inventory Transaction Reports</h4>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center">
                    <div style="background-color: #fff;padding:20px;height: 230px;width: 230px;text-decoration: underline;box-shadow: -1px 2px 5px 0px rgba(118,115,115,0.75);-webkit-box-shadow: -1px 2px 5px 0px rgba(118,115,115,0.75);-moz-box-shadow: -1px 2px 5px 0px rgba(118,115,115,0.75);">
                        <a style="cursor: pointer;"  href="/reports/departmentRequest" class="thumbnail">
                            <img style="width: 130px;height:130px;" class="img" src="/images/department_items.png" />

                            <h4 style="margin-top:20px;color: blue;">Department Request Reports</h4>
                        </a>
                    </div>


                </div>
            </div>
            <div class="col-md-4">
            </div>
        </div>
    </div>

@endsection