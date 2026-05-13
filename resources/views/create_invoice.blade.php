@extends('layouts.master')

@section('content')
    <div class="container-fluid" id="invoices">

        <div class="col-lg-12">
            <div class="card " style="margin-top: 70px;">
                <div class="card-header bg-info">
                    <h4 class="m-b-0 text-white" style="font-weight: 700;">New Invoice</h4>
                </div>
                <div class="card-body">
                    @include('layouts.errors')

                    <create_invoice></create_invoice>

                </div>
            </div>
        </div>
    </div>

@endsection