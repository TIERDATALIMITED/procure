<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"

                 :is-full-page="fullPage"></loading>

        <form action="#" v-on:submit.prevent="validateBeforeSubmit" id="createIRFForm" class="form-horizontal" method="post" enctype="multipart/form-data">

            <input type="hidden" name="_token" :value="csrf" />

            <div class="form-body">

                <div class="col-md-12 mt-5" v-if="departments.length > 0">
                    <div class="form-group row">
                        <label class="control-label text-right col-md-4"><strong>Department:</strong></label>
                        <div class="col-md-4">
                            <select class="form-control custom-select" v-model="purchase_request_details.item_details.department_id"  name="department_id" v-validate="'required'">
                                <option value=""> -- Select -- </option>
                                <option v-for="department in departments" :value="department.department_id">{{ department.department_name }}</option>
                            </select>
                            <span class="label label-danger">{{ errors.first('department_id') }}</span>
                        </div>
                        <div class="col-md-4">

                        </div>
                    </div>
                </div>

                <br/>

                <div class="form-group row">
                    <label class="control-label text-right col-md-4"><strong>Internal Notes:</strong></label>
                    <div class="col-md-4">
                        <textarea style="width: 100%;" class="form-control" v-model="internal_notes" cols="10" rows="3" name="internal_notes" id="internal_notes"></textarea>
                    </div>
                    <div class="col-md-4">

                    </div>
                </div>

                <br/>
                <br/>

                <div class="row">
                    <div class="col-md-12">
                        <h3>Items</h3>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <table id="purchase_order_table" class="table">

                            <thead>
                                <tr>
                                    <th>Item Description</th>
                                    <th>Quantity</th>
                                    <th>Unit of Measure</th>
                                    <th>Remarks / Specifications</th>
                                </tr>
                            </thead>
                            <tbody>

                                    <tr v-for="(purchase_request,index) in purchase_request_details.items" :id="row_id">
                                        <td style="padding: 10px;">
                                            <div class="form-group">

                                                <multiselect v-model="purchase_request.product" v-if="purchase_request.is_inventory_item"   :options="items" :custom-label="nameWithLang" placeholder="Search item"  label="item_name" track-by="item_name">

                                                </multiselect>

                                                <textarea v-else  v-model="purchase_request.item_desc" class="form-control" rows="4" style="width: 100%;" placeholder="Item Description" name="item_description[]" required ></textarea>


                                            </div>
                                        </td>
                                        <td style="padding: 10px;">
                                            <div class="form-group">

                                                <input style="width: 100%;" type="number" class="form-control" placeholder="" v-model="purchase_request.quantity_requested"  name="qty[]" required />
                                            </div>
                                        </td>
                                        <td style="padding: 10px;">
                                            <select class="form-control" v-model="purchase_request.uom">
                                                <option value=""> -- Select -- </option>
                                                <option :value="uom.id" v-for="uom in uoms"> {{ uom.name }}</option>
                                            </select>
                                        </td>
                                        <td style="padding: 10px;">
                                            <div class="form-group">
                                                <input type="text" v-model="purchase_request.item_remarks" class="form-control" placeholder="" name="remarks[]" required />
                                            </div>
                                        </td>
                                        <td style="padding: 10px;">
                                            <button style="padding-top: 10px;"  v-on:click="deleteRow(purchase_request,index)" type="button" class="btn btn-danger btn-circle btn-lg"><i class="fa fa-times"></i> </button>
                                        </td>
                                    </tr>


                            </tbody>
                        </table>
                    </div>

                </div>

                <div class="row">

                    <div class="col-md-12">
                        <button style="margin-left: 10px;" class="btn btn-danger pull-right" type="button" v-on:click="addNewRow(false)" > <i class="fa fa-shopping-bag"></i>  Add new item </button>
                        <button class="btn btn-info pull-right" type="button" v-on:click="addNewRow(true)"> <i class="fa fa-plus-circle"></i> Add inventory item </button>
                    </div>

                </div>




                    <div class="row">

                        <!-- <div class="col-md-6" >
                             <div class="card ">
                                 <div class="card-header bg-default">
                                     <h4 class="m-b-0 text-black" style="font-weight: 700;">APPROVERS</h4>
                                 </div>
                                 <div class="card-body">
                                     <ul  class="list-group" style="margin-top: 20px;">

                                         <li style="margin-bottom: 0px;padding-bottom: 0px;"  v-for="approver in approvers"  class="list-group-item list-group-item-action flex-column align-items-start">
                                             <div class="d-flex w-100 justify-content-between">
                                                 <v-checkbox
                                                         :disabled="approver.budget_approver"
                                                         class="ma-0 pa-0"
                                                         :value="approver.id"
                                                         v-model="selected_approvers"
                                                         :label="approver.name"
                                                 ></v-checkbox>
                                             </div>
                                         </li>
                                     </ul>
                                 </div>
                             </div>
                        </div>-->
                    </div>

                <div class="row">


                    <div class="col-md-12">
                        <hr>
                    </div>

                </div>
                <div class="row">


                    <div class="col-md-12">
                        <div class="text-right">
                            <button class="btn btn-danger" type="submit"> Submit </button>
                        </div>
                    </div>
                </div>


            </div>

        </form>

        <sweet-modal ref="errorItems" icon="error">
            {{ error_message }}
        </sweet-modal>
        <sweet-modal ref="successItems" icon="success">
            {{ error_message }}
        </sweet-modal>
    </div>
</template>

<script>

    import Vue2Filters from 'vue2-filters';
    import {SweetModal} from 'sweet-modal-vue';
    import Multiselect from 'vue-multiselect';
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    Vue.use(Vue2Filters);


    export default {
        name: 'edit-irf-form',
        data: () => ({
            selected_approvers:[],
            department_id:"",
            po_items:[
                {
                    item_description: "",
                    qty:1,
                    remarks: "",
                    uom:"",
                    is_inventory_item: false,
                    value: null
                }
            ],
            purchase_request_details:{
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

            inventory_items:[{
                items: [],
                qty:1
            }],
            internal_notes:"",
            isLoading: false,
            fullPage: true,
            items:[],
            row_count:0,
            row_bind_action:"",
            error_message:"",
            row_id:"purchase-order-row-0",
            approvers:[],
            departments:[],
            uoms:[],
            irf_id:"",
            items_to_delete:[],
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            let url_arr = location.href.split("/");

            this.irf_id = url_arr[5];

            //this.getBudgets();
            this.getInventoryItems();
            this.getUoMs();
            this.getDepartments();
            this.getPurchaseRequestDetails();
            //this.getApprovers()
        },
        methods:{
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
            getDepartments(){

                let self = this;

                axios.get('/getEmployeeDepartments')
                    .then(function (response){

                        self.departments = response.data
                    })
                    .catch(function (error) {

                    });
            },
            getUoMs(){
                var self = this;

                axios.get('/getUoMs')
                    .then(
                        function(response){


                            self.uoms = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            getApprovers(){
                var self = this;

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
            nameWithLang ({ id, item_name }) {
                return `${item_name}`
            },
            getInventoryItems(){
                var self = this;

                axios.get('/getUnpaginatedInventoryItems')
                    .then(
                        function(response){

                            //self.inventory_items[0].items = response.data;
                            self.items = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },

            formatPrice(value) {
                let val = (value/1).toFixed(2).replace(',', '.');
                return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")
            },

            deleteRow(purchase_request, index){
                this.items_to_delete.push(purchase_request.id);
                this.purchase_request_details.items.splice(index, 1);
            },

            addNewRow(is_inventory_item){



                this.row_count++;
                this.row_id = "purchase-order-row-"+this.row_count;
                this.row_bind_action = "$('#purchase-order-row-"+this.row_count+"').remove()";

                this.purchase_request_details.items.push({
                    item_desc: "",
                    quantity_requested:1,
                    item_remarks: "",
                    uom:"",
                    is_inventory_item: is_inventory_item,
                    value: null

                });

            },

            getBudgets(){
                var self = this;

                axios.get('/getBudgets')
                    .then(
                        function(response){

                            console.log(response.data);

                            self.budgets = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },

            submitRequest(){
                let self = this;

                this.isLoading = true;

                this.purchase_request_details.items_to_delete = this.items_to_delete;
                this.purchase_request_details.internal_notes = this.internal_notes;
                this.purchase_request_details.irf_id = this.irf_id;



                axios.post('/createIRF',this.purchase_request_details)
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){


                                self.$refs.successItems.open();

                                self.error_message = response.data.message;

                                location.replace("/allIRFs");
                            }

                            else{

                                self.error_message = response.data.message;
                                self.$refs.errorItems.open();


                            }

                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;

                        });

            },
            validateBeforeSubmit(){

                this.submitRequest();

            },

        },
        components:{
            SweetModal,
            Multiselect,
            Loading
        }
    }
</script>
