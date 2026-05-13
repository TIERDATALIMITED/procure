<template>
    <div>
        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>


        <form action="#"  v-on:submit.prevent="validateBeforeSubmit" class="form-horizontal" method="post"  enctype="multipart/form-data">

            <input type="hidden" name="_token" :value="csrf" />

            <div class="form-body">

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><strong> Name:</strong> </label> <br/>
                                            <input type="text" class="form-control" v-model="rfq.rfq_name"  />
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><strong> Start date:</strong> </label> <br/>
                                            <date-picker  style="width: 100%;" :lang="lang" v-model="rfq.start_date" valueType="format" :first-day-of-week="1"></date-picker>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><strong> Closing date:</strong> </label> <br/>
                                            <date-picker  style="width: 100%;" :lang="lang" v-model="rfq.closing_date"  valueType="format" :first-day-of-week="1"></date-picker>
                                        </div>
                                    </div>
                                </div>
                                <br/>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><strong> Currency:</strong> </label> <br/>
                                            <select class="form-control custom-select" v-model="rfq.currency"  name="currency" >
                                                <option value=""> -- Select Currency -- </option>
                                                <option v-for="currency in currencies" :value="currency.code">{{ currency.code }}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><strong> RFQ Type:</strong> </label> <br/>
                                            <select class="form-control custom-select" v-model="rfq.rfq_type"   name="rfq_type" >
                                                <option value=""> -- Select  -- </option>
                                                <option v-for="rfqType in rfq_types" :value="rfqType">{{ rfqType }}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><strong> RFQ Fee:</strong> </label> <br/>
                                            <input type="text" class="form-control" v-model="rfq.fee"  />
                                        </div>
                                    </div>
                                </div>
                                <br/>

                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><strong> RFQ evaluation type:</strong> </label> <br/>

                                            <label for="evaluation_automatic">
                                                <input type="radio" name="evaluation_criteria" value="automatic" v-model="rfq.evaluation_criteria"  id="evaluation_automatic" /> Automatic (Cost)
                                            </label>
                                            <br/>
                                            <label for="evaluation_approvers">
                                                <input type="radio" name="evaluation_criteria" value="approvers" v-model="rfq.evaluation_criteria" id="evaluation_approvers"> Through Approvers
                                            </label>
                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label><strong> Notes:</strong> </label> <br/>
                                            <textarea style="width: 100%;" rows="7" class="form-control" v-model="rfq.notes"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <br/>
                        <br/>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Suppliers</h4>

                                <table class="table table-bordered" v-if="selected_suppliers.length > 0">
                                    <tr>
                                        <th>Name</th>
                                        <th>Email Address</th>
                                        <th>Options</th>
                                    </tr>
                                    <tr v-for="(supplier,index)  in selected_suppliers">
                                        <td>{{ supplier.supplier_name }}</td>
                                        <td>{{ supplier.email_address}} </td>
                                        <td>
                                            <a href="#" class="btn btn-danger" @click="deleteSupplier(index)">Delete</a>
                                        </td>
                                    </tr>
                                </table>

                                <a @click="addSuppliers" href="#" class="btn btn-primary float-right">Add suppliers</a>
                            </div>
                        </div>

                        <br/>
                        <br/>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">RFQ Categories</h4>

                                <fieldset class="custom-border" v-for="(category,category_index) in rfq.categories">
                                    <legend class="custom-border">
                                        {{ category.category_title}}
                                    </legend>
                                    <table class="table table-bordered" v-if="category.products.length > 0">
                                        <tr>
                                            <th>Product / Service name</th>
                                            <th>QTY / Pieces</th>
                                            <th>Options</th>
                                        </tr>
                                        <tr v-for="(product,index)  in category.products">
                                            <td>{{ product.item_name }}</td>
                                            <td>{{ product.qty_to_supply}} </td>
                                            <td>
                                                <a href="#" class="btn btn-danger" @click="deleteProduct(index)">Delete</a>
                                            </td>
                                        </tr>
                                    </table>

                                    <a @click="addServices(category_index)" href="#" class="btn btn-danger float-right ml-5 mr-5">Add services</a>   <a @click="addProducts(category_index)" href="#" class="btn btn-primary float-right">Add products</a>

                                </fieldset>

                                <a href="#" @click="addCategory" class="btn btn-primary float-right">Add Category</a>
                            </div>
                        </div>

                        <br/>
                        <br/>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Tender document</h4>

                                <div class="row">
                                    <div class="col-md-4">
                                    </div>
                                    <div class="col-md-4">
                                        <file-pond
                                                @updatefiles="handleTenderDocumentSelected"
                                                v-bind:instantUpload="false"
                                                class-name="file-upload"
                                                style="cursor: pointer"
                                                ref="poFiles"
                                                label-idle="Please select to add document"
                                                v-bind:allow-multiple="true"
                                                v-bind:max-files="1"
                                                v-bind:files="tenderDocuments"
                                        />
                                    </div>
                                    <div class="col-md-4">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <br/>
                        <br/>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Documents</h4>

                                <div class="row">
                                    <div class="col-md-4">
                                    </div>
                                    <div class="col-md-4">
                                        <file-pond
                                                @updatefiles="handleFileSelected"
                                                v-bind:instantUpload="false"
                                                class-name="file-upload"
                                                style="cursor: pointer"
                                                ref="poFiles"
                                                label-idle="Please select to add documents"
                                                v-bind:allow-multiple="true"
                                                v-bind:max-files="20"
                                                v-bind:files="myFiles"
                                        />
                                    </div>
                                    <div class="col-md-4">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <br/>
                        <br/>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Supplier attachments</h4>

                                <table class="table table-bordered" v-if="supplier_attachments.length > 0">
                                    <tr>
                                        <th>Name</th>
                                        <th>Options</th>
                                    </tr>
                                    <tr v-for="(supplier_attachment,index)  in supplier_attachments">
                                        <td>{{ supplier_attachment }}</td>
                                        <td>
                                            <a href="#" class="btn btn-danger" @click="deleteSupplierAttachment(index)">Delete</a>
                                        </td>
                                    </tr>
                                </table>

                                <a @click="addSupplierAttachment" href="#" class="btn btn-danger float-right ml-5 mr-5">Add supplier attachment</a>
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

        <sweet-modal ref="suppliers" title="Add suppliers" width="60%" >
            <v-data-table
                    class="purple"
                    :hide-default-footer="true"
                    :rows-per-page-items="rowsPerPageItems"
                    v-model="selected_suppliers"
                    :headers="header_suppliers"
                    :items="suppliers"
                    item-key="id"
                    select-all>

                <template slot="items" slot-scope="props">
                    <td>
                        <v-checkbox
                                v-model="props.selected"
                                primary
                        ></v-checkbox>
                    </td>
                    <td>
                        {{ props.item.supplier_name }}
                    </td>
                    <td>
                        {{ props.item.email_address }}
                    </td>
                </template>

            </v-data-table>

            <nav style="margin-top: 20px;">
                <ul class="pagination justify-content-center">
                    <li v-if="pagination_suppliers.current_page > 1" class="page-item"><a @click.prevent="changePageSuppliers(pagination_suppliers.current_page - 1)" class="page-link" href="#">Previous</a></li>
                    <li v-for="page in pagesNumberSuppliers"
                        v-bind:class="[ page == isActivedSuppliets ? 'active' : '']" class="page-item"><a @click.prevent="changePageSuppliers(page)" class="page-link" href="#">{{ page }}</a></li>
                    <li v-if="pagination_suppliers.current_page < pagination_suppliers.last_page"  class="page-item"><a  @click.prevent="changePageSuppliers(pagination_suppliers.current_page + 1)"class="page-link" href="#">Next</a></li>
                </ul>
            </nav>

            <div class="text-center">
                <a @click="closeSuppliersModal" class="btn btn-danger btn-lg" > Save </a>
            </div>


        </sweet-modal>
        <sweet-modal ref="products" title="Add products" width="60%" >
            <v-data-table
                    class="purple"
                    :hide-default-footer="true"
                    :rows-per-page-items="rowsPerPageItems"
                    v-model="selected_products"
                    :headers="header_products"
                    :items="products"
                    item-key="id"
                    select-all>

                <template slot="items" slot-scope="props">
                    <td>
                        <v-checkbox
                                v-model="props.selected"
                                primary
                        ></v-checkbox>
                    </td>
                    <td>
                        {{ props.item.item_name }}
                    </td>
                    <td>
                        {{ props.item.product_code }}
                    </td>
                    <td>
                        <input class="form-control" v-model="props.item.qty_to_supply" />
                    </td>
                </template>
            </v-data-table>

            <nav style="margin-top: 20px;">
                <ul class="pagination justify-content-center">
                    <li v-if="pagination_products.current_page > 1" class="page-item"><a @click.prevent="changePageSuppliers(pagination_products.current_page - 1)" class="page-link" href="#">Previous</a></li>
                    <li v-for="page in pagesNumberProducts"
                        v-bind:class="[ page == isActivedProducts ? 'active' : '']" class="page-item"><a @click.prevent="changePageProducts(page)" class="page-link" href="#">{{ page }}</a></li>
                    <li v-if="pagination_products.current_page < pagination_products.last_page"  class="page-item"><a  @click.prevent="changePageProducts(pagination_products.current_page + 1)"class="page-link" href="#">Next</a></li>
                </ul>
            </nav>

            <div class="text-center">
                <a @click="closeProductsModal" class="btn btn-danger btn-lg" > Save </a>
            </div>
        </sweet-modal>
        <sweet-modal ref="addSupplierAttachment" title="Add supplier attachment" >

            <form method="post"  v-on:submit.prevent="validateBeforeSubmitSupplierAttachment">


                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Name</label> <br/>
                            <input type="text" class="form-control"  v-model="supplier_attachment_name" />
                        </div>
                    </div>
                </div>

                <button type="submit"  class="btn btn-danger btn-lg" > Save </button>
            </form>

            <div class="text-center">

            </div>
        </sweet-modal>
        <sweet-modal ref="addServices" title="Add service" >
            <form method="post"  v-on:submit.prevent="validateBeforeSubmitServices">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label><strong>Service Description:</strong></label> <br/>
                            <textarea style="width: 100%;" rows="4" class="form-control" v-model="services_name"></textarea>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label><strong>Qty/Pieces:</strong></label> <br/>
                            <input type="text" class="form-control"  v-model="service_pieces" />
                        </div>
                    </div>
                </div>

                <button type="submit"  class="btn btn-danger btn-lg" > Save </button>
            </form>

            <div class="text-center">

            </div>
        </sweet-modal>
        <sweet-modal ref="addCategory" title="Add Category" >

            <form method="post"  v-on:submit.prevent="validateBeforeSubmitCategory">

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label><strong>Category Title:</strong></label> <br/>
                            <input type="text" class="form-control" v-model="category_title" />
                        </div>
                    </div>
                </div>


                <button type="submit"  class="btn btn-danger btn-lg" > Save </button>
            </form>

            <div class="text-center">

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
    import vueFilePond from 'vue-filepond';
    import 'filepond/dist/filepond.min.css';
    import 'filepond-plugin-image-preview/dist/filepond-plugin-image-preview.min.css';
    import FilePondPluginFileValidateType from 'filepond-plugin-file-validate-type';
    import FilePondPluginImagePreview from 'filepond-plugin-image-preview';
    import DatePicker from 'vue2-datepicker';

    import 'vue2-datepicker/index.css';

    const FilePond = vueFilePond(FilePondPluginFileValidateType, FilePondPluginImagePreview);

    require('vue-toastr/src/vue-toastr.scss');


    Vue.use(Toastr);

    Vue.use(Vue2Filters);

    export default {
        name: "CreateRFQ",
        data: () => ({
            tenderDocuments:[],
            services_name:"",
            service_pieces:"",
            supplier_attachment_name:"",
            products:[],
            selected_suppliers:[],
            selected_products:[],
            supplier_attachments:[],
            rowsPerPageItems: [50, 100, 150, 200],
            suppliers:[],
            header_suppliers: [
                { text: 'Supplier Name', value: 'name' , sortable: false},
                { text: 'Email', value: 'email' , sortable: false},
            ],
            header_products:[
                { text: 'Product Name', value: 'name' , sortable: false},
                { text: 'SKU', value: 'name' , sortable: false},
                { text: 'Quantity', value: 'name' , sortable: false}
            ],
            pagination_products: {
                total: 0,
                per_page: 2,
                from: 1,
                to: 0,
                current_page: 1
            },
            pagination_suppliers: {
                total: 0,
                per_page: 2,
                from: 1,
                to: 0,
                current_page: 1
            },
            offset_suppliers: 4,
            offset_products: 4,
            lang: {
                days: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                months: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                pickers: ['next 7 days', 'next 30 days', 'previous 7 days', 'previous 30 days'],
                placeholder: {
                    date: 'Select Date',
                    dateRange: 'Select Date Range'
                }
            },
            rfq_types:["Open","Closed"],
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
                categories:[],
                evaluation_criteria:"",
                tender_document:[]

            },
            category_title:"",
            category_index:"",
            currencies:[],
            isLoading: false,
            fullPage: true,
            myFiles:[],
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getSupportedCurrencies();
            this.getDefaultCurrency();
            this.getSuppliers(this.pagination_suppliers.current_page);
            this.getInventoryItems(this.pagination_products.current_page);
        },
        methods:{
            addServices(category_index){
                this.category_index = category_index;
                this.$refs.addServices.open();
            },
            addCategory(){
                this.$refs.addCategory.open();
            },

            validateBeforeSubmitCategory(){
                this.$refs.addCategory.close();

                this.rfq.categories.push({
                    category_title:this.category_title,
                    products:[]
                })
            },

            validateBeforeSubmitServices(){
                this.$refs.addServices.close();

                this.rfq.categories[this.category_index].products.push({
                    id:0,
                    item_name:this.services_name,
                    product_code:"",
                    qty_to_supply:this.service_pieces
                });

               /* this.selected_products.push({
                    id:0,
                    item_name:this.services_name,
                    product_code:"",
                    qty_to_supply:this.service_pieces
                })*/
            },
            validateBeforeSubmitSupplierAttachment(){

                this.supplier_attachments.push(this.supplier_attachment_name);

                this.$refs.addSupplierAttachment.close();

            },

            handleTenderDocumentSelected(files){
                let file_exists = [];

                this.tenderDocuments = [];

                let self = this;

                files.forEach(function (file) {
                    if(!file_exists.includes(file.file.name)){
                        self.tenderDocuments.push(file.file);
                        file_exists.push(file.file.name)
                    }

                })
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
            addProducts(category_index){
                this.category_index = category_index;
                this.$refs.products.open();
            },
            addSupplierAttachment(){
                this.$refs.addSupplierAttachment.open();
            },
            addDocument(){

            },
            addSuppliers(){
                this.$refs.suppliers.open();
            },
            deleteSupplier(index){
                this.selected_suppliers.splice(index, 1);
            },
            deleteProduct(index){
                this.selected_products.splice(index, 1);
            },
            deleteSupplierAttachment(index){
                this.supplier_attachments.splice(index, 1);
            },
            closeSuppliersModal(){
                this.$refs.suppliers.close();
            },
            closeProductsModal(){

                this.$refs.products.close();

                let self = this;

                this.selected_products.forEach(function (product) {
                    self.rfq.categories[self.category_index].products.push({
                        id:product.id,
                        item_name:product.item_name,
                        product_code:"",
                        qty_to_supply:product.qty_to_supply
                    });
                });

            },
            getInventoryItems(page){
                var self = this;

                axios.get('/getInventoryItems?page='+page)
                    .then(
                        function(response){

                            self.products = response.data.data.map(function (product) {
                                return {id: product.id, item_name: product.item_name, product_code: product.product_code, qty_to_supply: "" }
                            });
                            self.pagination_products =  response.data.pagination;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            getSuppliers(page){
                let self = this;

                this.isLoading = true;

                axios.get('/getSuppliersJson?page='+page)
                    .then(
                        function(response){

                            self.isLoading = false;

                            self.suppliers = response.data.data;
                            self.pagination_suppliers =  response.data.pagination;


                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            validateBeforeSubmit(){
                this.saveAttachments();
            },
            getSupportedCurrencies(){
                let self = this;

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
            getDefaultCurrency(){
                let self = this;

                axios.get('/defaultCurrency')
                    .then(function (response){


                        let default_currency = response.data.currencies.filter(function (currency) {
                            return currency.name == response.data.default_currency
                        });

                        if(default_currency.length > 0){
                            self.currency = default_currency[0].code;
                        }


                    })
                    .catch(function (error) {

                    });
            },
            changePageSuppliers: function (page) {
                this.pagination_suppliers.current_page = page;
                this.getSuppliers(this.pagination_suppliers.current_page);
            },
            changePageProducts: function (page) {
                this.pagination_products.current_page = page;
                this.getSuppliers(this.pagination_products.current_page);
            },
            saveAttachments(){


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
                                self.rfq.documents.push(
                                    {
                                        document_url:response.data.fileUrl,
                                        document_name:response.data.fileName
                                    }
                                );

                                if(self.myFiles.length == self.rfq.documents.length){
                                    self.isLoading = false;
                                    self.saveTenderDocument();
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
                    this.saveTenderDocument()
                }

            },

            saveTenderDocument(){

                let self = this;

                this.isLoading = true;

                this.tenderDocuments.forEach(function (myFile){
                    let formData = new FormData();
                    formData.append('po_file', myFile);

                    axios.post("/uploadFile", formData, {
                        headers: {
                            'Content-Type': 'multipart/form-data'
                        }
                    }).then((response) => {


                        if(response.data.statusCode == 200){
                            self.rfq.tender_document.push(
                                {
                                    document_url:response.data.fileUrl,
                                    document_name:response.data.fileName
                                }
                            );

                            if(self.myFiles.length == self.rfq.documents.length){
                                self.isLoading = false;
                                self.saveRFQ();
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

                });

            },

            saveRFQ(){

                let self = this;
                this.rfq.suppliers = this.selected_suppliers;

                let products = [];

                /*self.rfq.categories.forEach(function (category) {

                    category.products.forEach(function (product) {
                        products.push({
                            item_name:product.item_name,
                            id:0,
                            qty_to_supply:product.qty_to_supply
                        });
                    });



                });*/



                this.rfq.products = products;
                this.rfq.supplier_attachments = this.supplier_attachments;

                this.isLoading = true;


                axios.post('/createRFQ',this.rfq)
                    .then(
                        function(response){

                            self.isLoading = false;


                            if(response.data.status_code == 200){

                                self.$toastr.s("RFQ saved successfully");

                                location.replace("/rfq");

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
            isActivedSuppliets: function () {
                return this.pagination_suppliers.current_page;
            },

            pagesNumberSuppliers: function () {
                if (!this.pagination_suppliers.to) {
                    return [];
                }
                var from = this.pagination_suppliers.current_page - this.offset_suppliers;
                if (from < 1) {
                    from = 1;
                }
                var to = from + (this.offset * 2);
                if (to >= this.pagination_suppliers.last_page) {
                    to = this.pagination_suppliers.last_page;
                }
                var pagesArray = [];
                while (from <= to) {
                    pagesArray.push(from);
                    from++;
                }
                return pagesArray;
            },
            isActivedProducts: function () {
                return this.pagination_suppliers.current_page;
            },

            pagesNumberProducts: function () {
                if (!this.pagination_suppliers.to) {
                    return [];
                }
                var from = this.pagination_suppliers.current_page - this.offset_suppliers;
                if (from < 1) {
                    from = 1;
                }
                var to = from + (this.offset * 2);
                if (to >= this.pagination_suppliers.last_page) {
                    to = this.pagination_suppliers.last_page;
                }
                var pagesArray = [];
                while (from <= to) {
                    pagesArray.push(from);
                    from++;
                }
                return pagesArray;
            }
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