
@extends('admin.layouts.master')

@section('content')
    <div class="container-fluid">
        <!-- ============================================================== -->
        <!-- Bread crumb and right sidebar toggle -->
        <!-- ============================================================== -->
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h3 class="text-themecolor"> {{ $company_name }} </h3>

            </div>
        </div>

        <div class="card" >

            <div class="card-body collapse show">
                <div id="companies" >
                    <div class="p-20">
                        <companies></companies>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
