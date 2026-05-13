@extends('layouts.master')

@section('content')
    <div class="container-fluid" id="edit_stock_transfer">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h3 class="text-themecolor">Edit Stock Transfer</h3>
            </div>

        </div>

        <div class="col-lg-12">
            <div class="card ">
                <div class="card-header bg-info">
                    <h4 class="m-b-0 text-white">Stock Transfer Details</h4>
                </div>
                <div id="card-body">
                    <edit_stock_transfer></edit_stock_transfer>
                </div>
            </div>
        </div>
    </div>

@endsection