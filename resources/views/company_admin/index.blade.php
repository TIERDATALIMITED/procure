
@extends('company_admin.layouts.master')

@section('content')
    <div class="container-fluid">
        <!-- ============================================================== -->
        <!-- Bread crumb and right sidebar toggle -->
        <!-- ============================================================== -->
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h3 class="text-themecolor">Account Mgt </h3>
            </div>
        </div>

        <div class="card" >

            <div class="card-body collapse show">
                <div id="account" >
                    <div class="p-20">
                        <account></account>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
