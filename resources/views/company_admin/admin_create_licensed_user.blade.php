@extends('company_admin.layouts.master')

@section('content')


        <div class="container-fluid" id="admin_create_licensed_user">
            <div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Add New Licensed User to {{ $company_name }} </h3>
                </div>


            </div>

            <div class="col-lg-12">
                <div class="card ">
                    <div class="card-header bg-info">
                        <h4 class="m-b-0 text-white">User Details</h4>
                    </div>
                    <div class="card-body">                        
                        <admin_create_licensed_user></admin_create_licensed_user>
                    </div>
                </div>
            </div>
        </div>



@endsection