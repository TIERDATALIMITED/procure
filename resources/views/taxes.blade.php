@extends('layouts.master')

@section('content')


        <div class="container-fluid" id="tax_rate">
            <div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Taxes</h3>
                </div>

            </div>
            <div class="row">

                <div class="col-lg-12 col-md-12">
                    <div class="card">
                        @if( $flash = session("message"))
                            <div class="alert alert-success alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                {{ $flash }}
                            </div>
                        @endif

                        <div class="col-lg-12 col-md-12">
                            <div class="col-md-2 col-md-offset-10 pull-right" style="margin-top: 10px;">
                                <a href="/createTax" class="btn waves-effect waves-light btn-block btn-danger">Add New Tax Rate</a>
                            </div>

                        </div>
                        <div class="card-body">

                            <div class="table-responsive">
                                <tax_rate></tax_rate>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
   {{-- @else
        <div class="alert alert-danger">
            <i class="fa fa-exclamation"></i> You have no permissions for this view. Contact system administrator.
        </div>
    @endcan
--}}
@endsection