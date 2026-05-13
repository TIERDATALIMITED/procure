<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

        <div class="container-fluid" >
            <div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h3 class="text-themecolor">Purchase Request Details -
                        <span class="badge badge-warning" v-if="purchase_request_details.item_details.status == 'pending'" > {{ purchase_request_details.item_details.status }}</span>
                        <span class="badge badge-primary" v-else-if="purchase_request_details.item_details.status == 'approved'" >{{ purchase_request_details.item_details.status }}</span>
                        <span class="badge badge-danger" v-else-if="purchase_request_details.item_details.status == 'cancelled' || purchase_request_details.item_details.status == 'rejected'" >{{ purchase_request_details.item_details.status }}</span>
                        <span class="badge badge-success" v-else-if="purchase_request_details.item_details.status == 'delivered'" >{{  purchase_request_details.item_details.status }}</span>
                    </h3>
                </div>
                <div class="col-md-7">
                    <!--<a class="btn btn-danger pull-right ml-5" href="#" @click="downloadQuotation" v-if="permissions.includes('Procurement') && purchase_request_details.item_details.status == 'pending'"><i class="fa fa-file-excel-o"></i> Generate quotation </a>-->
                    <!--<a class="btn btn-success pull-right " href="#" @click="openUploadQuotation" v-if="permissions.includes('Procurement') && purchase_request_details.item_details.status == 'pending'"><i class="fa fa-file-import"></i> Import quotation </a>-->
                    <a class="btn btn-success pull-right " href="#" @click="openAddSupplierQuotation" v-if="permissions.includes('Procurement') /*&& purchase_request_details.item_details.status == 'pending'*/"><i class="fa fa-file-import"></i> Add quotation </a>
                    <a class="btn btn-success pull-right " :href="'/department/'+purchase_request_details.item_details.department_id+'/'+purchase_request_details.item_details.id+'/createPurchaseOrder'"  v-if="purchase_request_details.item_details.status == 'approved'"> Create Purchase Order </a>
                    <a class="btn btn-primary pull-right  mr-5" :href="'/viewIRFQuotations/'+this.irf_id" ><i class="fa fa-eye"></i> View quotations </a>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-body printableArea">
                        <div class="row">
                            <table class="table table-bordered">
                                <tr>
                                    <th>PR No.</th>
                                    <td>{{ purchase_request_details.item_details.irf_no }}</td>
                                    <th>Date of request:</th>
                                    <td>{{ purchase_request_details.item_details.date_of_request  }}</td>
                                    <th>Department.</th>
                                    <td>{{ purchase_request_details.item_details.department_name }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="row">
                            <div class="col-md-12">

                                <div class="table-responsive m-t-40" style="clear: both;">

                                    <v-data-table
                                            class="purple"
                                            :hide-default-footer="true"
                                            :rows-per-page-items="rowsPerPageItems"
                                            v-model="items_selected"
                                            :headers="headers"
                                            :items="purchase_request_details.items"
                                            item-key="id"
                                    >
                                        <template slot="items" slot-scope="props">
                                           <!-- <td>
                                                <v-checkbox
                                                        v-model="props.selected"
                                                        primary
                                                ></v-checkbox>
                                            </td>-->
                                            <td>{{ props.item.item_desc }}</td>

                                            <td> {{ props.item.quantity_requested }}</td>
                                            <td> {{ props.item.uom_name }}</td>
                                            <td>{{ props.item.item_remarks }}</td>

                                            <td> {{ props.item.quotations }}</td>

                                            <td>
                                                {{ props.item.selected_supplier }}
                                            </td>
                                            <!--<td>
                                                <button v-if="props.item.selected_supplier == 'Not selected'" data-toggle="tooltip"  data-placement="top" data-original-title="Add Quotation"   class="btn btn-success"> <i class="fa fa-plus-circle"></i> </button>

                                                <a v-if="props.item.quotations > 0" data-toggle="tooltip"  :href="'/viewQuotation/'+purchase_request_details.item_details.id+'/'+ props.item.id +'/'+props.item.item_desc"  data-placement="top" data-original-title="View Quotations"   class="btn btn-info"> <i class="fa fa-eye"></i> </a>
                                            </td>-->
                                        </template>
                                    </v-data-table>




                                </div>
                            </div>
                        </div>
                        <br/>
                        <br/>
                        <div class="row">

                            <div class="col-md-4">
                                <div class="list-group">
                                    <div href="javascript:void(0)" class="list-group-item active">
                                        Approvals
                                    </div>

                                    <li v-for="approver in purchase_request_details.approvers"  class="list-group-item"    >
                                        <b>{{ approver.name }} </b>
                                        <span class="pull-right" v-if="approver.approval_status == 'approved'" ><i style="color: green; font-size:24px;" class="fa fa-check-circle"></i></span>
                                        <span class="pull-right" v-else-if="approver.approval_status == 'rejected'"><i  style="color: red; font-size:24px;" class="fa fa-times-circle"></i></span>
                                        <span class="pull-right" v-else><i  style="font-size:24px;" class="fa fa-question"></i></span>
                                    </li>
                                </div>
                            </div>


                            <div class="col-md-3">

                                <button class="btn btn-success btn-block" @click="openApproveIRF" v-if="purchase_request_details.can_approve_irf && purchase_request_details.item_details.status == 'pending'" type="button">  Approve  </button>

                                <button class="btn btn-danger btn-block" @click="openRejectModalIRF"  v-if="purchase_request_details.can_approve_irf && purchase_request_details.item_details.status == 'pending'" data-target="#cancelIRFModal" type="button">  Reject </button>


                                <!--<a v-if="purchase_request_details.item_details.status == 'approved'" class="btn btn-danger btn-block" :href="'/downloadIRF/'+ purchase_request_details.item_details.id"  >  Download </a>
-->
                            </div>


                            <div class="col-md-5">
                                <div class="card-body well" style="padding-bottom: 20px;">


                                    <div class="chat-right-aside" style="background-color: #EDF1F4;width: 100%;border: 2px solid #d0dae2;">

                                        <div class="chat-main-header">
                                            <div class="p-20 b-b" style="padding-top: 10px; padding-left: 10px;">
                                                <h3 class="box-title">Comments</h3>
                                            </div>
                                        </div>

                                        <div class="chat-rbox" style="width: 100%;">
                                            <ul class="chat-list" style="width: 100%;">
                                                <!--chat Row -->

                                                <li v-for="irf_comment in purchase_request_details.comments" style="width: 100%;">
                                                    <div class="chat-content" style="width: 100%;">

                                                        <div class="box " style="color:#000;width: 100%;margin: 0px;padding: 0px;">

                                                            <h5 style="font-weight: 700;color:#000;margin-bottom: 5px;">{{ irf_comment.name }}</h5>

                                                            <div style="width: 100%;margin-bottom: 5px;" v-html="irf_comment.item_comment">

                                                            </div>

                                                            <ul style="margin-left: -10px;">
                                                                <li style="border-bottom: none;margin-left: -10px;" v-for="irf_comment_file in irf_comment.files"> <a target="_blank" :href="irf_comment_file.url">{{ irf_comment_file.file_name }}</a> </li>
                                                            </ul>


                                                            <span class="text-gray">{{ irf_comment.created_at }} </span>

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

                        </div>

                    </div>
                </div>
            </div>
        </div>

        <sweet-modal ref="approveIRF" icon="warning">
            Please confirm purchase request approval ?

            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="approveIRF()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>

        <sweet-modal ref="rejectIRF" icon="warning">
            Reject approval of this purchase request ?

            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="rejectIRF()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>

        <sweet-modal ref="addSupplierQuotation" title="Add supplier quotation" width="50%" >

            <form method="post" v-on:submit.prevent="uploadQuotationFileToServer" >
                <div class="form-group">
                    <label>Supplier:</label> <br/>
                    <select class="form-control" v-model="quotation_supplier_id">
                        <option value=""> -- Select -- </option>
                        <option :value="supplier.id" v-for="supplier in suppliers"> {{  supplier.supplier_name}}</option>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <table class="table">
                            <tr >
                                <th>Item</th>
                                <th>Qty</th>
                                <th>Unit Cost</th>
                                <th>Line Total</th>
                            </tr>
                            <tr v-for="item in purchase_request_details.items">
                                <td>{{ item.item_desc }} </td>
                                <td>{{ item.quantity_requested }}</td>
                                <td><input type="number" class="form-control" v-model="item.cost" /></td>
                                <td>{{ item.quantity_requested * item.cost | currency("KES ", 2) }}</td>
                            </tr>
                        </table>
                    </div>
                </div>




                <div class="form-group">
                    <label>Supplier Quotation File </label> <br/>
                    <input type="file" class="form-control" ref="supplier_quotation_file" name="supplier_quotation_file" @change="uploadSupplierQuotationFile"/>
                </div>

                <br/>

                <div class="form-group">

                    <label for="mark-as-selected">
                        <input id="mark-as-selected" type="checkbox" name="mark_as_selected" value="true" v-model="mark_as_selected" /> <strong>Mark as selected</strong>
                    </label>
                </div>
                <hr/>

                <button type="submit" class="btn btn-danger pull-right" >Save</button>
            </form>

        </sweet-modal>

        <!--<sweet-modal ref="importQuotation" title="Import quotation" width="30%" >

            <form method="post" v-on:submit.prevent="uploadQuotationFileToServer" >
                <div class="form-group">
                    <label>Supplier:</label> <br/>
                    <select class="form-control" v-model="quotation_supplier_id">
                        <option value=""> &#45;&#45; Select &#45;&#45; </option>
                        <option :value="supplier.id" v-for="supplier in suppliers"> {{  supplier.supplier_name}}</option>
                    </select>
                </div>



                <div class="form-group">
                    <label>Quotation File (In excel format)</label> <br/>
                    <input type="file" class="form-control" ref="quotation_file" @change="uploadQuotationFile"/>
                </div>

                <div class="form-group">
                    <label>Supplier Quotation File </label> <br/>
                    <input type="file" class="form-control" ref="supplier_quotation_file" @change="uploadSupplierQuotationFile"/>
                </div>
                <hr/>

                <button type="submit" class="btn btn-danger pull-right" >Save</button>
            </form>

        </sweet-modal>-->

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
            mark_as_selected:false,
            supplier_quotation:{
                supplier:"",
                items:[]
            },

            supplier_quotation_file:"",
            quotation_supplier_id:"",
            rowsPerPageItems: [50, 100, 150, 200],
            irf_id:"",
            can_approve_invoice:false,
            permissions:[],
            file_names:[],
            invoice_file:"",
            invoice:{
                amount:"",
                invoice_num:""
            },
            error_message:"",
            poExists: true,
            amountToBePaid:"",
            deliveryNote:"",
            fullfillment_date:"",
            headers: [
                { text: 'Item Name', value: 'name' , sortable: false},
                { text: 'Qty', value: 'po_number', sortable: false },
                { text: 'UoM', value: 'uom', sortable: false },
                { text: 'Description', value: 'gross_amount' , sortable: false},
                { text: 'Quotation(s)', value: 'from' , sortable: false},
                { text: 'Preferred Supplier', value: 'status' , sortable: false}
            ],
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
            purchase_request_details:{
                can_approve_irf:false,
                item_details: {
                    irf_no: "",
                    date_of_request: "",
                    status: "",
                    name: "",
                    id: "",
                    dept_code: "",
                    department_id: ""
                },
                "items": [

                ],
                "comments": [

                ],

                "approver": true,
                "approved": true,
                "rejected": false,
                "approvers": [

                ],
            },
            irf_file:{},
            items_selected:[],
            suppliers:[],
            quotation_file:"",
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            let url_arr = location.href.split("/");

            this.irf_id = url_arr[4];

            this.getPurchaseRequestDetails();
            this.getSuppliersJson();
            this.getPermissions();

        },
        methods:{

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

                            self.irf_file.fileUrl = response.data.fileUrl;
                            self.irf_file.fileName = response.data.fileName;
                            self.irf_file.fileSize = response.data.fileSize;

                            self.addCommentPR()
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
                    this.addCommentPR()
                }

            },
            addCommentPR(){

                if(this.$refs.comment_upload_file.files.length > 0 || this.comment.trim() != ""){

                    let self = this;

                    this.isLoading = true;



                    axios.post('/addPRComment', {
                        irf_id: this.irf_id,
                        comment: this.comment,
                        comment_file: this.irf_file
                    } )
                        .then(
                            function(response){

                                self.isLoading = false;

                                if(response.data.status_code == 200){
                                    self.comment = "";
                                    self.$toastr.s("Comment added!");

                                    self.getPurchaseRequestDetails();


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
            getPermissions(){
                let self = this;

                //this.isLoading = true;

                axios.get('/getUserPermissions')
                    .then(function (response){

                        self.isLoading = false;

                        self.permissions = response.data.permissions;

                        console.log(self.permissions);


                    })
                    .catch(function (error) {
                        self.loading = false;
                        self.$toastr.e("An error occurred. Please try again");
                    });
            },
            openUploadQuotation(){
                this.$refs.importQuotation.open();
            },
            openAddSupplierQuotation(){
                this.$refs.addSupplierQuotation.open();
            },
            uploadQuotationFile(){
                this.quotation_file = this.$refs.quotation_file.files[0];
            },
            uploadSupplierQuotationFile(){

                this.supplier_quotation_file = this.$refs.supplier_quotation_file.files[0];

                console.log(this.supplier_quotation_file);
            },
            uploadQuotationFileToServer(){

                   if(this.quotation_supplier_id){
                       this.$refs.addSupplierQuotation.close();

                       let self = this;

                       this.isLoading = true;

                       console.log(this.supplier_quotation_file);

                       let formData = new FormData();
                       //formData.append('quotation_file', this.quotation_file);
                       formData.append('supplier_quotation_file', this.supplier_quotation_file);
                       formData.append('supplier_id', this.quotation_supplier_id);
                       formData.append('irf_id', this.irf_id);
                       formData.append('mark_as_selected',this.mark_as_selected);
                       formData.append('items', JSON.stringify(this.purchase_request_details.items) );

                       axios.post("/importQuotation", formData, {
                           headers: {
                               'Content-Type': 'multipart/form-data'
                           }
                       }).then((response) => {
                           self.isLoading = false;

                           if(response.data.status_code == 200){
                               self.isLoading = false;

                               self.$toastr.s("Quotation imported successfully.");

                               self.getPurchaseRequestDetails();

                           }
                           else{

                               self.isLoading = false;
                               self.$toastr.e(response.data.message);
                           }
                       })
                           .catch(error => {

                               console.log(error);
                               self.isLoading = false;
                               self.$toastr.e("An error occurred. Please try again");
                           });
                   }
                   else{
                       this.$toastr.e("Please select supplier to proceed.");
                   }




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

            downloadQuotation(){

                this.$refs.rejectIRF.close();

                let self = this;

                this.isLoading = true;

                axios.post('/generateQuotation', this.items_selected)
                    .then(
                        function(response){

                            self.isLoading = false;


                            location.replace(response.data.message);




                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            self.$toastr.e("An error ocurred. Please contact system admin");
                            console.log(error);
                        });

            },

            openApproveIRF(){
                this.$refs.approveIRF.open();
            },
            openRejectModalIRF(){
                this.$refs.rejectIRF.open();
            },

            getPurchaseRequestDetails(){
                let self = this;

                this.isLoading = true;

                axios.get('/purchaseRequestDetails/'+ this.irf_id)
                    .then(
                        function(response){

                            self.isLoading = false;

                            self.purchase_request_details = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false
                            console.log(error);
                        });
            },

            rejectIRF(){

                    this.$refs.rejectIRF.close();

                    let self = this;

                    this.isLoading = true;

                    axios.post('/rejectIRF', {irf_id:  this.irf_id})
                        .then(
                            function(response){


                                self.isLoading = false;

                                if(response.data.status_code == 200){
                                    self.$toastr.s("Purchase request rejected");
                                    self.getPurchaseRequestDetails();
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

            approveIRF(){
                this.$refs.approveIRF.close();

                let self = this;

                this.isLoading = true;


                axios.post('/approveIRF', {irf_id:  this.irf_id})
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){
                                self.$toastr.s("Purchase request approved");
                                self.getPurchaseRequestDetails();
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
