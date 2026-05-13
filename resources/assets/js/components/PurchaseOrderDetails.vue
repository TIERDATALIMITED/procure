<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"

                 :is-full-page="fullPage"></loading>
                 
        <div v-if="poExists">
            
            <div class="row page-titles">
                <button @click="goBack">Back</button>
                <div class="col-md-12 align-self-center">                    
                    <h3 class="text-themecolor">Purchase Order
                        <span v-if="purchase_order.po_details.status == 'approved'">- {{ purchase_order.po_details.po_number }} </span> <span v-else> - N/A </span> &nbsp;&nbsp;&nbsp;
                        <span class="badge badge-warning" v-if="purchase_order.po_details.status == 'pending'" > {{ purchase_order.po_details.status }}</span>
                        <span class="badge badge-primary" v-if="purchase_order.po_details.status == 'approved'" >{{ purchase_order.po_details.status }}</span>
                        <span class="badge badge-danger" v-if="purchase_order.po_details.status == 'cancelled' || purchase_order.po_details.status == 'rejected'" >{{ purchase_order.po_details.status }}</span>
                        <span class="badge badge-success" v-if="purchase_order.po_details.status == 'delivered'" >{{ purchase_order.po_details.status }}</span>
                        <span class="badge badge-success" v-if="purchase_order.po_details.payment_status == 'paid'" > {{ purchase_order.po_details.payment_status }}</span>
                        <span class="badge badge-warning" v-if="purchase_order.po_details.payment_status == 'not paid'" >{{ purchase_order.po_details.payment_status }}</span>
                        <span class="badge badge-primary" v-if="purchase_order.po_details.payment_status == 'partially paid'" >{{ purchase_order.po_details.payment_status }}</span>

                        <span class="badge badge-success" v-if="purchase_order.po_details.delivery_status == 'delivered'" > {{ purchase_order.po_details.delivery_status }}</span>
                        <span class="badge badge-warning" v-if="purchase_order.po_details.delivery_status == 'not delivered'" >{{ purchase_order.po_details.delivery_status }}</span>

                    </h3>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card card-body printableArea">
                        <div class="row">
                            <div class="col-md-12">

                                <div class="table-responsive m-t-40" style="clear: both;">

                                    <table class="table color-table muted-table">
                                        <thead>
                                        <tr style="background-color: #3e59b0;color:#fff;">
                                            <th><strong>DESCRIPTION</strong></th>
                                            <th><strong>BUDGET</strong></th>
                                            <th><strong>BUDGET BALANCE</strong></th>
                                            <th ><strong>QTY</strong></th>
                                            <th ><strong>TAX</strong></th>
                                            <th ><strong>UNIT PRICE</strong></th>
                                            <th ><strong>TOTAL</strong></th>
                                        </tr>
                                        </thead>
                                        <tbody>

                                        <tr v-for="po_item in purchase_order.items">
                                            <td>{{ po_item.item_name }}</td>
                                            <td>{{ po_item.budget_name }}</td>
                                            <td>{{ po_item.budget.balance}}</td>
                                            <td>{{ po_item.qty }}</td>
                                            <td>{{ po_item.value }} % <br/> <b>{{ po_item.name }}</b></td>
                                            <td> {{ po_item.unit_price |  currency(purchase_order.po_details.currency+" ", 5) }}</td>
                                            <th> <strong>{{ po_item.qty * po_item.unit_price |  currency(purchase_order.po_details.currency+" ", 5) }} </strong> </th>

                                        </tr>

                                        <tr class="table-dark" style="color:#000;">
                                            <th colspan="5">
                                                <strong>Total</strong>
                                            </th>
                                            <th>
                                                <strong> {{ grossAmount |  currency(purchase_order.po_details.currency+" ", 5) }} </strong>
                                            </th>
                                        </tr>

                                        <tr style="color:#000;">
                                            <th colspan="5">
                                                Tax
                                            </th>
                                            <td>
                                                <strong> {{ total_tax_rates |  currency(purchase_order.po_details.currency+" ", 5) }} </strong>
                                            </td>
                                        </tr>

                                            <tr class="table-dark" style="color:#000;">
                                                <th colspan="5">
                                                    <strong>Total PO Amount</strong>
                                                </th>
                                                <th>
                                                    <strong> {{ grossAmount + total_tax_rates |  currency(purchase_order.po_details.currency+" ", 5) }} </strong>
                                                </th>
                                            </tr>
                                            <tr  style="color:#000;">
                                                <th colspan="5">
                                                    <strong>Total Amount Paid</strong>
                                                </th>
                                                <th>
                                                    <strong> {{ purchase_order.total_paid |  currency(purchase_order.po_details.currency+" ", 5) }} </strong>
                                                </th>
                                            </tr>
                                        <tr class="table-dark" style="color:#000;">
                                            <th colspan="5">
                                                <strong>Total Amount Utilized</strong>
                                            </th>
                                            <th>
                                                <strong> {{ purchase_order.invoiced_amount |  currency(purchase_order.po_details.currency+" ", 5) }} </strong>
                                            </th>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>



                        </div>
                        <div class="row">

                            <div class="col-md-3">
                                <table class="table">
                                    <tr>
                                        <td style="color:#000;"><h5 style="font-weight: 700;">Supplier:</h5>
                                            {{ purchase_order.po_details.supplier_name  }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="color:#000;"><h5 style="font-weight: 700;">Status:</h5>
                                            <span class="badge badge-warning" v-if="purchase_order.po_details.status == 'pending'" > {{ purchase_order.po_details.status }}</span>
                                            <span class="badge badge-primary" v-if="purchase_order.po_details.status == 'approved'" >{{ purchase_order.po_details.status }}</span>
                                            <span class="badge badge-danger" v-if="purchase_order.po_details.status == 'cancelled' || purchase_order.po_details.status == 'rejected'" >{{ purchase_order.po_details.status }}</span>
                                            <span class="badge badge-success" v-if="purchase_order.po_details.status == 'delivered'" >{{ purchase_order.po_details.status }}</span>

                                        </td>


                                    </tr>
                                    <tr>
                                        <td style="color:#000;"><h5 style="font-weight: 700;">Requested By:</h5>
                                            {{ purchase_order.po_details.name }}
                                        </td>

                                    </tr>
                                    <tr>
                                        <td style="color:#000;"><h5 style="font-weight: 700;">Date Submitted:</h5>
                                            {{  purchase_order.po_details.submitted_on }}
                                        </td>

                                    </tr>
                                    <tr>
                                        <td style="color:#000;" ><h5 style="font-weight: 700;">Notes: </h5>
                                            {{ purchase_order.po_details.notes }}
                                        </td>
                                    </tr>

                                </table>

                                <div>
                                    <ul style="list-style-type:none;">
                                        <li style="margin-bottom: 20px;" v-for="po_file in purchase_order.po_files"><a style="font-weight:bold;font-size:1em;text-decoration: underline;" target="_blank" :href="po_file.po_file_type">{{ po_file.file_name }}</a> <span class="pull-right"><!--{{ po_file.file_size }}--></span> </li>
                                    </ul>
                                </div>

                            </div>
                            <div class="col-md-3">
                                <div class="list-group">
                                    <div href="javascript:void(0)" class="list-group-item active">Approvers
                                    </div>

                                    <li v-for="approver in purchase_order.approvers"  class="list-group-item"    >   <b>{{ approver.name }} </b>
                                        <span class="pull-right" v-if="approver.approval_status == 'approved'" ><i style="color: green; font-size:24px;" class="fa fa-check-circle"></i></span>
                                        <span class="pull-right" v-else-if="approver.approval_status == 'rejected'"><i  style="color: red; font-size:24px;" class="fa fa-times-circle"></i></span>
                                        <span class="pull-right" v-else><i  style="font-size:24px;" class="fa fa-question"></i></span>
                                    </li>

                                </div>

                                <br/>

                                <button style="border-radius:0px;color:#fff;" class="btn btn-success  btn-block" v-if="purchase_order.can_approve_po && purchase_order.po_details.status == 'pending'" @click="openApproveModal()" type="button"> APPROVE </button>



                                <button style="border-radius:0px;color:#fff;" class="btn btn-danger btn-block" v-if="purchase_order.can_approve_po && purchase_order.po_details.status == 'pending'" @click="openRejectModal()" type="button">  REJECT </button>


                                <button style="background-color: #3e59b0;border-radius:0px;color:#fff;" @click="openSendPoToSupplierModal" type="button" v-if="purchase_order.po_details.status == 'approved'"   class="btn  btn-block" > SEND TO SUPPLIER </button>


                                <button style="background-color: #3e59b0;border-radius:0px;color:#fff;" v-if="purchase_order.po_details.delivery_status != 'delivered' && purchase_order.po_details.status != 'rejected' && purchase_order.po_details.status != 'pending'" class="btn  btn-block" type="button" @click="openReceiveItemsModal"> RECEIVE GOODS </button>

                                <div>
                                    <br/>
                                    <h4>Other actions</h4>
                                    <hr style="width: 100%;"/>
                                </div>
                                <div >
                                    <a v-if="purchase_order_settings.use_po_templates == 'yes'" style="color:blue;cursor: pointer;font-weight: 700;"    :href="'/previewPurchaseOrder/'+purchase_order.po_details.id">Preview </a> <br/>
                                    <a v-if="purchase_order_settings.use_po_templates == 'no'" style="color:blue;cursor: pointer;font-weight: 700;"    :href="'/downLoadPO/'+purchase_order.po_details.id">PDF</a> <br/>

                                    <a style="color:blue;cursor: pointer;font-weight: 700;"  :href="'/purchaseOrder/copy/'+purchase_order.po_details.id">Copy</a> <br/>
                                    <a style="color:blue;cursor: pointer;font-weight: 700;"  v-if="purchase_order.po_details.delivery_status == 'delivered'"  :href="'/downloadGRN/'+purchase_order.po_details.irf_id">Download Goods Received Note</a> <br/>
                                    <a style="color:blue;cursor: pointer;font-weight: 700;"   @click="openDeletePOdialog(purchase_order.po_details)">Archive</a> <br/>
                                    <!--<a href="#">Approval Override</a> <br/>-->
                                    <a style="color:blue;cursor: pointer;font-weight: 700;"  v-if="purchase_order.po_details.status == 'pending'" :href="'/purchaseOrder/edit/'+purchase_order.po_details.id">Edit</a> <br/>
                                    <a style="color:blue;cursor: pointer;font-weight: 700;"  v-if="purchase_order.po_details.status == 'pending'" @click="openCancelAndReviseModal" >Cancel &amp; Revise</a> <br/>
                                    <a style="color:blue;cursor: pointer;font-weight: 700;" v-if="purchase_order.po_details.status == 'pending'" @click="resendPO(purchase_order.po_details)"  >Resend</a> <br/>
                                    <a style="color:blue;cursor: pointer;font-weight: 700;"  v-if="purchase_order.raised_by_current_user && (purchase_order.po_details.status != 'approved' || purchase_order.po_details.status != 'rejected')"  @click="openCancelModal()" >Mark as cancelled</a>
                                </div>


                            </div>
                            <div class="col-md-6">


                                <ul class="nav nav-tabs customtab" role="tablist">
                                    <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#comments" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Comments</span></a> </li>
                                    <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#payments" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Payments </span></a> </li>
                                </ul>
                                <!-- Tab panes -->
                                <div class="tab-content">

                                    <div class="tab-pane active" id="comments" role="tabpanel">
                                        <div class="p-20">
                                            <div class="chat-right-aside" style="background-color: #EDF1F4;width: 100%;border: 2px solid #d0dae2;">

                                                <div class="chat-rbox" style="width: 100%;">
                                                    <ul class="chat-list" style="width: 100%;">
                                                        <!--chat Row -->

                                                        <li v-for="po_comment in purchase_order.po_comments" style="width: 100%;">
                                                            <div class="chat-content" style="width: 100%;">

                                                                <div class="box " style="color:#000;width: 100%;margin: 0px;padding: 0px;">

                                                                    <h5 style="font-weight: 700;color:#000;margin-bottom: 5px;">{{ po_comment.name }}</h5>

                                                                    <div style="width: 100%;margin-bottom: 5px;" v-html="po_comment.po_comment">

                                                                    </div>


                                                                    <ul style="margin-left: -10px;">
                                                                        <li style="border-bottom: none;margin-left: -10px;" v-for="po_comment_file in po_comment.files"> <a target="_blank" :href="po_comment_file.url">{{ po_comment_file.file_name }}</a> </li>
                                                                    </ul>


                                                                    <span class="text-gray">{{ po_comment.created_at }} </span>

                                                                </div>
                                                            </div>

                                                        </li>


                                                    </ul>
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <form method="post" action="#" v-on:submit.prevent="uploadCommentFile" enctype="multipart/form-data">

                                                                <div class="col-12" style="margin-top: 10px;">
                                                                    <h4>Leave a comment</h4>
                                                                    <textarea style="width: 100%;" name="comment" v-model="comment"  placeholder="Your comment here" class="form-control b-0"></textarea>
                                                                </div>

                                                                <br/>

                                                                <div class="col-12">
                                                                    <span style="font-weight: 700;color:#000;">Upload File</span> <br/>
                                                                    <input type="file" ref="comment_upload_file" name="comment_upload_file" />
                                                                </div>


                                                                <br/>

                                                                <div class="col-12" style="margin-bottom: 10px;">
                                                                    <button type="submit" style="background-color: #3e59b0;border-radius:0px;color:#fff;" class="btn btn-default btn-lg btn-block"> COMMENT / ATTACH </button>
                                                                </div>


                                                            </form>
                                                        </div>
                                                    </div>


                                                </div>

                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane" id="payments" role="tabpanel">
                                        <div class="p-20">
                                            <table class="table table-bordered">
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Amount</th>
                                                    <th>Attachments</th>

                                                </tr>
                                                <tr v-for="payment in purchase_order.po_debits">

                                                    <td>{{ payment.date_of_debit }}</td>
                                                    <td> <strong> {{ payment.debit_amount  |  currency(purchase_order.po_details.currency+" ", 2) }} </strong> </td>
                                                    <td>
                                                        <ul>
                                                            <li v-for="po_file in payment.files">
                                                                <a target="_blank" style="text-decoration: underline;font-weight: bolder;" :href="po_file.file_url">{{ po_file.file_url }}</a>
                                                            </li>
                                                        </ul>
                                                    </td>
                                                    <!--<td>
                                                        <div class="btn-group">
                                                            <button type="button" class="btn btn-info dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                Action
                                                            </button>
                                                            <div class="dropdown-menu">

                                                            </div>
                                                        </div>
                                                    </td>-->
                                                </tr>
                                            </table>

                                            <!--<div class="row">
                                                <div class="col-md-12">
                                                    <hr/>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-12" style="margin-bottom: 10px;">
                                                    <button style="background-color: #3e59b0;border-radius:0px;color:#fff;" @click="openPaymentDialog" data-toggle="modal" data-target="#markAsPaidModal" v-if="purchase_order.po_details.payment_status != 'paid' && purchase_order.po_details.status != 'rejected' && purchase_order.po_details.status != 'pending'"  class="btn  btn-block" type="button"> ADD PAYMENT </button>
                                                </div>
                                            </div>-->
                                        </div>
                                    </div>
                                </div>

                                <hr/>



                              <div style="overflow-x: scroll;">
                                <div style="background-color:#3F58B0;color:#fff;padding: 10px;">
                                    <h2 style="color:#fff;">Invoices</h2>
                                </div>
                                <table class="table table-bordered" style="overflow-x: scroll;">
                                  <tr>
                                    <th>Date</th>
                                    <th>Invoice #</th>
                                    <th>Invoice Amount</th>
                                    <th>Name</th>
                                    <th>Amount Paid</th>
                                    <th>Invoice File</th>
                                    <th>Status</th>
                                    <th>Uploaded By</th>
                                    <th>Options</th>
                                  </tr>
                                  <tr v-for="invoice in purchase_order.invoices">
                                    <td>{{ invoice.created }}</td>
                                    <td>{{ invoice.invoice_num }}</td>
                                    <td> <strong> {{ invoice.amount  |  currency(purchase_order.po_details.currency+" ", 2) }} </strong></td>
                                    <td> <strong>{{ invoice.amount_paid |  currency(purchase_order.po_details.currency+" ", 2) }} </strong> </td>
                                    <td> <strong> {{ invoice.invoiceTo }}</strong> </td>
                                    <td> <strong> <a target="_blank" style="text-decoration: underline;" :href="invoice.invoice_url">{{ invoice.file_name }}</a> </strong> </td>
                                    <td>

                                      <span v-if="invoice.status == 'Pending'" class="badge badge-warning"> {{ invoice.status }} </span>
                                      <span v-else-if="invoice.status == 'Aprroved'" class="badge badge-success">Approved</span>
                                      <span v-else class="badge badge-danger">{{ invoice.status }}</span>
                                    </td>
                                    <td>{{invoice.name }}</td>
                                    <td>
                                      <div class="btn-group">
                                        <button type="button" class="btn btn-info dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                          Action
                                        </button>
                                        <div class="dropdown-menu">
                                          <a v-if="invoice.status == 'Pending' && can_approve_invoice"    @click="openApproveInvoiceModal(invoice)" class="dropdown-item">Approve</a>
                                          <a v-if="invoice.status == 'Aprroved' && can_approve_invoice"  @click="openPaymentDialog(invoice)" class="dropdown-item">Make payment</a>
                                          <a v-if="invoice.status == 'Pending' && can_approve_invoice"  @click="openDeclineInvoiceModal(invoice)" class="dropdown-item">Reject</a>
                                          <a v-if="invoice.status == 'Pending'"  @click="openDeleteInvoiceModal(invoice)" class="dropdown-item">Delete</a>
                                        </div>
                                      </div>
                                    </td>
                                  </tr>
                                </table>
                                <div class="row">
                                  <div class="col-md-12">
                                    <hr/>
                                  </div>
                                </div>

                                <div class="row" v-if="purchase_order.po_details.status == 'approved'">
                                  <div class="col-12" style="margin-bottom: 10px;">
                                    <button @click="openUploadInvoiceModal" type="button" style="background-color: #3e59b0;border-radius:0px;color:#fff;" class="btn btn-default btn-lg btn-block"> UPLOAD INVOICE </button>
                                  </div>
                                </div>
                              </div>

                            </div>

                        </div>

                    </div>
                </div>
            </div>

        </div>
        <div v-else>
            <div class="card">
                <div class="text-center" style="padding: 50px">
                    <img style="width: 250px;height: 250px;" src="/images/error.png" class="img img-responsive">
                    <br/>
                    <br/>
                    <br/>
                    <h3>Purchase request details not found</h3>
                </div>
            </div>
        </div>

        <sweet-modal ref="receiveItems" title="Receive Goods/Services" width="70%">

            <form method="post" v-on:submit.prevent="submitReceivedGoods" >

                <table class="table table-bordered">
                    <tr>
                        <th>
                          Inventory Item
                        </th>
                        <th>
                            Item Name
                        </th>
                        <th>
                            Qty Ordered
                        </th>
                        <th>
                            Qty Delivered
                        </th>
                        <th>
                          Warehouse
                        </th>
                        <th>
                          Unit of Measure
                        </th>
                        <th>
                          Actions
                        </th>
                    </tr>
                    <tbody>
                    <tr v-for="po_item in purchase_order.items">
                        <td>
                          <multiselect v-model="po_item.inventory_item_id"  :options="inventory_items"  placeholder="Search Inventory" label="item_name" track-by="item_name"></multiselect> <br/>
                        </td>
                        <td>
                            <input type="text" name="item_name[]" class="form-control" :value="po_item.item_name" required />
                        </td>
                        <td>{{ po_item.qty }}</td>
                        <td>
                            <input style="width: 100%;" type="number" class="form-control" v-model="po_item.qty_delivered"  name="po_item[]" required />
                        </td>
                        <td>
                          <select class="form-control" v-model="po_item.warehouse_id">
                            <option value="0"> -- Select -- </option>
                            <option :value="warehouse.id" v-for="warehouse in warehouses"> {{ warehouse.name}}</option>
                          </select>
                        </td>
                        <td>
                          <select class="form-control" v-model="po_item.uom">
                            <option value="0"> -- Select -- </option>
                            <option :value="uom.id" v-for="uom in uoms"> {{ uom.name}}</option>
                          </select>
                        </td>
                        <td>
                          <label :for="'item_'+po_item.id" v-if="!po_item.inventory_item_id">
                            <input true-value="yes" false-value="no" :id="'item_'+po_item.id"  type="checkbox" class="checkbox" v-model="po_item.new_item" /> Add as new
                          </label>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2">
                            <strong>Fulfillment Date</strong>
                        </td>
                        <td>
                            <date-picker  style="width: 100%;" :lang="lang" v-model="fullfillment_date" valueType="format" :first-day-of-week="1"></date-picker>

                        </td>
                    </tr>

                    <tr>
                        <td colspan="2">
                            <strong>Attach Delivery Note</strong>
                        </td>
                        <td>
                            <input type="file" class="form-control" />
                        </td>
                    </tr>

                    </tbody>
                </table>

                <!--<div class="row">
                    <div class="col-md-12">
                        <label> <strong>Attach Delivery note:</strong> </label> <br/>

                        <file-pond
                                @updatefiles="handleFileSelected"
                                v-bind:instantUpload="false"
                                class-name="file-upload"
                                style="cursor: pointer"
                                ref="deliveryNote"
                                label-idle="Select or drop file"
                                v-bind:allow-multiple="false"
                                v-bind:max-files="1"
                                v-bind:files="deliveryNote"

                        />


                    </div>
                </div>-->

                <div class="row">
                    <div class="col-md-12">
                        <label ><strong>Comments: </strong> </label>
                        <textarea class="form-control" style="width: 100%" rows="5" v-model="comments" name="additional_comments"></textarea>
                    </div>
                </div>

                <hr/>

                <button type="submit" class="btn btn-danger pull-right" >Save</button>
            </form>


        </sweet-modal>

        <sweet-modal ref="makePayments" title="Add payments to purchase order" width="70%" >

            <form method="post" v-on:submit.prevent="savePaymentAttachments" >

                <table class="table table-bordered">
                    <thead class="thead-light">
                    <tr>
                        <th>
                            Item Name
                        </th>
                        <th>
                            Amount
                        </th>
                    </tr>
                    </thead>
                    <tbody>

                    <tr v-for="po_item in purchase_order.items">
                        <td>
                            {{ po_item.item_name }}
                        </td>
                        <td>{{ (( po_item.value / 100 ) * ( po_item.qty * po_item.unit_price )) + (po_item.qty * po_item.unit_price) |  currency(purchase_order.po_details.currency+" ", 0) }}</td>
                    </tr>

                    <tr>
                        <td>
                            <strong>Total payable: </strong>
                        </td>
                        <td>
                            <input ref="payment"  style="width: 100%;" type="number" class="form-control" v-model="netTotal"   readonly />
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <strong>Amount to pay: </strong>
                        </td>
                        <td>
                            <input ref="payment"  style="width: 100%;" type="number" class="form-control" v-model="amountToBePaid"   required />
                        </td>
                    </tr>
                    <tr style="background-color: #E9ECEF;">
                        <th >
                            <strong>Amount paid: </strong>
                        </th>
                        <th>
                            {{ purchase_order.total_paid }}
                        </th>
                    </tr>
                    </tbody>
                </table>

                <div class="row">
                    <div class="col-md-12">

                        <label ><strong>Attach files: </strong> </label> <br/>

                        <file-pond
                                @updatefiles="handlePaymentFileSelected"
                                v-bind:instantUpload="false"
                                class-name="file-upload"
                                style="cursor: pointer"
                                ref="poFiles"
                                label-idle="Select or drop files."
                                v-bind:allow-multiple="true"
                                v-bind:max-files="20"
                                v-bind:files="myFiles"
                        />
                    </div>
                </div>



                <div class="row">
                    <div class="col-md-12">
                        <label ><strong>Comments: </strong> </label>
                        <textarea class="form-control" style="width: 100%" rows="5" v-model="comments" name="additional_comments"></textarea>
                    </div>
                </div>

                <hr/>

                <button type="submit" class="btn btn-danger pull-right" >Save</button>
            </form>

        </sweet-modal>

        <sweet-modal ref="uploadInvoice" title="Upload Invoice" width="30%" >

            <form method="post" v-on:submit.prevent="uploadInvoiceFileToServer" >
                <div class="form-group">
                    <label>Gross Amount:</label> <br/>
                    <input style="width: 100%;" type="number" class="form-control" v-model="invoice.amount">
                </div>
                <div class="form-group">
                    <label>Invoice No.:</label> <br/>
                    <input  type="text" class="form-control" v-model="invoice.invoice_num">
                </div>
                <div class="form-group">
                    <label>Name:</label> <br/>
                    <input  type="text" class="form-control" v-model="invoice.name">
                </div>

                <div class="form-group">
                    <label>Invoice File</label> <br/>
                    <input type="file" class="form-control" ref="invoice_file" @change="uploadInvoiceFile"/>
                </div>
                <hr/>

                <button type="submit" class="btn btn-danger pull-right" >Save</button>
            </form>

        </sweet-modal>

        <sweet-modal ref="sendPOToSupplier" title="Send Po to supplier" >

            <form method="post">
                <div class="form-group">
                    <label>Supplier email:</label> <br/>
                    <input type="email" name="email" class="form-control" v-model="purchase_order.po_details.supplier_email" />
                </div>
            </form>
            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="sendPoToSupplier()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Confirm</button>
                    </div>
                </div>
            </div>
        </sweet-modal>

        <sweet-modal ref="cancelPO" icon="warning">
            Are you sure you want to cancel this purchase order?
            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="cancelPO()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>

        <sweet-modal ref="approvePO" icon="warning">
            Please confirm purchase order approval ?

            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="approvePO()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>

        <sweet-modal ref="rejectPO" icon="warning">
            Reject approval of this purchase order ?

            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="rejectPO()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>

        <sweet-modal ref="archivePO" icon="warning">
            Are you sure you want to archive this PO ?

            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="deletePo()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>

        <sweet-modal ref="cancelAndRevisePO" icon="warning">
            {{ error_message }}
            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="cancelAndRevisePO()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>

        <sweet-modal ref="errorPO" icon="error">
            {{ error_message }}
        </sweet-modal>

        <sweet-modal ref="resendPOToApprovers" icon="warning">
            Resend purchase request to approvers?
            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="resendPOToApprover()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>

        <sweet-modal ref="approveInvoice" icon="warning">
            Please confirm invoice approval ?

            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="approveInvoice()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>

        <sweet-modal ref="declineInvoice" icon="warning">
            Reject approval of this invoice ?

            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="declineInvoice()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>

        <sweet-modal ref="deleteInvoice" icon="warning">
            Remove invoice from this purchase order ?

            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="deleteInvoice()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>
    </div>
</template>

<script>

    import Vue2Filters from 'vue2-filters';
    import Loading from 'vue-loading-overlay';
    import {SweetModal} from 'sweet-modal-vue';
    import Multiselect from 'vue-multiselect';
    import 'vue-loading-overlay/dist/vue-loading.css';
    import Toastr from 'vue-toastr';
    import DatePicker from 'vue2-datepicker';
    import 'vue2-datepicker/index.css';
    import vueFilePond from 'vue-filepond';
    import 'filepond/dist/filepond.min.css';
    import 'filepond-plugin-image-preview/dist/filepond-plugin-image-preview.min.css';
    import FilePondPluginFileValidateType from 'filepond-plugin-file-validate-type';
    import FilePondPluginImagePreview from 'filepond-plugin-image-preview';

    const FilePond = vueFilePond(FilePondPluginFileValidateType, FilePondPluginImagePreview);

    require('vue-toastr/src/vue-toastr.scss');


    Vue.use(Toastr);

    Vue.use(Vue2Filters);


    export default {
        name: 'view-po-form',
        data: () => ({
            warehouses:[],
            uoms:[],
            can_approve_invoice:false,
            permissions:[],
            file_names:[],
            invoice_file:"",
            invoice:{
                amount:"",
                invoice_num:"",
                name:""
            },
            invoices: [],
            error_message:"",
            poExists: true,
            amountToBePaid:"",
            deliveryNote:"",
            fullfillment_date:"",
            lang: {
                days: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                months: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                pickers: ['next 7 days', 'next 30 days', 'previous 7 days', 'previous 30 days'],
                placeholder: {
                    date: 'Select Date',
                    dateRange: 'Select Date Range'
                }
            },
            payment_files:[],
            comments:"",
            comment:"",
            isLoading: false,
            fullPage: true,
            po_file:{},
            myFiles:[],
           inventory_items:[],
            purchase_order:{
                invoiced_amount:"",
                    "total_paid": 0,
                inventory_items:[],
                    "po_details": {
                             "po_number": "",
                            "status": "",
                            "notes": "",
                            "submitted_on": "",
                            "full_filled_on": "",
                            "name": "",
                            "supplier_name": "",
                            "id": 0,
                            "currency": "",
                            "user_id": 0,
                            "supplier_email": "",
                            irf_id:""
                    },
                    "items": [],
                    "taxes": [],
                    "po_comments": [],
                    "approvers": [],
                    "po_debits": [],
                    "invoices":[],

                    "can_approve_po": false,
                    "raised_by_current_user": true
            },
            purchase_order_settings:{
                invoice_upload:"",
                approvers_required_login:"",
                approve_by_lowest_approver:"",
                budget_approvers:"",
                minimum_required_approvers:"",
                payment_approver_id:"",
                use_po_templates:""
            },
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            var url_arr = location.href.split("/");
            this.getPurchaseOrderDetails(url_arr[4]);
            this.getInvoiceApprover();
            this.getPurchaseOrderSettings();
            this.getAllInventoryItems();
            this.getWarehouses();
            this.getUoMs();            
        },
        methods:{
          goBack(){
            // go to allPurchaseOrders
            location.replace("/allPurchaseOrders");
          },          
          getUoMs(){
            let self = this;

            axios.get('/getUoMs')
                .then(
                    function(response){
                      self.uoms = response.data;
                    }
                )
                .catch(
                    function(error){
                      console.log(error);
                    });
          },
          getWarehouses(){
            let self = this;

            axios.get('/getWarehouses')
                .then(
                    function(response){
                      self.warehouses = response.data;
                    }
                )
                .catch(
                    function(error){
                      console.log(error);
                    });
          },
            getAllInventoryItems(){
              let self = this;

              axios.get('/getAllInventoryItems')
                  .then(
                      function(response){
                        self.inventory_items = response.data.items;
                      }
                  )
                  .catch(
                      function(error){
                        console.log(error);
                      });
            },
            getPurchaseOrderSettings(){

                let self = this;

                axios.get('/getPurchaseOrderSettings')
                    .then(
                        function(response){

                            if(response.data != null){
                                self.purchase_order_settings = response.data;

                            }


                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },

            getInvoiceApprover(){
                let self = this;

                //this.isLoading = true;

                axios.get('/getInvoiceApprover')
                    .then(function (response){

                        self.isLoading = false;

                        self.can_approve_invoice = response.data.can_approve_invoice;


                    })
                    .catch(function (error) {
                        self.loading = false;
                        self.$toastr.e("An error occurred. Please try again");
                    });
            },
            savePaymentAttachments(){

                this.$refs.makePayments.close();

                let self = this;

                self.isLoading = true;

                if(this.myFiles.length > 0){

                    this.fileNames = [];

                    this.isLoading = true;


                    this.myFiles.forEach(function (myFile) {
                        let formData = new FormData();
                        formData.append('po_file', myFile);


                        axios.post("/uploadFile", formData, {
                            headers: {
                                'Content-Type': 'multipart/form-data'
                            }
                        }).then((response) => {


                            if(response.data.statusCode == 200){
                                self.payment_files.push(
                                    {
                                        fileUrl:response.data.fileUrl,
                                        fileName:response.data.fileName,
                                        fileSize:response.data.fileSize
                                    }
                                );

                                if(self.myFiles.length == self.payment_files.length){
                                    self.isLoading = false;
                                    self.submitPayment();
                                }
                            }
                            else{
                                self.isLoading = false;
                                self.$toastr.e("An error occurred. Please try again");
                            }
                        })
                            .catch(error => {
                                self.isLoading = false;
                                self.$toastr.e("An error occurred. Please try again");
                            })

                        //self.$vs.loading.close()
                    });

                }
                else{
                    this.submitPayment()
                }





            },
            handlePaymentFileSelected(files){

                let file_exists = [];

                this.myFiles = [];

                let self = this;

                files.forEach(function (file) {
                    if(!file_exists.includes(file.file.name)){
                        self.myFiles.push(file.file);
                        file_exists.push(file.file.name)
                    }
                })
            },

            openUploadInvoiceModal(){
                this.$refs.uploadInvoice.open();
            },
            uploadInvoice(){

                let self = this;

                self.isLoading = true;

                axios.post('/uploadInvoice', {
                    invoice_num:this.invoice.invoice_num,
                    amount:this.invoice.amount,
                    name: this.invoice.name,
                    po_id: this.purchase_order.po_details.id,
                    fileUrl: this.po_file.fileUrl,
                    fileName: this.po_file.fileName

                }).then(function (response) {

                    self.isLoading = false;

                    if(response.data.status_code == 200){

                        self.$toastr.s("Invoice uploaded successfully");

                        self.getPurchaseOrderDetails(self.purchase_order.po_details.id);

                    }
                    else{
                        self.$toastr.e(response.data.message);
                    }

                }).catch(function (error) {
                    self.isLoading = false;

                    self.$toastr.e("An error occurred. please try again");
                });
            },
            resendPO(purchase_order){
                this.purchase_order = purchase_order;
                this.$refs.resendPOToApprovers.open();
            },

            resendPOToApprover(){

                let self = this;

                this.$refs.resendPOToApprovers.close();

                this.isLoading = true;


                axios.post('/resendPOToApprover',this.purchase_order)
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){
                                self.$toastr.s("Success");
                            }
                            else{
                                self.$toastr.e(response.data.message);

                                self.error_message = response.data.message;
                            }

                        }
                    )
                    .catch(
                        function(error){

                            self.isLoading = false;


                        });

            },

            openCancelAndReviseModal(){

                this.error_message = "Do you want to cancel and revise purchase request ?";

                this.$refs.cancelAndRevisePO.open();
            },

            cancelAndRevisePO(){
                var self = this;

                this.$refs.cancelAndRevisePO.close();

                self.isLoading = true;


                axios.post('/cancelPO',{ id:this.purchase_order.po_details.id })
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){
                                location.replace("/purchaseOrder/copy/"+self.purchase_order.po_details.id);
                            }
                            else{
                                self.$refs.errorPO.open();
                                self.error_message = response.data.message;
                            }


                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },

            openDeletePOdialog(){

                this.$refs.archivePO.open();
            },


            deletePo() {
                let self = this;

                this.$refs.archivePO.close();

                this.isLoading = true;

                let post_param = {po_id: this.purchase_order.po_details.id};

                axios.post('/deletePo',post_param)
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){

                                self.$toastr.s("Success");

                                location.replace("/allPurchaseOrders");

                            }
                            else{
                                self.$toastr.s(response.data.message);

                                self.error_message = response.data.message;
                            }

                        }
                    )
                    .catch(
                        function(error){

                            self.isLoading = false;


                        });
            },

            openPaymentDialog(invoice){
                this.invoice = invoice;
                this.$refs.makePayments.open();
            },
            submitPayment(){
                this.$refs.makePayments.close();

                let self = this;

                let goodsData = {
                    invoice_id: this.invoice.id,
                    amount_paid: this.amountToBePaid,
                    comments: this.comments,
                    payment_files: this.payment_files,
                    po_id: this.purchase_order.po_details.id
                };

                axios.post('/payGoods', goodsData)
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){
                                self.$toastr.s("Success");
                                self.getPurchaseOrderDetails(self.purchase_order.po_details.id)
                            }
                            else {
                                self.$toastr.e(response.data.message);
                            }

                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            self.$toastr.e("An error ocurred. Please contact system admin");
                            console.log(error);
                        });



            },


            handleFileSelected(files){

                this.deliveryNote = files;



            },
            /*uploadDeliveryNote(){



                let self = this;


                if(this.deliveryNote != ""){

                    let deliveryNote = "";

                    this.isLoading = true;

                    let formData = new FormData();
                    formData.append('po_file', this.deliveryNote[0].file);

                    axios.post('/uploadFile',  formData, {
                        headers: {
                            'Content-Type': 'multipart/form-data'
                        }
                    })
                        .then(
                            function(response){


                                self.isLoading = false;

                                if(response.data.statusCode == 200){

                                    self.submitReceivedGoods(response.data.fileUrl)

                                }
                                else {
                                    self.$toastr.e(response.data.message);
                                }


                            }
                        )
                        .catch(
                            function(error){
                                self.isLoading = false;
                                self.$toastr.e("An error ocurred. Please contact system admin");
                                console.log(error);
                            })

                     //
                }
                else{
                    this.submitReceivedGoods("");
                }

            },*/

            submitReceivedGoods(){

                this.$refs.receiveItems.close();

                let goodsData = {
                    po_items: this.purchase_order.items,
                    fullfillment_date: this.fullfillment_date,
                    comments: this.comments,
                    po_id: this.purchase_order.po_details.id
                };

                console.log(goodsData);



                let self = this;

                axios.post('/receiveInventory', goodsData)
                    .then(
                        function(response){

                          console.log(response.data);

                            self.isLoading = false;

                            if(response.data.status_code == 200){
                                self.$toastr.s("Success");
                                self.getPurchaseOrderDetails(self.purchase_order.po_details.id)
                            }
                            else {
                                self.$toastr.e(response.data.message);
                            }

                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            self.$toastr.e("An error ocurred. Please contact system admin");
                            console.log(error);
                        });

            },
            openReceiveItemsModal(){
                this.$refs.receiveItems.open()
            },
            openApproveInvoiceModal(invoice){
                this.invoice = invoice;
                this.$refs.approveInvoice.open()
            },
            openDeclineInvoiceModal(invoice){
                this.invoice = invoice;
                this.$refs.declineInvoice.open()
            },

            openDeleteInvoiceModal(invoice){
                this.invoice = invoice;
                this.$refs.deleteInvoice.open()
            },


            openSendPoToSupplierModal(){
                this.$refs.sendPOToSupplier.open();
            },
            sendPoToSupplier(){
                this.$refs.sendPOToSupplier.close();

                let self = this;

                this.isLoading = true;

                axios.post('/sendEmailToSupplier', this.purchase_order.po_details )
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){
                                self.$toastr.s("Email sent");
                            }
                            else {
                                self.$toastr.e(response.data.message);
                            }


                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            self.$toastr.e("An error ocurred. Please contact system admin");
                            console.log(error);
                        });

            },
            openRejectModal(){
                this.$refs.rejectPO.open();
            },
            openApproveModal(){
                this.$refs.approvePO.open();
            },
            openCancelModal(){
                this.$refs.cancelPO.open();
            },
            approvePO(){
                this.$refs.approvePO.close();

                let self = this;

                this.isLoading = true;


                axios.post('/approvePo', this.purchase_order.po_details)
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){
                                self.$toastr.s("Invoice approved");
                                self.getPurchaseOrderDetails(self.purchase_order.po_details.id);
                            }
                            else {
                                self.$toastr.e(response.data.message);
                            }


                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            self.$toastr.e("An error ocurred. Please contact system admin");
                            console.log(error);
                        });


            },
            declineInvoice(){
                this.$refs.declineInvoice.close();

                let self = this;

                this.isLoading = true;

                this.invoice.approval_status = "Declined";

                axios.post('/updatePurchaseOrderInvoiceStatus', this.invoice)
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){

                                self.$toastr.s("Invoice declined");
                                self.getPurchaseOrderDetails(self.purchase_order.po_details.id);
                            }
                            else {
                                self.$toastr.e(response.data.message);
                            }


                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            self.$toastr.e("An error ocurred. Please contact system admin");
                            console.log(error);
                        });


            },
            deleteInvoice(){
                this.$refs.deleteInvoice.close();

                let self = this;

                this.isLoading = true;


                axios.post('/deleteInvoice', this.invoice)
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){

                                self.$toastr.s("Invoice declined");
                                self.getPurchaseOrderDetails(self.purchase_order.po_details.id);
                            }
                            else {
                                self.$toastr.e(response.data.message);
                            }


                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            self.$toastr.e("An error ocurred. Please contact system admin");
                            console.log(error);
                        });


            },
            approveInvoice(){

                let self = this;

                this.isLoading = true;

                this.$refs.approveInvoice.close();

                this.invoice.approval_status = "Aprroved";

                console.log(this.invoice);

                axios.post('/updatePurchaseOrderInvoiceStatus', this.invoice)
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){

                                self.$toastr.s("Invoice approved");
                                self.getPurchaseOrderDetails(self.purchase_order.po_details.id);
                            }
                            else {
                                self.$toastr.e(response.data.message);
                            }


                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            self.$toastr.e("An error ocurred. Please contact system admin");
                            console.log(error);
                        });


            },
            rejectPO(){
                this.$refs.rejectPO.close();

                let self = this;

                this.isLoading = true;

                axios.post('/rejectPO', this.purchase_order.po_details)
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){
                                self.$toastr.s("Purchase order rejected");
                                self.getPurchaseOrderDetails(self.purchase_order.po_details.id)
                            }
                            else {
                                self.$toastr.e(response.data.message);
                            }


                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            self.$toastr.e("An error ocurred. Please contact system admin");
                            console.log(error);
                        });
            },

            uploadInvoiceFile(){
                this.invoice_file = this.$refs.invoice_file.files[0];
            },
            uploadInvoiceFileToServer(){

                if(this.$refs.invoice_file.files.length > 0){
                    this.$refs.uploadInvoice.close();

                    let self = this;

                    this.isLoading = true;


                    let formData = new FormData();
                    formData.append('po_file', this.$refs.invoice_file.files[0]);

                    axios.post("/uploadFile", formData, {
                        headers: {
                            'Content-Type': 'multipart/form-data'
                        }
                    }).then((response) => {

                        if(response.data.statusCode == 200){

                            self.po_file.fileUrl = response.data.fileUrl;
                            self.po_file.fileName = response.data.fileName;
                            self.po_file.fileSize = response.data.fileSize;

                            self.uploadInvoice()
                        }
                        else{
                            self.isLoading = false;
                            self.$toastr.e("An error occurred. Please try again");
                        }
                    })
                        .catch(error => {
                            self.isLoading = false;
                            self.$toastr.e("An error occurred. Please try again");
                        })
                }
                else{
                    this.addCommentPO()
                }

            },
            uploadCommentFile(){

                if(this.$refs.comment_upload_file.files.length > 0){
                    let self = this;

                    this.isLoading = true;


                    let formData = new FormData();
                    formData.append('po_file', this.$refs.comment_upload_file.files[0]);

                    axios.post("/uploadFile", formData, {
                        headers: {
                            'Content-Type': 'multipart/form-data'
                        }
                    }).then((response) => {

                        if(response.data.statusCode == 200){

                            self.po_file.fileUrl = response.data.fileUrl;
                            self.po_file.fileName = response.data.fileName;
                            self.po_file.fileSize = response.data.fileSize;

                            self.addCommentPO()
                        }
                        else{
                            self.isLoading = false;
                            self.$toastr.e("An error occurred. Please try again");
                        }
                    })
                        .catch(error => {
                            self.isLoading = false;
                            self.$toastr.e("An error occurred. Please try again");
                        })
                }
                else{
                    this.addCommentPO()
                }

            },

            addCommentPO(){



                if(this.$refs.comment_upload_file.files.length > 0 || this.comment.trim() != ""){

                    let self = this;

                    this.isLoading = true;

                    axios.post('/addPOComment', {
                        id: this.purchase_order.po_details.id,
                        comment: this.comment,
                        comment_file: this.po_file
                    } )
                        .then(
                            function(response){

                                self.isLoading = false;

                                if(response.data.status_code == 200){
                                    self.comment = "";
                                    self.$toastr.s("Comment added!");

                                    location.replace("/poDetails/"+self.purchase_order.po_details.id);

                                }
                                else {
                                    self.$toastr.e(response.data.message);
                                }


                            }
                        )
                        .catch(
                            function(error){
                                self.isLoading = false;
                                self.$toastr.e("An error ocurred. Please contact system admin");

                            });

                }
                else{
                    alert("Add comment or file");
                }


            },
            cancelPO(){
                this.$refs.cancelPO.close();

                let self = this;

                this.isLoading = true;

                axios.post('/cancelPO', this.purchase_order.po_details)
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){
                                self.$toastr.s("Purchase order cancelled");
                                self.getPurchaseOrderDetails(self.purchase_order.po_details.id)
                            }
                            else {
                                self.$toastr.e(response.data.message);
                            }


                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            self.$toastr.e("An error ocurred. Please contact system admin");
                            console.log(error);
                        });
            },
            getPurchaseOrderDetails(po_id){
                let self = this;

                this.isLoading = true;

                axios.get('/getPoDetails/'+po_id)
                    .then(
                        function(response){


                            self.isLoading = false

                            if(response.data.status_code == 200){

                              //self.purchase_order = Object.assign({}, self.purchase_order, response.data)


                              //Vue.set(self.purchase_order, 'invoices', response.data.invoices);

                                self.purchase_order = response.data;
                                //self.invoices = response.data.invoices;
                                console.log(response.data.invoices)

                            }
                            else {
                                self.poExists = false;
                            }

                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false
                            console.log(error);
                        });
            },
        },
        components: {
            Loading,
            SweetModal,
            Multiselect,
            DatePicker,
            FilePond
        },
        watch:{



        },
        computed: {
            // a computed getter

            netTotal(){
                return this.grossAmount + this.total_tax_rates;
            },


            grossAmount(){

                let fixed_amount = 0;

                this.purchase_order.items.forEach(function(po_item){
                    fixed_amount = fixed_amount + (po_item.qty * po_item.unit_price);
                });

                return fixed_amount;
            },

            total_tax_rates(){

                var self = this;

                let total = 0;

                //self.total_tax_rates = 0;

                this.purchase_order.items.forEach(function(po_item){

                    if(!isNaN(po_item.value) && po_item.value > 0){

                        let tax = (po_item.value / 100) * (po_item.qty * po_item.unit_price);

                        total = total + tax;

                    }

                });

                return total;
            },
            total() {

                let sum = 0;

                this.purchase_order.items.forEach(function (po_item) {
                    if(po_item.unit_price > 0 && po_item.qty > 0)
                    sum += po_item.unit_price * po_item.qty;
                });

                return sum;
            }
        }
    }
</script>
