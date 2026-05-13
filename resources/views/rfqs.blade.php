@extends('layouts.master')

@section('content')



        <div class="container-fluid" id="rfqs">
            <div class="row page-titles mb-5">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Request For Quotations</h3>
                </div>
                <div class="col-md-7">
                    <a class="btn btn-danger float-right btn-lg" href="/newRFQ"> <i class="i-Add"></i> Add new</a>
                </div>

            </div>
            <div class="row">

                <div class="col-lg-12 col-md-12">
                    <div class="card">
                        <div class="card-body">

                            <div class="table-responsive">
                                <rfqs></rfqs>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


@endsection