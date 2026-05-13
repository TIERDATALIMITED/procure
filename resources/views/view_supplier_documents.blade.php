@extends('layouts.master')

@section('content')
<div class="container-fluid" id="view_supplier_documents">
    <div class="col-md-5 align-self-center">
        <h3 class="text-themecolor">{{ $supplier_name }} documents </h3>
    </div>
    <div class="card-body" id="view_supplier_documents">
        <view_supplier_documents></view_supplier_documents>
    </div>

</div>


@endsection