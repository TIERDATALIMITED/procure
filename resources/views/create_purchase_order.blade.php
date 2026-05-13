@extends('layouts.master')

@section('content')
    <div class="container-fluid" id="purchase_orders1">

        <div class="col-lg-12">
            <div class="card " style="margin-top: 70px;">
                <div class="card-header bg-info">
                    <h4 class="m-b-0 text-white" style="font-weight: 700;">New Purchase Request</h4>
                </div>
                <div class="card-body">
                    @include('layouts.errors')

                    <?php
                        if(in_array("Inventory", $modules)){
                    ?>
                        <create_po_irf></create_po_irf>
                    <?php
                        }
                        else{

                        ?>
                      <create_po></create_po>
                    <?php
                            }
                            ?>




                </div>
            </div>
        </div>
    </div>

@endsection