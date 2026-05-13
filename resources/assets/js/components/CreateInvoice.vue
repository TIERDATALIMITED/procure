<template>
    <div>
        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

        <form action="#"  v-on:submit.prevent="validateBeforeSubmit" class="form-horizontal" method="post" id="lpo_form" enctype="multipart/form-data">

            <input type="hidden" name="_token" :value="csrf" />

            <div class="form-body">

                <div class="row">

                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3"><strong>Currency:</strong></label>
                            <div class="col-md-6">
                                <select class="form-control custom-select" v-model="po.selected_currency"  name="currency" v-validate="'required'">
                                    <option value=""> -- Select Currency -- </option>
                                    <option v-for="currency in currencies" :value="currency.code">{{ currency.code }}</option>
                                </select>
                                <span class="label label-danger">{{ errors.first('currency') }}</span>
                            </div>
                            <div class="col-md-3">

                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3"><strong>Customer: </strong></label>
                            <div class="col-md-6">

                                <multiselect name="supplier" v-validate="'required'"  v-model="po.supplier_id" :options="suppliers" :custom-label="nameWithLang2" placeholder="Search Supplier" label="supplier_name" track-by="supplier_name"></multiselect> <br/>

                                <span class="label label-danger">{{ errors.first('supplier') }}</span>

                            </div>
                            <div class="col-md-3">

                            </div>
                        </div>
                    </div>



                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3"><strong>Internal notes: </strong></label>
                            <div class="col-md-6">
                                <textarea v-model="po.internal_notes" class="form-control" cols="10" rows="3" name="internal_notes" id="internal_notes"></textarea>
                            </div>
                            <div class="col-md-3">

                            </div>
                        </div>
                    </div>
                </div>

                <br/>

                <div class="row">

                    <div class="col-md-3" style="margin-bottom: 10px;"  v-for="custom_field in custom_fields">
                        <label  ><strong>{{ custom_field.label}}</strong></label> <br/>
                        <div >
                            <select class="form-control" v-if="custom_field.type == 'select'" v-model="custom_field_values[''+custom_field.model]">
                                <option value=""> -- Select -- </option>
                                <option v-for="field_value in custom_field.values"> {{ field_value }}</option>
                            </select>
                            <input v-else-if="custom_field.type == 'input'" class="form-control" v-model="custom_field_values[''+custom_field.model]"  />

                            <textarea style="width: 100%;" rows="6" v-else-if="custom_field.type == 'textarea'" v-model="custom_field_values[''+custom_field.model]" class="form-control" ></textarea>

                            <date-picker v-else-if="custom_field.type == 'date'"  style="width: 100%;" :lang="lang" v-model="custom_field_values[''+custom_field.model]" valueType="format" :first-day-of-week="1"></date-picker>

                        </div>

                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <h3 style="font-weight: 700;">ITEM(S)</h3>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <table class="table color-table muted-table">
                            <thead>
                                <tr>
                                    <th style="font-weight: 700;">Item Description</th>

                                    <th style="font-weight: 700;">Unit Price</th>
                                    <th style="font-weight: 700;">Qty</th>
                                    <th style="font-weight: 700;">Tax Rate</th>
                                    <th style="font-weight: 700;">Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>

                                <tr v-for="(po_item,index) in po.po_items" >

                                        <td style="padding: 10px;">
                                            <textarea class="form-control" v-model="po_item.item_description" :name="'description'+index" v-validate="'required'">

                                            </textarea>
                                            <br/>
                                            <span class="label label-danger">{{  errors.first('description'+index) }}</span>
                                        </td>



                                         <td>
                                             <input step=".01" :name="'price'+index" v-validate="'required'" type="number" class="form-control" v-model="po_item.unit_price" />
                                             <br/>
                                             <span class="label label-danger">{{  errors.first('price'+index) }}</span>
                                         </td>
                                        <td style="padding: 10px;">
                                            <input step=".01" v-validate="'required'" :name="'qty'+index" type="number" class="form-control" v-model="po_item.qty"  />
                                            <br/>
                                            <span class="label label-danger">{{  errors.first('qty'+index) }}</span>
                                        </td>

                                        <td>
                                            <select v-validate="'required'" class="form-control" v-model="po_item.taxRate" :name="'tax'+index" v-on:change="calculateTotalAfterTax()">
                                                <option :value="tax" v-for="tax in taxRates">{{ tax.name }} - {{ tax.value }}%</option>
                                            </select>
                                            <br/>
                                            <span class="label label-danger">{{  errors.first('tax'+index) }}</span>
                                        </td>

                                        <td style="padding: 10px;">

                                            <b>{{ !isNaN(po_item.taxRate.value) ? parseFloat((100 + parseFloat(po_item.taxRate.value)) / 100) * (parseFloat(po_item.qty * po_item.unit_price)) : parseFloat(po_item.qty * po_item.unit_price)  |  currency(po.selected_currency+" ", 2) }} </b>
                                        </td>
                                        <td>
                                            <button style="margin-top: 10px;"  v-on:click="deleteRow(index)" type="button" class="btn btn-danger btn-circle btn-sm"><i class="fa fa-times"></i> </button>
                                        </td>

                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="col-md-12" style="margin-top: 50px;">
                        <a @click="addNewRow" href="#" class="btn btn-info btn-lg float-right"><i class="fa fa-plus"></i> ADD ITEM</a>
                    </div>


                    <div class="col-md-12">
                            <hr/>
                    </div>



                    <div class="col-md-12">
                        <div class="pull-right m-t-30 ">

                            <table class="table">
                                <tr>
                                    <td>
                                        <b>Gross Total:</b>
                                    </td>
                                    <td>
                                        <b>{{ grossAmount |  currency(po.selected_currency+" ", 2) }}</b>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        Total Tax
                                    </td>
                                    <td>
                                        <b>{{ total_tax_rates |  currency(po.selected_currency+" ", 2) }}</b>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        Net total
                                    </td>
                                    <td>
                                        <b>{{ grossAmount + total_tax_rates |  currency(po.selected_currency+" ", 2) }}</b>
                                    </td>
                                </tr>
                            </table>

                        </div>
                        <div class="clearfix"></div>
                    </div>


                </div>
                <div class="row" style="margin-top: 10px;">
                        <div class="col-md-6" >
                            <div class="card ">
                                <div class="card-header bg-default">
                                    <h4 class="m-b-0 text-black" style="font-weight: 700;">Customer NOTES</h4>
                                </div>

                                <div class="card-body">
                                    <div>
                                        <textarea v-model="po.notes" class="form-control" cols="10" rows="3" name="notes" id="notes"></textarea>
                                    </div>

                                    <br/>

                                    <div >

                                        <file-pond
                                                @updatefiles="handleFileSelected"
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
                            </div>
                        </div>

                </div>
                <div class="col-md-12">
                    <hr>
                    <div class="text-right">
                        <button v-if="grossAmount > 0" class="btn btn-danger" type="submit"> Create Invoice </button>
                    </div>
                </div>

            </div>

        </form>

        <sweet-modal ref="successlpo" icon="success">
            LPO generated
        </sweet-modal>

        <sweet-modal ref="errorlpo" icon="error">
            {{ error_message }}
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
    import DatePicker from 'vue2-datepicker';
    import 'vue2-datepicker/index.css';
    import 'filepond-plugin-image-preview/dist/filepond-plugin-image-preview.min.css';
    import FilePondPluginFileValidateType from 'filepond-plugin-file-validate-type';
    import FilePondPluginImagePreview from 'filepond-plugin-image-preview';

    const FilePond = vueFilePond(FilePondPluginFileValidateType, FilePondPluginImagePreview);

    require('vue-toastr/src/vue-toastr.scss');


    Vue.use(Toastr);

    Vue.use(Vue2Filters);


    export default {
        name: 'create-po-form',
        data: () => ({
            lang: {
                days: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                months: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                pickers: ['next 7 days', 'next 30 days', 'previous 7 days', 'previous 30 days'],
                placeholder: {
                    date: 'Select Date',
                    dateRange: 'Select Date Range'
                }
            },
            custom_fields:[],
            defaultCurrency:{},
            error_message:"",
            myFiles: [],
            po:{
                recurring_purchase_order_frequency:"none",
                recurring_purchase_order_frequency_date:"",
                irf:0,
                department_id:"",
                internal_notes:"",
                notes:"",
                selected_approvers:[],
                selected_currency:"",
                supplier_id:"",
                po_items:[
                    {
                        item_description:"",
                        uom:0,
                        budget:"",
                        unit_price: 0,
                        qty:1,
                        taxRate: "",
                        inventory_item_id:0
                    }
                ],
                file_names:[],
            },
            supplier_files:[],
            selected_approvers:[],

            selected_budgets:[],
            irf_no:"",
            isLoading: false,
            fullPage: true,
            departments:[],
            selected_currency:"KES",
            currencies:[],
            selected_items:[],

            items_selected:"",
            internal_notes:"",
            suppliers:[],
            supplier_id:"",
            irf_items:[],
            irfs:[],
            mandatory_approvers:[],
            tax:0,
            total:0,
            budgets:[],
            approvers:[],
            taxRates:[],
            checked_taxRates:[],
            notes:"",
            row_count:0,
            row_bind_action:"",
            allSelected: false,
            showTaxRates: false,
            row_id:"purchase-order-row-0",
            purchase_order_settings:{
                budget_approvers:"no"
            },
            custom_field_values:{

            },
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {

            let url_arr = location.href.split("/");



            if(url_arr.length == 7){

                this.po.department_id = url_arr[4];
            }

            this.getTaxRates();
            this.getSupportedCurrencies();
            this.getSuppliersJson();
            this.getApprovers();
            this.getBudgets();
            this.getPurchaseOrderSettings();
            this.getDepartments();
            this.getDefaultCurrency();
            this.getPurchaseOrderSchemaFields();

        },
        methods:{
            getPurchaseOrderSchemaFields(){
                let self = this;

                axios.get('/getPurchaseOrderSchemaFields')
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

            getDefaultCurrency(){
                let self = this;

                axios.get('/defaultCurrency')
                    .then(function (response){

                        let default_currency = response.data.currencies.filter(function (currency) {
                            return currency.name == response.data.default_currency
                        });

                        if(default_currency.length > 0){
                            self.po.selected_currency = default_currency[0].code;
                        }


                    })
                    .catch(function (error) {

                    });
            },


            getDepartments(){

                let self = this;

                axios.get('/getAllDepartmentsJson')
                    .then(function (response){

                        self.departments = response.data
                    })
                    .catch(function (error) {

                    });
            },

            getPurchaseOrderSettings(){

                var self = this;

                axios.get('/getPurchaseOrderSettings')
                    .then(
                        function(response){

                            if(response.data != null){
                                self.purchase_order_settings = response.data;
                            }
                            else{
                                self.purchase_order_settings.budget_approvers = "no";
                            }

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            savePOAttachments(){

                        let self = this;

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
                                        self.po.file_names.push(
                                            {
                                                fileUrl:response.data.fileUrl,
                                                fileName:response.data.fileName,
                                                fileSize:response.data.fileSize
                                            }

                                        );

                                        if(self.myFiles.length == self.po.file_names.length){
                                            self.isLoading = false;
                                            self.submitRequest();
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
                            this.submitRequest()
                        }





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

            handleFileUpload(){

                let self = this;

                this.supplier_files = this.$refs.po_files.files;

            },

            checkBudgetApprovers(budget_id){
                var self = this;

                this.isLoading = true;

                axios.get('/checkBudgetApprovers/'+budget_id)
                    .then(
                        function(response){

                            self.isLoading = false;


                                self.mandatory_approvers = response.data;


                                self.approvers.forEach(function (approver) {

                                    if(self.mandatory_approvers.includes(approver.id)){

                                        approver.budget_approver = true
                                        self.po.selected_approvers.push(approver.id);
                                    }
                                    else{
                                        approver.budget_approver = false
                                    }
                                })


                                console.log(self.mandatory_approvers);

                            //self.budgets = response.data;

                        }
                    )
                    .catch(
                        function(error){

                            self.isLoading = true;
                            console.log(error);

                        });
            },
            getBudgets(){

                var self = this;

                if(this.po.department_id == ""){
                    axios.get('/getUnpaginatedBudgets')
                        .then(
                            function(response){

                                self.budgets = response.data;

                            }
                        )
                        .catch(
                            function(error){
                                console.log(error);
                            });
                }
                else{
                    axios.get('/getEmployeeDepartmentalBudgets')
                        .then(
                            function(response){

                                self.budgets = response.data;

                            }
                        )
                        .catch(
                            function(error){
                                console.log(error);
                            });
                }


            },
            calculateTotalAfterTax(){

            },
            adjustBudget(){

                let self = this;

                this.mandatory_approvers = [];

                this.po.po_items.forEach(function (po_item) {
                    self.checkBudgetApprovers(po_item.budget.budget_id);
                });


                //check budget approvers



                /*let selected_budgets_and_cost = [];


                this.irf_items.forEach(function (irf){

                    if(irf.selected_budget != ""){


                        selected_budgets_and_cost.push({
                            budget: irf.selected_budget,
                            total_cost: irf.quantity_requested * irf.unit_cost
                        });
                    }

                });


                this.budgets.forEach(function (current_budget){

                    let total_current_budget = 0;

                    selected_budgets_and_cost.forEach(function (selected_budget){

                        if(current_budget.id == selected_budget.budget.id){
                            total_current_budget += selected_budget.total_cost
                        }

                    });

                    current_budget.allocation = current_budget.original_allocation  - total_current_budget;

                });*/
            },
            nameWithLang ({ department_name, id, irf_no }){
                return `${irf_no} - ${department_name}`
            },
            nameWithLang2({supplier_name}){
                return `${supplier_name}`
            },

            validateBeforeSubmit(){

                let self = this;

                this.$validator.validateAll().then((result) => {
                    if (result){

                        if(this.purchase_order_settings.budget_approvers == 'yes'){
                            self.savePOAttachments();
                        }
                        else{
                            if(this.po.selected_approvers.length  >= this.purchase_order_settings.minimum_required_approvers){
                                self.savePOAttachments();
                            }
                            else{
                                alert("Please select at least  "+this.purchase_order_settings.minimum_required_approvers+" approvers");
                            }
                        }

                    }

                });

            },

            submitRequest(){

                let self = this;

                this.isLoading = true;

                /*let formData = new FormData();

                formData.append('po_files', this.supplier_files);
                formData.append('internal_notes', this.po.internal_notes);
                formData.append('notes', this.po.notes);
                formData.append('selected_approvers', this.po.selected_approvers);
                formData.append('selected_currency', this.po.selected_currency);
                formData.append('supplier_id', this.po.supplier_id);
                formData.append('po_items', this.po.po_items);*/
                this.po.additional_fields = this.custom_field_values;

                axios.post('/createPurchaseOrder',this.po)
                    .then(
                        function(response){

                            self.isLoading = false;



                            if(response.data.status_code == 200){

                                self.$refs.successlpo.open();

                                location.replace("/allPurchaseOrders");

                            }
                            else{
                                self.error_message = response.data.message;
                                self.$refs.errorlpo.open();
                            }




                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;

                            self.$refs.errorlpo.open();

                        });

            },


            formatPrice(value) {
                let val = (value/1).toFixed(2).replace(',', '.');
                return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")
            },

            deleteRow(index){
                this.po.po_items.splice(index, 1);
            },
            getSuppliersJson(){
                var self = this;

                axios.get('/getAllSuppliers')
                    .then(
                        function(response){

                            self.suppliers = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },

            getApprovers(){
                let self = this;

                axios.get('/getApprovers')
                    .then(
                        function(response){

                            if(response.data.length > 0){
                                let po_approvers = response.data;

                                po_approvers.forEach(function (po_approver) {
                                    self.approvers.push({
                                        id: po_approver.id,
                                        name: po_approver.name,
                                        email:po_approver.email,
                                        phone_number: po_approver.phone_number,
                                        budget_approver: false
                                    })
                                })
                            }

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },


            getSupportedCurrencies(){
                var self = this;

                axios.get('/supportedCurrencies')
                    .then(
                        function(response){

                            self.currencies  = response.data;

                        }
                    )
                    .catch(
                        function(error){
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
            selectAll(){

                if(!this.allSelected){
                    this.selected_items = this.supplier_items;
                    this.allSelected = true;
                }
                else{
                    this.allSelected = false;
                    this.selected_items = [];
                }

            },
            getFixedAmount(){

                var fixed_amount = 0;
                this.po.selected_items.forEach(function(selected_item){
                    fixed_amount = fixed_amount + (selected_item.quantity_requested * selected_item.unit_cost);
                });

                return fixed_amount;


            },
            addNewRow(){
                this.po.po_items.push({
                    item_description:"",
                    uom:0,
                    budget:"",
                    unit_price: 0,
                    qty:1,
                    taxRate: "",
                    inventory_item_id:0
                });
            }
        },
        components: {
            Loading,
            SweetModal,
            Multiselect,
            FilePond,
            DatePicker
        },
        watch:{

        },
        computed: {
            // a computed getter

            grossAmount(){

                let fixed_amount = 0;

                this.po.po_items.forEach(function(po_item){
                    fixed_amount = fixed_amount + (po_item.qty * po_item.unit_price);
                });

                return fixed_amount;
            },

            total_tax_rates(){

                var self = this;

                let total = 0;

                //self.total_tax_rates = 0;

                this.po.po_items.forEach(function(po_item){

                    if(!isNaN(po_item.taxRate.value) && po_item.taxRate.value > 0){

                        var total_rate = (po_item.taxRate.value / 100) * (po_item.qty * po_item.unit_price);


                        total = total + total_rate;

                    }

                });

                return total;
            },
            total() {

                let sum = 0;


                this.po_items.forEach(function (po_item) {
                    if(po_item.unit_price > 0 && po_item.qty > 0)
                    sum += po_item.unit_price * po_item.qty;
                });

                return sum;



            },
            supplier_items(){
                var self = this;
                return this.irf_items.filter( irf_item => irf_item.supplier_id == self.supplier_id.id);
            }
        }
    }
</script>
