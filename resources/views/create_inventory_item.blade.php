@extends('layouts.master')

@section('content')
    <div class="container-fluid" id="inventory">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h3 class="text-themecolor">Add New Inventory Item</h3>
            </div>

        </div>

        <div class="col-lg-12">

            <create_inventory_item></create_inventory_item>


        </div>
    </div>

@endsection