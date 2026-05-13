@extends('layouts.master')

@section('content')

        <div class="container-fluid" id="warehouse">
            <div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Change password</h3>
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

                        <br/>

                        <form action="/changePassword" method="post">

                            {{ csrf_field() }}

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group row">
                                        <label class="control-label text-right col-md-3"><strong>New Password</strong></label>
                                        <div class="col-md-9">
                                            <input type="password"  class="form-control" placeholder="" name="new_password" id="new_password" required>

                                        </div>
                                    </div>
                                </div>
                                <!--/span-->
                                <div class="col-md-6">
                                    <div class="form-group  row">
                                        <label class="control-label text-right col-md-3"><strong>Confirm Password</strong></label>
                                        <div class="col-md-9">
                                            <input type="password"  class="form-control " placeholder="" name="confirm_password" id="confirm_password" required>
                                        </div>
                                    </div>
                                </div>
                                <!--/span-->
                            </div>
                            <hr>
                            <div class="form-actions">
                                <div class="row">
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-success pull-right">Save</button>

                                    </div>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>

@endsection