
@extends('company_admin.layouts.master')

@section('content')
    <div class="container-fluid">

        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h3 class="text-themecolor"> {{ $company_name }} </h3>

            </div>
        </div>

        <div class="card">
            <div class="card-body collapse show">
                <div id="admin_companies" >
                    <div class="p-20">

                        <admin_companies></admin_companies>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
