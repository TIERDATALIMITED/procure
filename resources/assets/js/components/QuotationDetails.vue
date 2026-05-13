<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"

                 :is-full-page="fullPage"></loading>

        <div class="container-fluid" >

            <div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Price Comparison</h3>

                    <a :href="'/getIRFDetails/'+irf_id" class="btn btn-success"><i class="fa fa-backward"></i> &nbsp;&nbsp; Back </a>
                </div>
                <div class="col-md-7">
                    <button v-if="selected_suppliers.length > 0" @click="openSelectSupplierConfirmationModal" type="button" class="btn btn-success float-right btn-lg">Submit as preferred</button>
                    <button v-if="permissions.includes('Procurement')" @click="toggleSupplierSelection" v-else type="button" class="btn btn-danger float-right btn-lg mr-5">
                        Select Suppliers
                    </button>
                    <button v-if="permissions.includes('Procurement')" @click="openTaxDialog" v-else type="button" class="btn btn-primary float-right btn-lg mr-5">
                        Add tax
                    </button>
                    <!--<button v-if="permissions.includes('Procurement')" @click="openEditQuotationDialog(0)" v-else type="button" class="btn btn-success float-right btn-lg mr-5">
                        Edit Quotation
                    </button>-->
                </div>
            </div>

            <br/>
            <br/>

            <div class="card ">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card card-body printableArea">

                                <div class="row">
                                    <div class="col-md-12">

                                        <div class="table-responsive m-t-40" style="clear: both; overflow: scroll;">

                                            <v-data-table
                                                    class="purple"
                                                    :hide-default-footer="true"
                                                    :rows-per-page-items="rowsPerPageItems"
                                                    v-model="items_selected"
                                                    :headers="headers"
                                                    :items="quotations"
                                                    item-key="id">

                                                <template slot="items" slot-scope="props">

                                                    <td>{{ props.item.item_name }}</td>

                                                    <td>{{ props.item.uom }} </td>
                                                    <td> {{ props.item.qty }} </td>

                                                    <td v-for="(header, index) in header_suppliers">

                                                        <input v-show="supplier_select_toggle" v-model="selected_suppliers" type="checkbox" :name="'supplier_'+props.item.id"  :value="header.value+'_'+props.item.id"  />

                                                        &nbsp;&nbsp; <strong>{{ props.item["cost_"+header.value] * props.item.qty  | currency("KES ", 2) }} </strong>

                                                        <span v-if="props.item['status_'+header.value] == 'yes' && !supplier_select_toggle" style="color:green;font-size:1.2em;"><i class="fa fa-check-circle "></i></span>
                                                    </td>
                                                </template>

                                                <template slot="footer">

                                                    <tr v-for="tax_rate in applicable_tax_rates">
                                                        <td colspan="3"><strong>{{ tax_rate.name }} -  {{ tax_rate.value }}%: </strong></td>

                                                        <td v-for="header in header_suppliers" >
                                                            <strong>{{ sumTaxRate("cost_"+header.value, tax_rate) | currency("KES ", 2) }} </strong>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td colspan="3"><strong>Sub-total: </strong></td>

                                                        <td v-for="header in header_suppliers" >
                                                            <strong>{{ sumQuotationTotal("cost_"+header.value) | currency("KES ", 2) }} </strong>
                                                        </td>
                                                    </tr>


                                                    <tr v-if="applicable_tax_rates.length > 0">
                                                        <td colspan="3"><strong>Grand total: </strong></td>

                                                        <td v-for="header in header_suppliers" >
                                                            <strong>{{ sumGrandTotal("cost_"+header.value) | currency("KES ", 2) }} </strong>
                                                        </td>
                                                    </tr>

                                                    <tr v-if="permissions.includes('Procurement')">
                                                        <td colspan="3"><strong>Actions: </strong></td>

                                                        <td v-for="header in header_suppliers" >
                                                            <button class="btn btn-success btn-sm" @click="openEditQuotationDialog(header.value, header.supplier_file)"><i class="fa fa-edit"></i></button>
                                                            <button class="btn btn-danger btn-sm"><i class="fa fa-trash" @click="openDeleteSupplierQuotationModal(header.value)"></i></button>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td colspan="3"><strong>Quotation Files: </strong></td>

                                                        <td v-for="header in header_suppliers" >
                                                            <a style="text-decoration: underline;font-weight: bolder;" target="_blank" :href="header.supplier_file"> View File</a>
                                                        </td>
                                                    </tr>

                                                </template>
                                            </v-data-table>
                                        </div>
                                    </div>
                                </div>
                                <br/>
                                <br/>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <sweet-modal ref="selectAsPrefferedSuppliers" icon="warning">
            Please confirm supplier selection ?

            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="markAsPrefferedSuppliers()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>

        <sweet-modal ref="deleteSupplierQuotation" icon="warning">
            Delete supplier quotation

            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="deleteSupplierQuotation" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Confirm</button>
                    </div>
                </div>
            </div>
        </sweet-modal>

        <sweet-modal ref="selectTax" title="Select Tax" width="30%" >

            <h4>
                Please select all applicable taxes
            </h4>

            <div class="form-group" v-for="tax_rate in taxRates">
                <label>
                    <input type="checkbox" :value="tax_rate" v-model="applicable_tax_rates" name="taxes[]">
                    &nbsp; &nbsp; <strong>{{ tax_rate.name }} </strong>
                </label>
            </div>

            <button type="button" class="btn btn-danger pull-right" @click="saveTax"  >Save</button>

        </sweet-modal>

        <sweet-modal ref="editQuotation" title="Edit Quotation" width="50%" >
            <div class="form-group">
                <label><strong>Select supplier </strong>  </label> <br/>
                    <select class="form-control" v-model="quotation.supplier_id" @change="getQuotationsBySupplier">
                        <option value=""> -- Select -- </option>
                        <option :value="supplier.id" v-for="supplier in suppliers"> {{ supplier.supplier_name }}</option>
                    </select>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <hr/>
                </div>
            </div>

            <div class="form-group row" v-for="item in quotation.items">
                <label class="col-md-8"> {{ item.item_desc }}</label>
                <div class="col-md-4">
                    <input class="form-control" v-model="item.unit_cost" />
                </div>
            </div>

            <div v-show="toggleQuotationLoading" class="text-center mt-5 mb-5">
                <i class="fas fa-circle-notch fa-spin"></i>
            </div>

            <div v-if="quotation.supplier_file != '' && quotation.supplier_file" >
                <a  class="btn btn-danger" :href="'/deleteSupplierQuotationFile/'+quotation.supplier_id+'/'+irf_id"> <i class="fa fa-trash-o"></i> </a>
                <label><strong>Quotation file:</strong></label> <br/>
                <a style="text-decoration: underline;font-weight: bolder;" target="_blank" :href="quotation.supplier_file"> View File</a>
            </div>

            <div v-else>
                <label><strong>Quotation file:</strong></label>
                <input ref="quotation_file" name="quotation_file" class="dropify" type="file"  @change="uploadQuotationFile" />
            </div>

            <div class="row">
                <div class="col-md-12">
                    <hr/>
                </div>
            </div>

            <button type="button" class="btn btn-danger pull-right" @click="saveQuotationFile"  >Save</button>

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
            toggleQuotationLoading: false,
            applicable_tax_rates:[],
            quotation_supplier_id:"",
            rowsPerPageItems: [50, 100, 150, 200],
            irf_id:"",
            permissions:[],
            quotations:[],
            selected_suppliers:[],
            headers: [
                { text: 'Description', value: 'name' , sortable: false},
                { text: 'UOM', value: 'po_number', sortable: false },
                { text: 'QTY', value: 'po_number', sortable: false },
            ],
            header_suppliers:[],
            lang: {
                days: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                months: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                pickers: ['next 7 days', 'next 30 days', 'previous 7 days', 'previous 30 days'],
                placeholder: {
                    date: 'Select Date',
                    dateRange: 'Select Date Range'
                }
            },
            items_selected:[],
            isLoading: false,
            fullPage: true,
            supplier_select_toggle: false,
            taxRates:[],
            suppliers:[],
            quotation:{
                supplier_id:"",
                items:[],
                supplier_file:""
            },
            supplier_id:"",
            irf_details:{
                status: ""
            },
            quotation_file:"",
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            let url_arr = location.href.split("/");

            this.irf_id = url_arr[4];

            this.getIRFQuotations();

            this.getPermissions();

            this.getTaxRates();
        },
        methods:{

            uploadQuotationFile(){
                this.quotation_file = this.$refs.quotation_file.files[0];
            },

            openDeleteSupplierQuotationModal(supplier_id){
                this.supplier_id = supplier_id;

                this.$refs.deleteSupplierQuotation.open();
            },

            saveQuotationFile(){

                if(this.quotation_file != ""){

                    this.$refs.editQuotation.close();

                    let self = this;


                    this.isLoading = true;

                    let formData = new FormData();
                    formData.append('po_file', this.quotation_file);


                    axios.post("/uploadFile", formData, {
                        headers: {
                            'Content-Type': 'multipart/form-data'
                        }
                    }).then((response) => {


                        self.isLoading = false;



                        if(response.data.statusCode == 200){
                            self.quotation.supplier_file = response.data.fileUrl;
                            self.updateQuotation();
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
                    this.updateQuotation();
                }


            },

            updateQuotation(){

                this.$refs.editQuotation.close();

                let self = this;


                this.isLoading = true;

                this.quotation.irf_id = this.irf_id;

                console.log(this.quotation);


                axios.post('/updateQuotation', this.quotation)
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){
                                self.$toastr.s("Success");

                                //location.replace("/viewIRFQuotations/"+self.irf_id);

                                //self.getIRFQuotations();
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

            getQuotationsBySupplier(){
                var self = this;

                this.toggleQuotationLoading = true;



                axios.get('/getQuotationbySupplier/'+this.irf_id+"/"+this.quotation.supplier_id)
                    .then(
                        function(response){

                            console.log(response.data);


                            self.toggleQuotationLoading= false;

                            self.quotation.items = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            self.toggleQuotationLoading= false;
                            console.log(error);
                        });
            },

            getTaxRates(){
                var self = this;

                axios.get('/getJsonTaxRates')
                    .then(
                        function(response){

                            self.taxRates = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },

            getPermissions(){
                let self = this;

                //this.isLoading = true;

                axios.get('/getUserPermissions')
                    .then(function (response){

                        self.isLoading = false;

                        self.permissions = response.data.permissions;


                    })
                    .catch(function (error) {
                        self.loading = false;
                        self.$toastr.e("An error occurred. Please try again");
                    });
            },

            toggleSupplierSelection(){
                if(this.supplier_select_toggle){
                    this.supplier_select_toggle = false;
                }
                else{
                    this.supplier_select_toggle = true;
                }
            },

            openTaxDialog(){
                this.$refs.selectTax.open();
            },

            openEditQuotationDialog(supplier_id, supplier_file){

                this.$refs.editQuotation.open();

                if(supplier_id > 0){
                    this.quotation.supplier_id = supplier_id;
                    this.quotation.supplier_file = supplier_file;
                    this.getQuotationsBySupplier();
                }

            },
            openSelectSupplierConfirmationModal(){
                this.$refs.selectAsPrefferedSuppliers.open();
            },

            deleteSupplierQuotation(){
                this.$refs.deleteSupplierQuotation.close();

                let self = this;

                this.isLoading = true;

                axios.post('/deleteSupplierQuotation', {irf_id: this.irf_id, supplier_id: this.supplier_id})
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){
                                self.$toastr.s("Success");

                                location.replace("/viewIRFQuotations/"+self.irf_id);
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

            markAsPrefferedSuppliers(){
                this.$refs.selectAsPrefferedSuppliers.close();

                let self = this;

                this.isLoading = true;


                axios.post('/selectSupplierQuotation', {selected_suppliers: this.selected_suppliers, irf_id: this.irf_id} )
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){
                                self.$toastr.s("Success");

                                location.replace("/viewIRFQuotations/"+self.irf_id);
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

            sumQuotationTotal(key) {
                // sum data in give key (property)
                return this.quotations.reduce((a, b) => a + (b[key] * b['qty'] || 0), 0)
            },

            sumGrandTotal(key){
                let total_before_tax = this.sumQuotationTotal(key);


                let self = this;

                let total_tax = 0;

                this.applicable_tax_rates.forEach(function (taxRate) {

                    let tax = self.sumTaxRate(key, taxRate);


                    total_tax += tax;


                });

                console.log("Total Tax: "+total_tax);

                return total_tax + total_before_tax;
            },

            sumTaxRate(key, taxRate) {

                let sum =  this.quotations.reduce((a, b) => a + (b[key] * b['qty'] || 0), 0);

                let taxTotal = 0;

                if(taxRate.value > 0){
                    taxTotal = (taxRate.value / 100 ) * sum;
                }


                return  taxTotal

            },

            saveTax(){
                let self = this;

                this.$refs.selectTax.close();

                this.isLoading = true;

                axios.post('/addIRFQuotationTax', {irf_id: this.irf_id, taxes: this.applicable_tax_rates})
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){

                                self.$toastr.s("Success!");

                                location.replace("/viewIRFQuotations/"+this.irf_id);



                            }
                            else {
                                self.$toastr.e(response.data.message);
                            }




                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;

                            console.log(error);
                        });
            },

            getIRFQuotations(){
                let self = this;

                axios.get('/getIRFQuotations/'+this.irf_id)
                    .then(
                        function(response){

                            self.headers = self.headers.concat(response.data.headers);
                            self.header_suppliers = response.data.headers;

                            self.quotations = response.data.quotations;
                            self.applicable_tax_rates = response.data.taxes;
                            self.suppliers = response.data.suppliers;
                            self.irf_details = response.data.irf_details;



                        }
                    )
                    .catch(
                        function(error){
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
