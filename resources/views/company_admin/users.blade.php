@extends('company_admin.layouts.master')

@section('content')

    <div class="container-fluid">
        <!-- ============================================================== -->
        <!-- Bread crumb and right sidebar toggle -->
        <!-- ============================================================== -->
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h3 class="text-themecolor"> All Users </h3>

            </div>
        </div>

        <div class="card" >

            <div class="card-body collapse show">
                <div id="admin_employees" >
                    <div class="p-20">
                        <admin_employees/>
                    </div>
                </div>
            </div>
        </div>

@endsection
