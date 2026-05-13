<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>


        <form action="#" v-on:submit.prevent="validateBeforeSubmit" class="form-horizontal" method="post">

            <input type="hidden" name="_token" :value="csrf" />

            <div class="form-body">

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">

                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Supplier Name:</b></label>
                            <div class="col-md-4">
                                <input v-validate="'required'" type="text" class="form-control" placeholder="" name="supplier_name" id="supplier_name" v-model="supplier.supplier_name">
                                <span class="text text-danger">{{ errors.first('supplier_name') }}</span>
                            </div>
                            <div class="col-md-3">

                            </div>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">

                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Email Address: </b></label>
                            <div class="col-md-4">
                                <input type="email" class="form-control " placeholder="" name="email_address" id="email_address" v-model="supplier.email_address">

                            </div>
                    <div class="col-md-3">

                    </div>
                        </div>
                    </div>

                    <!--/span-->
                </div>
                <!--/row-->
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">

                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Phone number: </b></label>
                            <div class="col-md-4">
                                <input type="text" class="form-control" placeholder="" name="phone_number" id="phone_number" v-model="supplier.phone_number">

                            </div>
                            <div class="col-md-3">

                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Tax number:</b> </label>
                            <div class="col-md-4">
                                <input type="text" class="form-control" v-validate="'required'"   placeholder="" name="tax number" id="kra_pin" v-model="supplier.kra_pin" >
                                <span class="text text-danger">{{ errors.first('tax number') }}</span>
                            </div>
                            <div class="col-md-3">

                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Payment Details: </b></label>
                            <div class="col-md-4">
                                <textarea class="form-control" rows="5" name="payment_details" id="payment_details" v-model="supplier.payment_details" ></textarea>
                            </div>
                            <div class="col-md-3">

                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Pin Certificate:</b> </label>
                            <div class="col-md-4">
                                <input type="file" v-validate="'required'"   name="pin certificate" class="form-control" placeholder=""  ref="pin_certificate"  v-on:change="handleFileUpload('pin_certificate')" >
                                <span class="text text-danger">{{ errors.first('pin certificate') }}</span>
                            </div>
                            <div class="col-md-3">

                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Supplier registration form:</b> </label>
                            <div class="col-md-4">
                                <input type="file" v-validate="'required'"  class="form-control"  placeholder="" name="srf document" ref="srf" v-on:change="handleFileUpload('srf')" >
                                <span class="text text-danger">{{ errors.first('srf document') }}</span>
                            </div>
                            <div class="col-md-3">

                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Certificate of registration / Business name registration:</b> </label>
                            <div class="col-md-4">
                                <input type="file"   class="form-control" placeholder="" name="certificate of registration" ref="certificate_of_registration" v-on:change="handleFileUpload('certificate_of_registration')"   >
                                <span class="text text-danger">{{ errors.first('certificate of registration') }}</span>
                            </div>
                            <div class="col-md-3">

                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Directors ID:</b> </label>
                            <div class="col-md-4">
                                <input type="file"   class="form-control"  placeholder="" name="director's identification " ref="directors_id" v-on:change="handleFileUpload('directors_id')" >
                                <span class="text text-danger">{{ errors.first('directors identification') }}</span>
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
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-success pull-right">Submit</button>

                    </div>
                </div>
            </div>
        </form>



    </div>
</template>

<script>

    import Multiselect from 'vue-multiselect';
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    export default {
        name: 'create-supplier-form',
        data: () => ({
            pin_certificate:"",
            certificate_of_registration:"",
            directors_id:"",
            srf:"",
            comments:"",
            supplier:{
                supplier_name:"",
                email_address:"",
                phone_number:"",
                kra_pin:"",
                payment_details:"",
                department_type:"",
                departments:[],
            },
            selected_departments:[],
            isLoading: false,
            fullPage: true,
            departments:[],
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getDepartments()
        },
        methods:{



            handleFileUpload(file_name){
                if(file_name == "pin_certificate"){
                    this.pin_certificate = this.$refs.pin_certificate.files[0];
                }
                else if(file_name == "certificate_of_registration"){
                    this.certificate_of_registration = this.$refs.certificate_of_registration.files[0];
                }
                else if(file_name == "directors_id"){
                    this.directors_id = this.$refs.directors_id.files[0];
                }
                else if(file_name == "srf"){
                    this.srf = this.$refs.srf.files[0];
                }
            },
            getDepartments(){
                var self = this;

                axios.get('/getAllDepartmentsJson')
                    .then(
                        function(response){

                            self.departments = response.data;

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
                        self.saveSupplier();
                    }

                    //alert('Correct them errors!');
                });
            },
            saveSupplier(){

                var self = this;

                self.isLoading = true;

                let formData = new FormData();

                formData.append('pin_certificate', this.pin_certificate);
                formData.append('certificate_of_registration', this.certificate_of_registration);
                formData.append('directors_id', this.directors_id);
                formData.append('srf', this.srf);
                formData.append('supplier_name', this.supplier.supplier_name );
                formData.append("email_address", this.supplier.email_address);
                formData.append('phone_number', this.supplier.phone_number);
                formData.append('kra_pin', this.supplier.kra_pin);
                formData.append('payment_details', this.supplier.payment_details);


                axios.post('/createTempSupplier',formData,{
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                }).then(function (response){




                    self.isLoading = false;

                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");
                        location.replace('/allPurchaseOrders');
                    }
                    else{
                        self.$toastr.e(response.data.message);
                    }

                }).catch(function (error) {

                    self.isLoading = false;

                    console.log(error);

                    self.$toastr.e("An error occurred. Please try again.");
                })
            }
        },
        components:{
            Loading,
            Multiselect
        }
    }
</script>
