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
                                <h5 style="font-weight: 700;">Footer Text:</h5>
                            </div>
                            <div class="col-md-5">
                                <textarea class="form-control" style="width: 100%;" cols="5" v-model="pdf_settings.footer_text">

                                </textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <hr/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-7">
                                <h5 style="font-weight: 700;">Show Budget On PDF :</h5>
                            </div>
                            <div class="col-md-5">
                                <input type="checkbox" name="budget_on_pdf" true-value="yes" false-value="no" class="form-control pull-right"  v-model="pdf_settings.budget_on_pdf"  />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <hr/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-7">
                                <h5 style="font-weight: 700;">Show Tax Field On PDF:</h5>
                            </div>
                            <div class="col-md-5">
                                <input type="checkbox" name="tax_on_pdf" true-value="yes" false-value="no" class="form-control pull-right"  v-model="pdf_settings.tax_on_pdf"  />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <hr/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-7">
                                <h5 style="font-weight: 700;">Show Company Name On PDF:</h5>
                            </div>
                            <div class="col-md-5">
                                <input type="checkbox"  true-value="yes" false-value="no" name="company_name_on_pdf"  class="form-control pull-right"  v-model="pdf_settings.company_name_on_pdf"  />
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <hr/>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-7">
                                <h5 style="font-weight: 700;">Show Requester On PDF: </h5>
                            </div>
                            <div class="col-md-5">
                                <input type="checkbox"  true-value="yes" false-value="no" name="requester_on_pdf"  class="form-control pull-right"  v-model="pdf_settings.requester_on_pdf"  />
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <hr/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-7">
                                <h5 style="font-weight: 700;">Show Payment Status On PDF: </h5>
                            </div>
                            <div class="col-md-5">
                                <input type="checkbox"  true-value="yes" false-value="no" name="payment_status_on_pdf"  class="form-control pull-right"  v-model="pdf_settings.payment_status_on_pdf"  />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <hr/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-7">
                                <h5 style="font-weight: 700;">Show Department On PDF: </h5>
                            </div>
                            <div class="col-md-5">
                                <input type="checkbox"  true-value="yes" false-value="no" name="department_on_pdf"  class="form-control pull-right"  v-model="pdf_settings.department_on_pdf"  />
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <hr/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-7">
                                <h5 style="font-weight: 700;">Show Fulfillment Status On PDF: </h5>
                            </div>
                            <div class="col-md-5">
                                <input type="checkbox"  true-value="yes" false-value="no" name="fullfilment_on_pdf"  class="form-control pull-right"  v-model="pdf_settings.fullfilment_on_pdf"  />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <hr/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-7">
                                <h5 style="font-weight: 700;">Show Purchase Order Status On PDF:</h5>
                            </div>
                            <div class="col-md-5">
                                <input type="checkbox"  true-value="yes" false-value="no" name="budget_approvers"  class="form-control pull-right"  v-model="pdf_settings.purchase_order_on_pdf"  />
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
            pdf_settings:{
                footer_text:"",
                company_name_on_pdf:"",
                budget_on_pdf:"",
                tax_on_pdf:"",
                requester_on_pdf:"",
                payment_status_on_pdf:"",
                department_on_pdf:"",
                fullfilment_on_pdf:"",
                purchase_order_on_pdf:""

            },

            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted(){
            this.getPDFSettings();
        },
        methods:{
            getPDFSettings(){

                var self = this;

                axios.get('/getPDFSettings')
                    .then(
                        function(response){

                            if(response.data != null){
                                self.pdf_settings = response.data;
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
                        self.savePDFSettings();
                    }

                });
            },
            savePDFSettings(){
                var self = this;

                self.isLoading = true;

                if(this.pdf_settings.company_name_on_pdf != "yes"){
                    this.pdf_settings.company_name_on_pdf = "no";
                }

                if(this.pdf_settings.budget_on_pdf != "yes"){
                    this.pdf_settings.budget_on_pdf = "no";
                }

                if(this.pdf_settings.tax_on_pdf != "yes"){
                    this.pdf_settings.tax_on_pdf = "no";
                }

                if(this.pdf_settings.requester_on_pdf != "yes"){
                    this.pdf_settings.requester_on_pdf = "no";
                }

                if(this.pdf_settings.payment_status_on_pdf != "yes"){
                    this.pdf_settings.payment_status_on_pdf = "no";
                }

                if(this.pdf_settings.department_on_pdf != "yes"){
                    this.pdf_settings.department_on_pdf = "no";
                }

                if(this.pdf_settings.fullfilment_on_pdf != "yes"){
                    this.pdf_settings.fullfilment_on_pdf = "no";
                }

                if(this.pdf_settings.purchase_order_on_pdf != "yes"){
                    this.pdf_settings.purchase_order_on_pdf = "no";
                }


                axios.post('/savePDFSettings',this.pdf_settings).then(function (response){


                    self.isLoading = false;

                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                        self.getPDFSettings();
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
