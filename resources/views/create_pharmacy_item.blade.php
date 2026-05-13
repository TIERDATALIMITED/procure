@extends('layouts.master')

@section('content')
    <div class="container-fluid" id="inventory">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h3 class="text-themecolor">Add New Pharmacy Item</h3>
            </div>

        </div>

        <div class="col-lg-12">
            <div class="card ">
                <div class="card-header bg-info">
                    <h4 class="m-b-0 text-white">Item Details</h4>
                </div>
                <div class="card-body">
                    @include('layouts.errors')
                    <create_pharmacy_item></create_pharmacy_item>
                </div>
            </div>
        </div>
    </div>

@endsection