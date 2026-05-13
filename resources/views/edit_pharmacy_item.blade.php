@extends('layouts.master')

@section('content')
    <div class="container-fluid" id="inventory">


        <div class="col-lg-12">
            <div class="card ">
                <div class="card-header bg-info">
                    <h4 class="m-b-0 text-white">Pharmacy Item Details</h4>
                </div>
                <div class="card-body">
                    @include('layouts.errors')

                    @if( $flash = session("message"))
                        <div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                            {{ $flash }}
                        </div>
                    @endif

                    <edit_pharmacy_item></edit_pharmacy_item>
                </div>
            </div>
        </div>
    </div>

@endsection