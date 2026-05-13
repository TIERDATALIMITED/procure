
@extends('layouts.master')

@section('content')

    <div class="container-fluid" id="rfqs">
        <div class="row page-titles mb-5">
            <div class="col-md-12 align-self-center">
                <h3 class="text-themecolor">{{ $prequalification_name }}</h3>
            </div>


        </div>
        <div class="row">

            <div class="col-lg-12 col-md-12">
                <div class="card">
                    <div class="card-body">

                        <div class="table-responsive">
                            <supplier_prequalification_submission></supplier_prequalification_submission>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection