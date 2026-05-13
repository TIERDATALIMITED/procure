@extends('layouts.master')

@section('content')


        <div class="container-fluid" id="sales_order_approval">
            <div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">SALES ORDERS</h3>
                </div>


            </div>
            <div class="row">

                <div class="col-lg-12 col-md-12">
                    <div class="card">


                        <div class="card-body">

                            <div class="table-responsive">

                                <sales_orders></sales_orders>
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