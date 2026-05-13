@extends('layouts.master')

@section('content')

    <div class="container-fluid" id="supplier_profile">

        <div class="row">
            <div class="col-sm-12">
                <h2>{{ $supplier_name }} </h2>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <hr/>
            </div>
        </div>

        <supplier_profile></supplier_profile>
    </div>

    <div class="flex-grow-1"></div>


@endsection