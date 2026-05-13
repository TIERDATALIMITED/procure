@extends('layouts.master')

@section('content')
    <div class="container-fluid" id="departments_div">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h3 class="text-themecolor">Edit - {{ $department->department_name }}</h3>
            </div>

        </div>

        <div class="col-lg-12">
            <div class="card ">
                <div class="card-header bg-info">
                    <h4 class="m-b-0 text-white">Department Details</h4>
                </div>
                <div class="card-body">
                    @include('layouts.errors')

                    @if( $flash = session("message"))
                        <div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                            {{ $flash }}
                        </div>
                    @endif

                    <edit_department></edit_department>
                </div>
            </div>
        </div>
    </div>

@endsection