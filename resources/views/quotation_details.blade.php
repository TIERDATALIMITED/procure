@extends('layouts.master')

<?php
use Carbon\Carbon;
?>

@section('content')

    <div class="container-fluid" id="purchase_orders">
        <div class="row page-titles">
            <div class="col-md-4">
                <a href="/getIRFDetails/{{ $irf_id }}" class="btn btn-danger" style="color:#fff;"> <i class="fa fa-arrow-left"></i> &nbsp;&nbsp; <strong> Back </strong> </a>
            </div>
            <div class="col-md-8 align-self-center">
                <h3 class="text-themecolor">Quotation Details - {{ $item_name }}
                </h3>
            </div>

        </div>
        <div class="row">


            <div class="col-md-12">
                <div class="card card-body printableArea">

                    <div class="row">
                        <div class="col-md-12">

                            @if( $flash = session("message"))
                                <div class="alert alert-success alert-dismissible">
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    {{ $flash }}
                                </div>
                            @endif

                            @include('layouts.errors')


                            <div class="table-responsive m-t-40" style="clear: both;">

                                <table class="table" id="quotations-tbl">
                                    <thead>
                                    <tr>
                                        <th>Unit Cost</th>
                                        <th>Supplier</th>
                                        <th>Comments</th>
                                        <th >File Link </th>
                                        <th >Action </th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($quotations as $quotation)
                                            <tr>
                                                <td>{{ number_format($quotation->unit_cost) }}</td>
                                                <td>{{ $quotation->supplier_name }} @if($quotation->status == 'yes') <span style="color:green;"><i class="fa fa-check-circle "></i></span>  @endif </td>
                                                <td>{{ $quotation->additional_comments }}</td>


                                                <td>

                                                    @if($quotation->file_url !="")
                                                    <a target="_blank" href="{{ $quotation->file_url }}"> View Doc</a>
                                                    @endif

                                                </td>
                                                <td>


                                                        <button data-irf-id="{{ $irf_id  }}" data-item-id="{{ $item_id }}" data-quotation-id="{{ $quotation->id }}" data-supplier="{{ $quotation->supplier_name }}" data-item-name="{{ $item_name }}"  data-toggle="tooltip" data-placement="top" data-original-title="Select as preferred supplier"  class="btn btn-success"> <i class="fa fa-check-circle"></i></button>


                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="confirm_supplier_modal" class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title" id="myLargeModalLabel">Confirm</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">

                    Confirm <strong><span id="supplier_name"></span></strong> as the preferred supplier for <strong><span id="item_name"></span> </strong>

                    <br/>
                    <br/>

                    <hr/>
                    <a id="confirmation_link" href="" class="btn btn-danger waves-effect text-left" >Confirm</a>

                </div>

            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
@endsection