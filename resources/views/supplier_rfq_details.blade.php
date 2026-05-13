@extends('layouts.master')

@section('content')



        <div class="container-fluid" id="rfqs">
            <div class="row page-titles mb-12">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Request For Quotations - {{ $rfq_name }}</h3>
                </div>


            </div>
            <div class="row">

                <div class="col-lg-12 col-md-12">
                    <div class="card">
                        <div class="card-body">

                            <div class="table-responsive">
                                <supplier_rfq_details></supplier_rfq_details>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


@endsection