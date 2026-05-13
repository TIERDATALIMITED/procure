@extends('layouts.master')

@section('content')
    <div class="container-fluid" id="internal_requisition">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h3 class="text-themecolor">Add purchase request</h3>
            </div>


        </div>

        <div class="col-lg-12">
            <div class="card ">
                <div class="card-header bg-info">
                    <h4 class="m-b-0 text-white">Request Details</h4>
                </div>
                <div class="card-body">
                    @include('layouts.errors')
                    <create_irf></create_irf>
                </div>
            </div>
        </div>
    </div>

@endsection