@extends('layouts.master')

@section('content')

        <div class="container-fluid" id="warehouse">
            <div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Shift Management</h3>
                </div>


            </div>

            <div class="col-lg-12">
                <div class="card ">
                    <div class="card-body">

                        @include('layouts.errors')

                        @if( $flash = session("message"))
                            <div class="alert alert-success alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                {{ $flash }}
                            </div>
                        @endif

                        <ul class="nav nav-tabs customtab" role="tablist">
                            <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#calendar" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down"> Calendar </span></a> </li>
                            <li class="nav-item"> <a class="nav-link " data-toggle="tab" href="#schedules" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Schedules</span></a> </li>
                            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#desks" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Office Desks </span></a> </li>
                        </ul>
                        <!-- Tab panes -->
                        <div class="tab-content">
                            <div class="tab-pane " id="schedules" role="tabpanel">
                                <div class="p-20">
                                   <schedules></schedules>
                                </div>
                            </div>
                            <div class="tab-pane p-20" id="desks" role="tabpanel">
                                <desks></desks>
                            </div>
                            <div class="tab-pane p-20 active" id="calendar" role="tabpanel">
                               <calendar></calendar>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

@endsection