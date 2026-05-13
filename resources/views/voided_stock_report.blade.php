@extends('layouts.master')

@section('content')


        <div class="container-fluid" id="voided_stock_report">

            <div class="row">

                <div class="col-lg-12 col-md-12">
                    <div class="card">

                            <div class="p-20">


                                <div class="card-body">

                                    <div class="table-responsive" id="inventory_items">
                                        <voided_stock_report></voided_stock_report>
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