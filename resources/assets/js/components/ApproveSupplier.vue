<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>


            <div class="form-body">

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">

                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Supplier Name:</b></label>
                            <div class="col-md-4">
                                {{ supplier.supplier_name }}
                            </div>
                            <div class="col-md-3">

                            </div>
                        </div>
                    </div>

                </div>
                <hr/>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">

                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Email Address:</b></label>
                            <div class="col-md-4">
                               {{ supplier.email_address }}
                            </div>
                            <div class="col-md-3">

                            </div>
                        </div>
                    </div>

                    <!--/span-->
                </div>
                <hr/>
                <!--/row-->
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">

                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Phone number:</b></label>
                            <div class="col-md-4">
                                {{ supplier.phone_number }}
                            </div>
                            <div class="col-md-3">

                            </div>
                        </div>
                    </div>
                </div>
                <hr/>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Tax number:</b> </label>
                            <div class="col-md-4">
                                {{ supplier.kra_pin }}
                            </div>
                            <div class="col-md-3">

                            </div>
                        </div>
                    </div>
                </div>
                <hr/>

                <div class="row">

                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Payment Details:</b></label>
                            <div class="col-md-4">
                                {{ supplier.payment_details }}
                            </div>
                            <div class="col-md-3">

                            </div>
                        </div>
                    </div>
                </div>
                <hr/>
                <div class="row">

                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Pin Certificate:</b></label>
                            <div class="col-md-4">
                                <a style="text-decoration: underline;" target="_blank" :href="supplier.tax_pin_url">{{ supplier.tax_pin_url }}</a>
                            </div>
                            <div class="col-md-3">

                            </div>
                        </div>
                    </div>
                </div>
                <hr/>
                <div class="row">

                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Certificate of registration / Business name registration:</b></label>
                            <div class="col-md-4">
                                <a style="text-decoration: underline;" target="_blank" :href="supplier.cert_of_registration_url">{{ supplier.cert_of_registration_url }}</a>
                            </div>
                            <div class="col-md-3">

                            </div>
                        </div>
                    </div>
                </div>
                <hr/>
                <div class="row">

                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Directors ID:</b></label>
                            <div class="col-md-4">
                                <a style="text-decoration: underline;" target="_blank" :href="supplier.identification_url">{{ supplier.identification_url }}</a>
                            </div>
                            <div class="col-md-3">

                            </div>
                        </div>
                    </div>
                </div>
                <hr/>
                <div class="row">

                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Supplier registration form:</b></label>
                            <div class="col-md-4">
                                <a style="text-decoration: underline;" target="_blank" :href="supplier.srf_url">{{ supplier.srf_url }}</a>
                            </div>
                            <div class="col-md-3">

                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <hr>
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-3">

                    </div>
                    <div class="col-md-6 text-center">
                        <button type="button" class="btn btn-danger" @click="openDeclineSupplierModal">Decline</button>
                        <button type="button" class="btn btn-success " @click="openApproveSupplierModal">Approve</button>

                    </div>
                    <div class="col-md-3">

                    </div>
                </div>
            </div>

        <sweet-modal ref="confirmSupplierApproval"  icon="warning" >

            <div class="row">
                <div class="col-md-12">
                    Confirm '{{ supplier.supplier_name }}'  addition to supplier's database?
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <hr/>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button v-on:click="confirmApproval" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue </button>
                    </div>
                </div>
            </div>

        </sweet-modal>

        <sweet-modal ref="declineSupplierApproval"    title="Decline supplier addition" >

            <form method="post" v-on:submit.prevent="declineSupplierApproval" action="#">
                <div class="row">
                    <div class="col-md-12">

                        <div class="form-group">
                            <label>Add comments</label> <br/>
                        <textarea style="width: 100%;" rows="8" class="form-control" v-model="comments" required>

                        </textarea>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <hr/>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div style="text-align: center;">
                            <button type="submit" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Submit </button>
                        </div>
                    </div>
                </div>
            </form>

        </sweet-modal>

        <sweet-modal ref="successApprovedSupplier" icon="success">
            Supplier approved
        </sweet-modal>

        <sweet-modal ref="errorMessage" icon="error">
            {{ errorMessage }}
        </sweet-modal>
    </div>
</template>

<script>

    import {SweetModal} from 'sweet-modal-vue'
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    export default {
        name: 'edit-supplier-form',
        data: () => ({
            supplier:{
                supplier_name:"",
                email_address:"",
                phone_number:"",
                kra_pin:"",
                payment_details:"",
                tax_pin_url:"",
                cert_of_registration_url:"",
                identification_url:"",
                srf_url:""
            },
            comments:"",
            departments:[],
            isLoading: false,
            fullPage: true,
            supplier_details:[],
            errorMessage:"",
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {

            var url_arr = location.href.split("/");

            this.getSupplierDetails(url_arr[4]);

        },
        components:{
            SweetModal,
            Loading
        },
        methods:{
            openDeclineSupplierModal(){
                this.$refs.declineSupplierApproval.open();
            },

            openApproveSupplierModal(){
                this.$refs.confirmSupplierApproval.open();
            },

            confirmApproval(){
                let self = this;

                this.isLoading = true;

                this.$refs.confirmSupplierApproval.close();

                axios.post('/approveSupplier', this.supplier).then(function (response) {

                    self.isLoading = false;

                    if(response.data.status_code == 200){
                        self.$refs.successApprovedSupplier.open();

                        location.replace("/allSuppliers");
                    }
                    else{
                        self.errorMessage = response.data.message;
                        self.$refs.errorMessage.open();
                    }

                })
                    .catch(function (error) {

                        self.isLoading = false;

                        console.log(error);
                    });

            },

            declineSupplierApproval(){
                let self = this;

                this.isLoading = true;

                this.$refs.declineSupplierApproval.close();

                this.supplier.comments = this.comments;

                axios.post('/declineSupplier', this.supplier).then(function (response) {

                    self.isLoading = false;

                    if(response.data.status_code == 200){
                        self.$refs.successdeletedsupplierentry.open();

                        location.replace("/allSuppliers");
                    }

                })
                    .catch(function (error) {

                        self.isLoading = false;

                        console.log(error);
                    });
            },
            getSupplierDetails(supplier_id){
                var self = this;

                axios.get('/getSupplierDetails/'+supplier_id)
                    .then(
                        function(response){

                            self.supplier = response.data;


                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
        }
    }
</script>