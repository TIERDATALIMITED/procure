@extends('layouts.master')

@section('content')

    <div class="container-fluid" id="purchase_orders">
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h3 class="text-themecolor">Item Request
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

                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th >Qty</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($item_request_details_arr["items"] as $request_item)

                                            <tr>
                                                <td>{{ $request_item->item_name }}</td>
                                                <td>{{ $request_item->quantity_requested }}</td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="row">

                        <div class="col-md-4">
                            <table class="table">

                                <tr>
                                    <td>Approval Status:</td>


                                    <td>

                                        @if($item_request_details_arr["item_details"][0]->status == 'pending')
                                                <span class="badge badge-warning" > {{ $item_request_details_arr["item_details"][0]->status }}</span>
                                            @elseif($item_request_details_arr["item_details"][0]->status == 'approved')
                                                <span class="badge badge-primary" >{{ $item_request_details_arr["item_details"][0]->status }}</span>
                                            @elseif($item_request_details_arr["item_details"][0]->status == 'cancelled')
                                                <span class="badge badge-danger" >{{ $item_request_details_arr["item_details"][0]->status }}</span>
                                            @elseif($item_request_details_arr["item_details"][0]->status == 'delivered')
                                                <span class="badge badge-success" >{{ $item_request_details_arr["item_details"][0]->status }}</span>
                                        @endif

                                    </td>
                                </tr>
                                <tr>
                                    <td>Requested By:</td>
                                    <td> <h5><b>{{ $item_request_details_arr["item_details"][0]->name }}</b></h5></td>
                                </tr>
                                <tr>
                                    <td>Date Submitted:</td>
                                    <td><h5><b>{{ $item_request_details_arr["item_details"][0]->date_of_request }}</b></h5></td>
                                </tr>


                                </tr>
                            </table>
                        </div>





                        <div class="col-md-3">


                                        {{--@if($item_request_details_arr["item_details"][0]->status != 'approved')
                                            <button class="btn btn-success btn-block" data-toggle="modal" data-target="#approveIRFModal" type="button"> Approve Requisition </button>
                                        @endif


                                    @if($item_request_details_arr["item_details"][0]->status == 'pending')
                                            <button class="btn btn-danger btn-block" data-toggle="modal" data-target="#cancelIRFModal"  type="button"> Cancel </button>
                                        @endif--}}


                        </div>


                        <div class="col-md-5">
                           {{-- <div class="card-body well" style="padding-bottom: 20px;">

                                <div class="chat-right-aside">
                                    <div class="chat-main-header">
                                        <div class="p-20 b-b">
                                            <h3 class="box-title">Comments</h3>
                                        </div>
                                    </div>
                                    <div class="chat-rbox">
                                        <ul class="chat-list p-20">
                                            <!--chat Row -->

                                            @foreach($item_request_details_arr["comments"] as $irf_comment)


                                                @if($irf_comment->id == auth()->user()->id)
                                                <li>
                                                    <div class="chat-content">
                                                        <h5>{{ $irf_comment->name }}</h5>
                                                        <div class="box bg-light-info">{{ $irf_comment->item_comment }}</div>
                                                    </div>
                                                    <div class="chat-time">{{ $irf_comment->created_at }}</div>
                                                </li>

                                                    @else
                                                    <li class="reverse">
                                                        <div class="chat-content">
                                                            <h5>{{ $irf_comment->name }}</h5>
                                                            <div class="box bg-light-inverse">{{ $irf_comment->item_comment }}</div>
                                                        </div>
                                                        <div class="chat-time">{{ $irf_comment->created_at }}</div>
                                                    </li>
                                                @endif

                                            @endforeach

                                        </ul>
                                    </div>
                                    <div class="card-body b-t">

                                        <form method="post" action="/addCommentIrf">

                                            {{ csrf_field() }}

                                            <input type="hidden" name="item_id" value="{{ $item_request_details_arr["item_details"][0]->id }}" />


                                            <div class="row">
                                                <div class="col-8">
                                                    <textarea name="internal_notes" id="internal_notes" placeholder="Your comment here" class="form-control b-0" required></textarea>
                                                </div>
                                                <div class="col-4 text-right">
                                                    <button type="submit" class="btn btn-info btn-circle btn-lg"><i class="fa fa-paper-plane-o"></i> </button>
                                                </div>
                                            </div>
                                        </form>

                                    </div>
                                </div>

                            </div>--}}

                        </div>

                    </div>

                    <div id="approveIRFModal" class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h4 class="modal-title" id="myLargeModalLabel">Approve Request</h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                                </div>
                                <div class="modal-body">

                                    <form method="post" action="/approveRequest">

                                        {{ csrf_field() }}

                                        <input type="hidden" name="item_id" value="{{ $item_request_details_arr["item_details"][0]->id }}" />

                                        <div class="row">
                                            <div class="col-md-12">
                                                <label for="additional_comments">Comments: </label>
                                                <textarea class="form-control" style="width: 100%" rows="5" id="additional_comments" name="additional_comments"></textarea>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-danger waves-effect text-left" >Submit</button>
                                    </form>

                                </div>

                            </div>
                            <!-- /.modal-content -->
                        </div>
                        <!-- /.modal-dialog -->
                    </div>

                    <div id="cancelIRFModal" class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h4 class="modal-title" id="myLargeModalLabel">Reject Request</h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                                </div>
                                <div class="modal-body">

                                    <form method="post" action="/cancelRequest">

                                        {{ csrf_field() }}

                                        <input type="hidden" name="item_id" value="{{ $item_request_details_arr["item_details"][0]->id }}" />

                                        <div class="row">
                                            <div class="col-md-12">
                                                <label for="additional_comments">Comments: </label>
                                                <textarea class="form-control" style="width: 100%" rows="5" id="additional_comments" name="additional_comments"></textarea>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-danger waves-effect text-left" >Submit</button>
                                    </form>
                                </div>

                            </div>
                            <!-- /.modal-content -->
                        </div>
                        <!-- /.modal-dialog -->
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection