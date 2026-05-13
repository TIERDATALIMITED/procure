@extends('layouts.master')

@section('content')


    <div class="container-fluid" id="inventory_reports">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="card">

                    @if( $flash = session("message"))
                        <div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                            {{ $flash }}
                        </div>
                    @endif

                    <div class="card-body" id="department_requests" >
                        <div class="table-responsive">
                            <inventory_reports></inventory_reports>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection