<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

        <form action="#" v-on:submit.prevent="validateBeforeSubmit" class="form-horizontal"  enctype="multipart/form-data"method="post">

            <input type="hidden" name="_token" :value="csrf" />

            <div class="form-body">

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">

                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Supplier Name:</b></label>
                            <div class="col-md-4">
                                <input v-validate="'required'" type="text" class="form-control" placeholder="" name="supplier_name" id="supplier_name" v-model="supplier.supplier_name">
                                <span class="label label-danger">{{ errors.first('supplier_name') }}</span>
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
                                <input type="text" class="form-control" placeholder="" name="kra_pin" id="kra_pin" v-model="supplier.kra_pin" >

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
                                <textarea class="form-control" rows="5" name="payment_details" id="payment_details" v-model="supplier.payment_details"></textarea>
                            </div>
                            <div class="col-md-3">

                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Department: </b></label>
                            <div class="col-md-4">
                                <select  class="form-control" name="department_type" v-model="supplier.department_type">
                                    <option value="all"> All </option>
                                    <option  value="specific"> Specific</option>
                                </select>

                                <br/>

                                <div v-show="supplier.department_type == 'specific'" class="list-group" style="margin-top: 20px;">

                                    <a style="margin-bottom: 0px;padding-bottom: 0px;"  v-for="department in departments"  class="list-group-item list-group-item-action flex-column align-items-start">
                                        <div class="d-flex w-100 justify-content-between">

                                            <v-checkbox
                                                    class="ma-0 pa-0"
                                                    :value="department.department_id"
                                                    v-model="supplier.departments"
                                                    :label="department.department_name"
                                            ></v-checkbox>
                                        </div>
                                    </a>
                                </div>

                            </div>
                            <div class="col-md-2">

                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">

                    <div class="col-md-12">
                        <div class="form-group row" style="margin-bottom: 10px;" v-for="custom_field in custom_fields">
                            <label  class="control-label text-right col-md-3 col-md-offset-3"><strong>{{ custom_field.label}}</strong></label> <br/>
                            <div class="col-md-4" >
                                <select class="form-control" v-if="custom_field.type == 'select'" v-model="custom_field_values[''+custom_field.model]">
                                    <option value=""> -- Select -- </option>
                                    <option v-for="field_value in custom_field.values"> {{ field_value }}</option>
                                </select>
                                <input v-else-if="custom_field.type == 'input'" class="form-control" v-model="custom_field_values[''+custom_field.model]"  />

                                <textarea style="width: 100%;" rows="6" v-else-if="custom_field.type == 'textarea'" v-model="custom_field_values[custom_field.model]" class="form-control" ></textarea>

                                <date-picker v-else-if="custom_field.type == 'date'"  style="width: 100%;" :lang="lang" v-model="custom_field_values[''+custom_field.model]" valueType="format" :first-day-of-week="1"></date-picker>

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
            custom_field_values:{},
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getDepartments();
            this.getSupplierCustomSchemaFields();
        },
        methods:{
            getSupplierCustomSchemaFields(){
                let self = this;

                axios.get('/getSupplierCustomSchemaFields')
                    .then(
                        function(response){

                            self.custom_fields = response.data;

                            for(var i = 0; i < self.custom_fields.length; i++ ){

                                let customField = self.custom_fields[i];

                                let custom_field_value = {};
                                custom_field_value[customField.model] = "";

                                self.$set(self.custom_field_values, customField.model, "");
                            }


                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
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

                let self = this;

                self.isLoading = true;

                this.supplier.additional_fields = this.custom_field_values;

                axios.post('/createSupplier',this.supplier).then(function (response){

                    self.isLoading = false;

                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");
                        location.replace('/allSuppliers');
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
