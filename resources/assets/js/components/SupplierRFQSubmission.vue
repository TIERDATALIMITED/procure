<template>
    <div>
        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>



        <form action="#" v-on:submit.prevent="checkIfRFQHasBeenPaid"   class="form-horizontal" method="post"  enctype="multipart/form-data">

            <input type="hidden" name="_token" :value="csrf" />

            <div class="form-body">

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><strong> Name:</strong> </label> <br/> {{ rfq.rfq_name }}

                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><strong> Start date:</strong> </label> <br/> {{ rfq.start_date }}

                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><strong> Closing date:</strong> </label> <br/> {{ rfq.closing_date }}

                                        </div>
                                    </div>
                                </div>
                                <br/>

                                <div class="row">

                                    <div class="col-md-4">
                                        <label><strong> Payment status:</strong> </label> <br/>
                                        <span class="badge badge-success" v-if="rfq.payment_status == 'paid'">Paid</span>
                                        <span v-else class="badge badge-warning">Not paid</span>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><strong> RFQ Type:</strong> </label> <br/> {{ rfq.rfq_type }}

                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><strong> RFQ Fee:</strong> </label> <br/> {{ rfq.currency }} {{ rfq.fee }}

                                        </div>
                                    </div>
                                </div>
                                <br/>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label><strong> Notes:</strong> </label> <br/> {{ rfq.notes }}

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>



                        <br/>
                        <br/>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Products/Services</h4>

                                <p class="help-block"> Please select all that is applicable and specify the price in the cost column</p>

                                <fieldset  class="custom-border" v-for="(products, category, index) in rfq.products">
                                    <legend class="custom-border">
                                        {{ category }}
                                    </legend>


                                    <v-data-table
                                            select-all
                                            v-model="products_selected"
                                            :headers="headers"
                                            :items="products"
                                            item-key="id"
                                            :rows-per-page-items="rowsPerPageItems"
                                    >
                                        <template slot="items" slot-scope="props">
                                            <td>
                                                <v-checkbox
                                                        v-model="props.selected"
                                                        primary
                                                ></v-checkbox>
                                            </td>
                                            <td>
                                                {{ props.item.product_name }}
                                            </td>

                                            <td>
                                                {{ props.item.qty }}
                                            </td>

                                            <td>
                                                <input type="number" class="form-control" v-model="props.item.cost" />
                                            </td>


                                        </template>
                                    </v-data-table>

                                </fieldset>



                            </div>
                        </div>


                        <br/>
                        <br/>

                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Additional Information</h4>

                                <div class="form-group row" v-for="field in schema.fields">
                                    <label class="col-md-3 float-right" ><strong>{{ field.label}}</strong></label>
                                    <div class="col-md-4">
                                        <select class="form-control" v-if="field.type == 'select'" v-model="custom_field_values[''+field.model]">
                                            <option value=""> -- Select -- </option>
                                            <option :value="field_value" v-for="field_value in field.values"> {{ field_value }}</option>
                                        </select>
                                        <input v-else-if="field.type == 'input'" type="text" class="form-control" v-model="custom_field_values[''+field.model]"  />

                                        <textarea style="width: 100%;" rows="6" v-else-if="field.type == 'textarea'" class="form-control" v-model="custom_field_values[''+field.model]" ></textarea>

                                    </div>
                                    <div class="col-md-5">

                                    </div>

                                </div>
                            </div>
                        </div>
                        <br/>
                        <br/>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Please include the following attachments as specified below</h4>

                                <div class="row">
                                    <div class="col-md-4">
                                        <ul style="list-style-type: none;">
                                            <li v-for="(attachment,index ) in rfq.attachments">
                                                <div class="form-group">
                                                    <label>{{ attachment.attachment_name }}</label> <br/>


                                                    <file-pond
                                                            @updatefiles="handleFileSelected"
                                                            v-bind:instantUpload="false"
                                                            class-name="file-upload"
                                                            style="cursor: pointer"
                                                            ref="poFiles"
                                                            label-idle="Please select to add documents"
                                                            v-bind:allow-multiple="false"
                                                            v-bind:max-files="20"
                                                            v-bind:files="myFiles"
                                                    />
                                                </div>
                                            </li>
                                        </ul>
                                    </div>

                                </div>
                            </div>
                        </div>


                        <br/>
                        <br/>

                        <div class="row">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-danger float-right">Submit</button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>

        <sweet-modal ref="addMpesaNumber" title="Add mpesa number" >
            <form action="#" class="form-horizontal" v-on:submit.prevent="makePayment" method="post">
                <input type="hidden" name="_token" :value="csrf">

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="control-label">Phone number</label>
                            <div >
                                <input type="text" class="form-control" v-model="mpesa_phone_number" required name="mpesa_phone_number" placeholder="">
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
    import vueFilePond from 'vue-filepond';
    import 'filepond/dist/filepond.min.css';
    import 'filepond-plugin-image-preview/dist/filepond-plugin-image-preview.min.css';
    import FilePondPluginFileValidateType from 'filepond-plugin-file-validate-type';
    import FilePondPluginImagePreview from 'filepond-plugin-image-preview';
    import DatePicker from 'vue2-datepicker';
    //import VueFormGenerator from "vue-form-generator";

    //import 'vue-form-generator/dist/vfg.css'





    import 'vue2-datepicker/index.css';

    const FilePond = vueFilePond(FilePondPluginFileValidateType, FilePondPluginImagePreview);

    require('vue-toastr/src/vue-toastr.scss');


    Vue.use(Toastr);

    Vue.use(Vue2Filters);


    export default {
        name: "CreateRFQ",
        data: () => ({
            custom_field_values:{},
            rfq:{
                rfq_name:"",
                start_date:"",
                closing_date:"",
                currency:"",
                rfq_type:"",
                notes:"",
                fee:0,
                document_fees:0,
                documents:[],
                products:[],
                attachments:[]

            },
            model: {
                id: 1,
                name: 'John Doe',
                password: 'J0hnD03!x4',
                skills: ['Javascript', 'VueJS'],
                email: 'john.doe@gmail.com',
                status: true
            },
            products_selected:[],
            headers: [
                { text: 'Product Name', value: 'name' , sortable: false},
                { text: 'Qty', value: 'qty' , sortable: false},
                { text: 'Cost', value: 'cost', sortable: false },
            ],
            isLoading: false,
            fullPage: true,
            rfq_id:"",
            myFiles:[],
            mpesa_phone_number:"",
            formOptions: {
                validateAfterLoad: true,
                validateAfterChanged: true,
                validateAsync: true
            },
            schema:{
                fields:[]
            },
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {


            let url_arr = location.href.split("/");
            this.rfq_id = url_arr[4];
            this.getRFQDetails();
            this.getRFQSchemaFields();
        },
        methods:{
            getRFQSchemaFields(){
                let self = this;

                axios.get('/getRFQSchemaFields')
                    .then(
                        function(response){
                            self.schema = response.data

                            self.schema.forEach(function (customField) {

                                self.custom_field_values[customField.model] = "";


                            })
                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            getRFQDetails(){
                let self = this;

                axios.get('/getRFQDetails/'+this.rfq_id)
                    .then(
                        function(response){
                            self.rfq = response.data


                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },

            handleFileSelected(files){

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

            saveAttachments(){


                let self = this;

                if(this.myFiles.length > 0){

                    this.fileNames = [];

                    this.isLoading = true;

                    self.rfq.attachments = [];


                    this.myFiles.forEach(function (myFile) {
                        let formData = new FormData();
                        formData.append('po_file', myFile);


                        axios.post("/uploadFile", formData, {
                            headers: {
                                'Content-Type': 'multipart/form-data'
                            }
                        }).then((response) => {


                            if(response.data.statusCode == 200){
                                self.rfq.attachments.push(
                                    {
                                        document_url:response.data.fileUrl,
                                        document_name:response.data.fileName
                                    }

                                );

                                if(self.myFiles.length == self.rfq.attachments.length){
                                    self.isLoading = false;
                                    self.validateBeforeSubmit();
                                }
                            }
                            else{
                                self.isLoading = false;
                                self.$toastr.e("An error occurred. Please try again");
                            }
                        })
                            .catch(error => {
                                console.log(error);
                                self.isLoading = false;
                                self.$toastr.e("An error occurred. Please try again");
                            })

                        //self.$vs.loading.close()
                    });

                }
                else{
                    this.validateBeforeSubmit()
                }

            },
            validateBeforeSubmit(){

                let self = this;

                let products = [];

                this.products_selected.forEach(function (product) {
                    products.push({
                        id:product.id,
                        cost:product.cost
                    });
                });

                let rfq_submission = {
                    products: products,
                    rfq_id: this.rfq_id,
                    attachments: this.rfq.attachments,
                    additional_fields: this.custom_field_values
                };


                this.isLoading = true;

                axios.post('/submitSupplierRFQ',rfq_submission)
                    .then(
                        function(response){

                            self.isLoading = false;


                            if(response.data.status_code == 200){

                                self.$toastr.s("RFQ submitted successfully");

                                location.replace("/supplierRfqs");

                            }
                            else{
                                self.$toastr.e(response.data.message);

                            }




                        }
                    )
                    .catch(
                        function(error){

                            console.log(error);

                            self.isLoading = false;

                            self.$toastr.e("An error occurred. Please try again later.");

                        });

            },
            makePayment(){
                //makeRFQPayments
                this.$refs.addMpesaNumber.close();

                let self = this;

                this.isLoading = true;

                axios.post('/makeRFQPayments',{
                    phone_number: this.mpesa_phone_number,
                    rfq_id:this.rfq_id,
                    amount: this.rfq.fee
                })

                    .then(
                        function(response){

                            self.isLoading = false;


                            if(response.data.status_code == 200){

                                self.$toastr.s("Success. Please enter your M-pesa pin to finish transaction");


                            }
                            else{
                                self.$toastr.e(response.data.message);

                            }


                        }
                    )
                    .catch(
                        function(error){

                            console.log(error);

                            self.isLoading = false;

                            self.$toastr.e("An error occurred. Please try again later.");

                        });
            },
            checkIfRFQHasBeenPaid(){

                let self = this;


                this.isLoading = true;

                axios.post('/checkIfRFQHasBeenPaid',{
                    rfq_id:this.rfq_id
                })

                    .then(
                        function(response){

                            self.isLoading = false;

                            self.saveAttachments();


                           /* if(response.data.status_code == 200){

                                self.saveAttachments();

                            }
                            else{
                                self.$refs.addMpesaNumber.open();

                                self.$toastr.e("Please make payment before your submit RfQ");

                            }*/

                        }
                    )
                    .catch(
                        function(error){

                            console.log(error);

                            self.isLoading = false;

                            self.$toastr.e("An error occurred. Please try again later.");

                        });
            }
        },
        components: {
            Loading,
            SweetModal,
            Multiselect,
            FilePond,
            DatePicker,

        },
        watch:{

        },
        computed: {

        }
    }
</script>

<style scoped>
    fieldset.custom-border {
        border: 1px groove #ddd !important;
        padding: 0 1.4em 1.4em 1.4em !important;
        margin: 0 0 1.5em 0 !important;
        -webkit-box-shadow: 0px 0px 0px 0px #000;
        box-shadow: 0px 0px 0px 0px #000;
    }

    legend.custom-border {
        width: auto;
        padding: 0 10px;
        border-bottom: none;
    }
</style>