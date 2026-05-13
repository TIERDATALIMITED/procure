@extends('layouts.master')

@section('content')
    <div class="container-fluid" id="inventory">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h3 class="text-themecolor">Import Items</h3>
            </div>

        </div>

        <div class="col-lg-12">
            <div class="card ">
                <div class="card-header bg-info">
                    <h3  style="color:#fff;">Import Inventory data</h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-success">
                        Allowed file types: XLS, XLSX. Please, <a href="/inventory_items.xlsx">  download </a> the sample file.
                    </div>
                </div>

                <form method="post" enctype="multipart/form-data" action="/importPharmacyInventoryData">

                    {{ csrf_field() }}
                    <div class="container">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <input type="file" id="input-file-now" name="inventory_file" class="dropify" />
                                </div>
                            </div>
                            <div class="col-md-8">

                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <hr/>
                            </div>
                        </div>



                        <div class="row" style="margin-bottom: 20px;">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-success"> <i class="fa fa-upload"></i> Submit</button>
                            </div>
                        </div>
                    </div>




                </form>
            </div>
        </div>
    </div>

@endsection