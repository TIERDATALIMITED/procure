@extends('layouts.master')

@section('content')


    <div class="row">

        <div class="col-lg-12 col-md-12">
            <div class="card">

                <div class="card-body">

                    <div class="table-responsive">
                        <div class="row">
                            <div class="col-md-4">
                                <h3>Reports</h3>
                                <ul>
                                    <li><a href="/reports/po">Purchase Order Report</a></li>
                                    <li><a href="/reports/payments">Payments Reports</a></li>
                                    <li><a href="/reports/marginReport">Margin Report</a></li>
                                    <li><a href="/reports/salesOrderReport">Sales Order Report</a></li>
                                    <li><a href="/reports/inventoryReport">Inventory Report</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection