@extends('layouts.master')

@section('content')
    <div class="container-fluid" id="import_buddget">


        <div class="col-lg-12">
            <div class="card ">
                <div class="card-header bg-info">
                    <h3  style="color:#fff;">Import budget</h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-success">
                        Allowed file types: XLS, XLSX. Please, <a href="/Budget.xlsx">  download </a> the sample file.
                    </div>
                </div>

                <import_buddget></import_buddget>

            </div>
        </div>
    </div>

@endsection