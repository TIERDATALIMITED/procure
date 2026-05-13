@extends('company_admin.layouts.master')

@section('content')

<div class="container-fluid" id="employees_div"> <div class="row page-titles"> <div class="col-md-5 align-self-center">
    <h3 class="text-themecolor">{{ $company_name }}     Users</h3>
</div>



<div class="row">

    <div class="col-lg-12 col-md-12">
        <div class="card">
            <div class="card-body">

                <div class="table-responsive">
                    <div id="admin_company_employees">
                        <admin_company_employees></admin_company_employees>
                    </div>                    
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
@endcan--}}


@endsection