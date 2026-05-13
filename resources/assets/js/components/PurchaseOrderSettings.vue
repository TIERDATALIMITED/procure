<template>
    <div >
        <loading :active.sync="isLoading"
                 :can-cancel="false"

                 :is-full-page="fullPage"></loading>

        <form action="#" v-on:submit.prevent="validateBeforeSubmit" class="form-horizontal" method="post" enctype="multipart/form-data">

            <div class="form-body">

                <div class="row">
                    <div class="col-md-7">

                        <div class="row">
                            <div class="col-md-7">
                                <h5 style="font-weight: 700;">Disable invoice upload:</h5>
                            </div>
                            <div class="col-md-5">
                                <input type="checkbox" name="invoice_upload" true-value="yes" false-value="no" class="form-control pull-right"  v-model="purchase_order.invoice_upload"  />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <hr/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-7">
                                <h5 style="font-weight: 700;">Approvers Required Login:</h5>
                            </div>
                            <div class="col-md-5">
                                <input type="checkbox" name="approvers_required_login" true-value="yes" false-value="no" class="form-control pull-right"  v-model="purchase_order.approvers_required_login"  />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <hr/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-7">
                                <h5 style="font-weight: 700;">Manually approve by the lowest available approvers:</h5>
                            </div>
                            <div class="col-md-5">
                                <input type="checkbox"  true-value="yes" false-value="no" name="approve_by_lowest_approver"  class="form-control pull-right"  v-model="purchase_order.approve_by_lowest_approver"  />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <hr/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-7">
                                <h5 style="font-weight: 700;">Enable recurring purchase order:</h5>
                            </div>
                            <div class="col-md-5">
                                <input type="checkbox"  true-value="yes" false-value="no" name="recurring_purchase_order"  class="form-control pull-right"  v-model="purchase_order.recurring_purchase_order"  />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <hr/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-7">
                                <h5 style="font-weight: 700;">Use purchase order template:</h5>
                            </div>
                            <div class="col-md-5">
                                <input type="checkbox"  true-value="yes" false-value="no" name="use_po_templates"  class="form-control pull-right"  v-model="purchase_order.use_po_templates"  />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <hr/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-7">
                                <h5 style="font-weight: 700;">Use approval workflows:</h5>
                            </div>
                            <div class="col-md-5">
                                <input type="checkbox"  true-value="yes" false-value="no" name="use_po_templates"  class="form-control pull-right"  v-model="purchase_order.use_approval_workflows"  />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <hr/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-7">
                                <h5 style="font-weight: 700;">Use budget approvers:</h5>
                            </div>
                            <div class="col-md-5">
                                <input type="checkbox"  true-value="yes" false-value="no" name="budget_approvers"  class="form-control pull-right"  v-model="purchase_order.budget_approvers"  />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <hr/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-7">
                                <h5 style="font-weight: 700;">Post on quickbooks after approval:</h5>
                            </div>
                            <div class="col-md-5">
                                <input type="checkbox"  true-value="yes" false-value="no" name="post_on_qb"  class="form-control pull-right"  v-model="purchase_order.post_on_qb"  />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <hr/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-7">
                                <h5 style="font-weight: 700;">Minimum required approvers:</h5>
                            </div>
                            <div class="col-md-5">
                                <input type="text"   name="minimum_required_approvers"  class="form-control"  v-model="purchase_order.minimum_required_approvers"  />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <hr/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-7">
                                <h5 style="font-weight: 700;">Payments approver:</h5>
                            </div>
                            <div class="col-md-5">

                                <select class="form-control" v-model="purchase_order.payment_approver_id">
                                        <option value=""> -- Select -- </option>
                                        <option :value="user.id" v-for="user in finance_users"> {{ user.name }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">


                    </div>
                </div>


            </div>
            <hr>
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-success pull-right">Update</button>

                    </div>
                </div>
            </div>
        </form>
    </div>
</template>

<script>

    import Toastr from 'vue-toastr';
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    require('vue-toastr/src/vue-toastr.scss');
    export default {
        name: 'purchase-order-settings-form',
        data: () => ({
            isLoading: false,
            fullPage: true,
            purchase_order:{
                invoice_upload:"",
                approvers_required_login:"",
                approve_by_lowest_approver:"",
                budget_approvers:"",
                minimum_required_approvers:"",
                payment_approver_id:"",
                use_po_templates:"",
                recurring_purchase_order:"",
                post_on_qb:""
            },
            finance_users:[],

            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted(){
            this.getPurchaseOrderSettings();
            this.getUsersByRole();
        },
        methods:{

            getUsersByRole(){
                let self = this;

                axios.get('/getUsersByRole/Finance')
                    .then(
                        function(response){

                            self.finance_users = response.data;


                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            getPurchaseOrderSettings(){

                var self = this;

                axios.get('/getPurchaseOrderSettings')
                    .then(
                        function(response){

                            if(response.data != null){
                                self.purchase_order = response.data;

                            }


                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            validateBeforeSubmit(){
                var self = this;

                this.$validator.validateAll().then((result) => {
                    if (result){
                        self.savePurchaseOrderSettings();
                    }

                });
            },
            savePurchaseOrderSettings(){
                var self = this;

                self.isLoading = true;

                if(this.purchase_order.invoice_upload != "yes"){
                    this.purchase_order.invoice_upload = "no";
                }

                if(this.purchase_order.approvers_required_login != "yes"){
                    this.purchase_order.approvers_required_login = "no";
                }

                if(this.purchase_order.approve_by_lowest_approver != "yes"){
                    this.purchase_order.approve_by_lowest_approver = "no";
                }

                if(this.purchase_order.budget_approvers != "yes"){
                    this.purchase_order.budget_approvers = "no";
                }

                if(this.purchase_order.use_po_templates != "yes"){
                    this.purchase_order.use_po_templates = "no";
                }

                if(this.purchase_order.use_approval_workflows != "yes"){
                    this.purchase_order.use_approval_workflows = "no";
                }

                if(this.purchase_order.recurring_purchase_order != "yes"){
                    this.purchase_order.recurring_purchase_order = "no";
                }

                if(this.purchase_order.post_on_qb != "yes"){
                    this.purchase_order.post_on_qb = "no";
                }

                axios.post('/savePurchaseOrderSettings',this.purchase_order).then(function (response){


                    self.isLoading = false;

                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                    }
                    else{
                        self.$toastr.e(response.data.message);
                    }


                }).catch(function (error) {

                    self.isLoading = false;

                    self.$toastr.e("An error occurred. Please try again.");
                })
            }
        },
        components:{
            Loading
        }
    }
</script>
