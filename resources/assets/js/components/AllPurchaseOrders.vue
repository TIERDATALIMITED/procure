<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"

                 :is-full-page="fullPage"></loading>

        <div class="row">
            <div class="col-md-8">
                <ul class="nav nav-pills " role="tablist">
                    <li class="nav-item"> <a style="font-weight: 700;font-size:1.2em;" class="nav-link active" @click="filterRequests('all')" data-toggle="tab" href="#pos" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">ALL</span></a> </li>
                    <li class="nav-item"> <a style="font-weight: 700;font-size:1.2em;"  class="nav-link" @click="filterRequests('pending')" data-toggle="tab" href="#pos" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">PENDING</span></a> </li>
                    <li class="nav-item"> <a style="font-weight: 700;font-size:1.2em;" class="nav-link" @click="filterRequests('approved')" data-toggle="tab" href="#pos" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">APPROVED</span></a> </li>
                    <li class="nav-item"> <a  style="font-weight: 700;font-size:1.2em;" class="nav-link" @click="filterRequests('not approved')" data-toggle="tab" href="#pos" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">NOT APPROVED</span></a> </li>
                    <li class="nav-item"> <a style="font-weight: 700;font-size:1.2em;" class="nav-link" @click="filterRequests('cancelled')" data-toggle="tab" href="#pos" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">CANCELLED</span></a> </li>
                    <li class="nav-item">
                        <div class="dropdown">
                            <button style="font-size:1.2em;font-weight: 700;margin-right: 10px;" class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                MORE
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <a style="font-size: 1.2em;" class="dropdown-item" @click="filterRequests('rejected')" href="#">Rejected</a>
                                <a style="font-size: 1.2em;" class="dropdown-item" @click="filterRequestByDeliveryStatus('not delivered')" href="#">Undelivered</a>
                                <a style="font-size: 1.2em;" class="dropdown-item" @click="filterRequestByPaymentStatus('paid')" href="#">Paid</a>
                                <a  style="font-size: 1.2em;" class="dropdown-item" @click="filterRequestByDeliveryStatus('not delivered')" href="#">Delivered</a>
                                <a style="font-size: 1.2em;" class="dropdown-item"  @click="filterArchivedRequests()" href="#">Archived</a>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="col-md-4">
                <div v-if="items_selected.length > 0" class="btn-group pull-right" style="margin-bottom: 20px; margin-top: 30px;">
                    <button type="button" class="btn btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Bulk actions
                    </button>
                    <div class="dropdown-menu">
                        <a style="cursor: pointer;" v-if="items_selected.length <= number_of_pending_pos && number_of_pending_pos > 0 && can_approve" @click="openApproveModalBulk" class="dropdown-item" >Approve</a>
                        <a style="cursor: pointer;" @click="openArchiveModalBulk()"  class="dropdown-item" >Archive</a>
                        <a style="cursor: pointer;" @click="openCancelModalBulk()"  class="dropdown-item" >Cancel</a>
                        <a style="cursor: pointer;" @click="openRejectModalBulk()"  class="dropdown-item">Reject</a>
                        <a style="cursor: pointer;" @click="openAutoApproveBulk()"  class="dropdown-item">Auto Approve</a>
                    </div>
                </div>
                <div v-else>
                    <div class="input-group mb-3">
                        <a data-toggle="tooltip" title="Filter Options" style="font-size: 20px;margin-top: 7px;color:#888888;margin-right: 30px;" href="#" @click="toggleMoreFilters"><i class="i-Filter-2" ></i> </a> &nbsp;
                        <input @keyup.enter="searchItem" placeholder="Search By PO #, budget, supplier, creator" type="text" v-model="search_item" class="form-control"  aria-label="" aria-describedby="basic-addon1">
                        <div class="input-group-append">
                            <button style="background-color: #3e59b0;"  @click="searchItem" class="btn btn-info" type="button"> <i style="font-size: 15px;" class="fa fa-search fa-2x"></i> </button>
                        </div>
                    </div>

                    <!--<div class="input-group mb-3">
                        <input type="text" autocomplete="off" class="form-control"   name="search"  />
                        <div class="input-group-append">
                            <vue-ladda  :loading="loading"  data-style="slide-left" button-class="btn btn-success">Search</vue-ladda>
                        </div>
                    </div>-->
                </div>

            </div>
        </div>

        <div class="row" v-show="moreFilters">

            <div class="col-md-3">
                <div class="form-group m-t-40">
                    <label  class="col-form-label" style="font-weight: 700;">Budgets:</label> <br/>
                    <div >
                        <multiselect  @input="filterByBudget"   v-model="morefilter.selected_budget" :options="budgets"  placeholder="Search budget"  label="budget_name" track-by="budget_name"></multiselect>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group m-t-40">
                    <label  class="col-form-label" style="font-weight: 700;">Suppliers:</label> <br/>
                    <div >
                        <multiselect @input="filterBySuppliers"   v-model="morefilter.selected_supplier" :options="suppliers"  placeholder="Search supplier"  label="supplier_name" track-by="supplier_name"></multiselect>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group m-t-40">
                    <label  class="col-form-label" style="font-weight: 700;">Requesters:</label> <br/>
                    <div >
                        <multiselect @input="filterByRequester"    v-model="morefilter.selected_requester" :options="users"  placeholder="Search requester"  label="name" track-by="name"></multiselect>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group m-t-40">
                    <label for="duration-filter" class="col-form-label" style="font-weight: 700;">Duration:</label> <br/>
                    <div >
                        <select v-model="morefilter.selected_num_of_days" name="duration-filter" id="duration-filter" class="form-control" @change="filterByDates">
                            <option value=""> -- Select -- </option>
                            <option value="7">Last 7days</option>
                            <option value="30">Last 30days</option>
                            <option value="60">Last 60days</option>
                            <option value="90">Last 90days</option>
                            <option value="180">Last 180days</option>
                            <option value="30">Last 1year</option>
                        </select>
                    </div>
                </div>
            </div>

        </div>


        <!-- Tab panes -->
        <div class="tab-content" >
            <div class="tab-pane active" id="pos" role="tabpanel">

                    <v-card>
                        <v-data-table
                                class="purple"
                                :hide-default-footer="true"
                                :rows-per-page-items="rowsPerPageItems"
                                v-model="items_selected"
                                :headers="headers"
                                :items="purchase_orders"
                                item-key="id"
                                select-all
                        >
                            <template slot="items" slot-scope="props">
                                <tr style="cursor: pointer;" @click="navigatePoDetails(props.item.id, $event)">
                                    <td>
                                        <v-checkbox
                                                v-model="props.selected"
                                                primary
                                        ></v-checkbox>
                                    </td>
                                    <td>
                                        <a :href="'/poDetails/'+props.item.id"  > {{ props.item.submitted_on }} </a>
                                    </td>

                                    <td>
                                        <span v-if="props.item.status == 'approved'">{{ props.item.po_number }} </span>
                                        <span v-else >N/A</span>
                                    </td>
                                    <td>
                                        {{ props.item.total }}
                                    </td>
                                    <td>
                                        {{ props.item.from }}
                                    </td>
                                    <td>
                                        {{ props.item.supplier_name}}
                                    </td>
                                    <td>
                                        <span class="badge badge-primary" v-if="props.item.status == 'approved'">{{ props.item.status }}</span>
                                        <span class="badge badge-danger" v-if="props.item.status == 'cancelled' || props.item.status == 'rejected'">{{ props.item.status }}</span>
                                        <span class="badge badge-success" v-if="props.item.status == 'delivered'">{{ props.item.status }}</span>
                                        <span class="badge badge-warning" v-if="props.item.status == 'pending'">{{ props.item.status }}</span>
                                    </td>

                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                Action
                                            </button>
                                            <div class="dropdown-menu">
                                                <a v-if="props.item.status == 'pending' && can_approve" href="#" @click="openApprovePOModal(props.item)" class="dropdown-item">Approve</a>
                                                <a v-if="props.item.status == 'pending' && can_approve" href="#" @click="openRejectPOModal(props.item)" class="dropdown-item">Reject</a>
                                                <a :href="'/poDetails/'+props.item.id"  class="dropdown-item">Show</a>
                                                <a v-if="props.item.status == 'approved'" :href="'/downLoadPO/'+props.item.id" class="dropdown-item">PDF</a>
                                                <a :href="'/purchaseOrder/copy/'+props.item.id" class="dropdown-item">Copy</a>
                                                <a v-if="props.item.status == 'approved' && props.item.po_number == null" href="#" @click="openRegeneratePoNumberPOdialog(props.item)" class="dropdown-item">Regenerate PO Number</a>
                                                <a v-if="props.item.status == 'pending' || props.item.status == 'cancelled' || props.item.status == 'approved'" href="#" @click="openDeletePOdialog(props.item)" class="dropdown-item">Archive</a>
                                                <!--<a class="dropdown-item">Approval Override</a>-->
                                                <a v-if="props.item.status == 'pending' || current_company.name=='Centum Investment Company Limited'"  :href="'/purchaseOrder/edit/'+props.item.id"  class="dropdown-item">Edit</a>
                                                <a href="#" class="dropdown-item" v-if="props.item.status == 'pending'" @click="openCancelAndReviseModal(props.item)">Cancel and Revise</a>
                                                <a v-if="props.item.status == 'pending'" class="dropdown-item" @click="resendPOs(props.item)">Resend</a>
                                                <a href="#" v-if="props.item.status != 'cancelled' && props.item.status != 'approved'" class="dropdown-item" @click="openCancelModal(props.item)">Mark as Cancelled</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </v-data-table>
                    </v-card>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <a @click="exportToExcel" class="btn btn-danger btn-lg" style="color:#fff;border-radius: 0px;font-weight:bolder;"> <i class="fa fa-file-pdf-o"></i> EXPORT TO EXCEL  </a>
            </div>
            <div class="col-md-6">
                <nav v-if="!isSearchActive" aria-label="Page navigation float-right" style="margin-top: 20px;">
                    <ul class="pagination justify-content-center">
                        <li v-if="pagination.current_page > 1" class="page-item"><a @click.prevent="changePage(pagination.current_page - 1)" class="page-link" href="#">Previous</a></li>
                        <li v-for="page in pagesNumber"
                            v-bind:class="[ page == isActived ? 'active' : '']" class="page-item"><a @click.prevent="changePage(page)" class="page-link" href="#">{{ page }}</a></li>
                        <li v-if="pagination.current_page < pagination.last_page"  class="page-item"><a  @click.prevent="changePage(pagination.current_page + 1)" class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>
                <nav v-if="isSearchActive" aria-label="Page navigation float-right" style="margin-top: 20px;">
    <ul class="pagination justify-content-center">
        <li v-if="pagination2.current_page > 1" class="page-item"><a @click.prevent="changePage2(pagination2.current_page - 1)" class="page-link" href="#">Previous</a></li>
        <li v-for="page in pagesNumber2"
            v-bind:class="[ page == isActived2 ? 'active' : '']" class="page-item"><a @click.prevent="changePage2(page)" class="page-link" href="#">{{ page }}</a></li>
        <li v-if="pagination2.current_page < pagination2.last_page"  class="page-item"><a  @click.prevent="changePage2(pagination2.current_page + 1)" class="page-link" href="#">Next</a></li>
    </ul>
</nav>
            </div>
        </div>

        <sweet-modal ref="cancelPO" icon="warning">
            {{ error_message }}
            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="cancelPO()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>
        <sweet-modal ref="cancelAndRevisePO" icon="warning">
            {{ error_message }}
            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="cancelAndRevisePO()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>
        <sweet-modal ref="cancelPOBulk" icon="warning">
            Do you really want to cancel the PO(s) ?
            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="cancelPOBulk()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>
        <sweet-modal ref="approvePOBulk" icon="warning">
            Do you really want to approve the PO(s) ?
            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="approveBulk()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>
        <sweet-modal ref="archivePOBulk" icon="warning">
            Do you really want to archive the PO(s) ?
            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="archivePOBulk()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>
        <sweet-modal ref="resendPOToApprovers" icon="warning">
            Resend purchase order to approvers?
            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="resendPOToApprover()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>
        <sweet-modal ref="rejectPOBulk" icon="warning">
            Do you really want to reject the PO(s) ?
            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="rejectBulk()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>
        <sweet-modal ref="successCancelledPO" icon="success">
            Purchase order cancelled.
        </sweet-modal>
        <sweet-modal  ref="comments"  >

            <div class="row">
                <div class="col-md-12">
                    <h3> <span style="text-transform: capitalize;"> {{ bulk_action_type }} </span> - Add your Comments </h3>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">

                    <textarea v-model="additional_comments" class="form-control" style="width: 100%" rows="5" id="additional_comments" name="additional_comments"></textarea>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="approveBulk()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Submit</button>
                    </div>
                </div>
            </div>

        </sweet-modal>
        <sweet-modal ref="successPORejected" icon="success">
            Purchase order marked as rejected.
        </sweet-modal>
        <sweet-modal ref="successPO" icon="success">
            External requisition(s) approved.
        </sweet-modal>
        <sweet-modal ref="errorPO" icon="error">
            {{ error_message }}
        </sweet-modal>
        <sweet-modal ref="archivePO" icon="warning">
            Are you sure you want to archive this PO ?

            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="deletePo()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>
        <sweet-modal ref="regeneratePO" icon="warning">
            Are you sure you want to regenerate purchase request No. ?

            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="regeneratePoNumber()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>
        <sweet-modal ref="approvePO" icon="warning">
            Please confirm purchase order approval ?

            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="approvePO()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>
        <sweet-modal ref="rejectPO" icon="warning">
            Reject approval of this purchase order ?

            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="rejectPO()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>

      <sweet-modal ref="autoApprovePO" icon="warning">
        Auto approve selected POs

        <hr/>
        <div class="row">
          <div class="col-md-12">
            <div style="text-align: center;">
              <button @click="autoApprovePO()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
            </div>
          </div>
        </div>
      </sweet-modal>
    </div>
</template>

<script>

    import Toastr from 'vue-toastr';
    import VueLadda from 'vue-ladda';
    import {SweetModal} from 'sweet-modal-vue';

    import 'vuetify/dist/vuetify.min.css';
    import Multiselect from 'vue-multiselect';

    require('vue-toastr/src/vue-toastr.scss');
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    Vue.use(Toastr);
    Vue.component('vue-ladda', VueLadda);


    export default {
        name: 'purchase-orders3',
        data: () => ({
            morefilter:{
                selected_supplier:"",
                selected_budget:"",
                selected_requester:"",
                selected_num_of_days:""
            },

            rowsPerPageItems: [50, 100, 150, 200],
            headers: [
                { text: 'DATE', value: 'name' , sortable: false},
                { text: 'PO NUMBER', value: 'po_number', sortable: false },
                { text: 'GROSS AMOUNT', value: 'gross_amount' , sortable: false},
                { text: 'FROM', value: 'from' , sortable: false},
                { text: 'SUPPLIER', value: 'supplier' , sortable: false},
                { text: 'STATUS', value: 'status' , sortable: false},
                { text: 'OPTIONS', value: 'options' , sortable: false}
            ],
            error_message:"",
            page2: 1,
            additional_comments:"",
            from_date:"",
            items_selected:[],
            to_date:"",
            purchase_orders: [],
            purchase_order: {},
            filtered_purchase_orders:[],
            search_item:"",
            status:"all",
            loading:false,
            isLoading: false,
            fullPage: true,
            allSelected: false,
            show_actions: false,
            selected_items:[],
            bulk_action_type: "",
            number_of_pending_pos:0,
            pagination: {
                total: 0,
                per_page: 2,
                from: 1,
                to: 0,
                current_page: 1
            },
            isSearchActive: false,
            pagination2:{
                total: 0,
                per_page: 2,
                from: 1,
                to: 0,
                current_page: 1
            },
            offset: 4,
            budgets:[],
            current_company: [],
            budget:"all",
            requester:"all",
            duration:"all",
            supplier:"all",
            delivery_status:"all",
            payment_status:"all",
            suppliers:[],
            users:[],
            moreFilters: false,
            can_approve: false,
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getPurchaseOrders();
            this.getBudgets();
            this.getSuppliersJson();
            this.getAllUsers();
            this.isApprover();
            this.getCurrentCompany();
        },
        methods:{
            
            getCurrentCompany() {
                var self = this;

                axios.get('/getCurrentCompany')
                    .then(
                        function(response){

                            self.current_company = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },

            openApprovePOModal(purchase_order){
                this.purchase_order = purchase_order;

                this.$refs.approvePO.open();
            },
            openRejectPOModal(purchase_order){
                this.purchase_order = purchase_order;

                this.$refs.rejectPO.open();
            },

            approvePO(){
                this.$refs.approvePO.close();

                let self = this;

                this.isLoading = true;

                axios.post('/approvePo', this.purchase_order)
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){
                                self.$toastr.s("Purchase order approved");
                                self.getPurchaseOrders();
                                window.events.$emit('poapproved');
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

          autoApprovePO(){
            this.$refs.autoApprovePO.close();

            let self = this;

            this.isLoading = true;

            axios.post('/autoApprovePOs', this.items_selected)
                .then(
                    function(response){
                      self.isLoading = false;

                      if(response.data.status_code == 200){
                        self.$toastr.s("Success");
                        self.getPurchaseOrders();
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

            rejectPO(){
                this.$refs.rejectPO.close();

                let self = this;

                this.isLoading = true;

                axios.post('/rejectPO', this.purchase_order)
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){
                                self.$toastr.s("Purchase order rejected");
                                self.getPurchaseOrders()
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

            resendPOs(purchase_order){
                this.purchase_order = purchase_order;
                this.$refs.resendPOToApprovers.open();
            },

            openDeletePOdialog(purchase_order){
                this.purchase_order = purchase_order;

                this.$refs.archivePO.open();
            },
            openRegeneratePoNumberPOdialog(purchase_order){
                this.purchase_order = purchase_order;

                this.$refs.regeneratePO.open();
            },

            regeneratePoNumber(){
                let self = this;

                this.$refs.regeneratePO.close();

                this.isLoading = true;


                axios.post('/regeneratePoNumber',this.purchase_order)
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){
                                self.$toastr.s("Success");

                                self.getPurchaseOrders();
                            }
                            else{
                                self.$toastr.e(response.data.message);

                                self.error_message = response.data.message;
                            }

                        }
                    )
                    .catch(
                        function(error){

                            self.isLoading = false;


                        });
            },
            resendPOToApprover(){

                let self = this;

                this.$refs.resendPOToApprovers.close();

                this.isLoading = true;


                axios.post('/resendPOToApprover',this.purchase_order)
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){
                                self.$toastr.s("Success");
                            }
                            else{
                                self.$toastr.e(response.data.message);

                                self.error_message = response.data.message;
                            }

                        }
                    )
                    .catch(
                        function(error){

                            self.isLoading = false;


                        });

            },

            deletePo() {
                let self = this;

                this.$refs.archivePO.close();

                this.isLoading = true;

                let post_param = {po_id: this.purchase_order.id};



                axios.post('/deletePo',post_param)
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){

                                self.$toastr.s("Success");

                                self.getPurchaseOrders(self.pagination.current_page);

                            }
                            else{
                                self.$toastr.e(response.data.message);

                                self.error_message = response.data.message;
                            }

                        }
                    )
                    .catch(
                        function(error){

                            self.isLoading = false;


                        });
            },
            navigatePoDetails(po_id, event){

                if(event.target.localName == "td"){
                    location.replace("/poDetails/"+po_id);
                }

            },
            filterByBudget(){


                this.budget = this.morefilter.selected_budget.budget_id;


                this.getPurchaseOrders();

                /*axios.get('/filterPurchaseOrdersByBudget/'+this.morefilter.selected_budget.budget_id,)
                    .then(
                        function(response){

                            self.isLoading = false;

                            self.filtered_purchase_orders = self.purchase_orders = response.data.data;
                            self.pagination =  response.data.pagination;

                        }
                    )
                    .catch(
                        function(error){

                            self.isLoading = false;

                            console.log(error);
                        });*/
            },
            filterByRequester(){
                this.requester = this.morefilter.selected_requester.id;
                this.getPurchaseOrders();
            },
            filterBySuppliers(){


                this.supplier = this.morefilter.selected_supplier.id;

                this.getPurchaseOrders();


                /*axios.get('/filterPurchaseOrdersBySupplier/'+this.morefilter.selected_supplier.id,)
                    .then(
                        function(response){

                            self.isLoading = false;

                            self.filtered_purchase_orders = self.purchase_orders = response.data.data;
                            self.pagination =  response.data.pagination;

                        }
                    )
                    .catch(
                        function(error){

                            self.isLoading = false;

                            console.log(error);
                        });*/
            },
            applyFilters(){
                var self = this;

                axios.post('/filterPurchaseOrdersBy',this.moreFilters)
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
            getAllUsers(){
                var self = this;

                axios.get('/getUEmployees')
                    .then(
                        function(response){


                            self.users = response.data;


                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            isApprover(){
                var self = this;

                axios.get('/isApprover')
                    .then(
                        function(response){


                            self.can_approve = response.data.can_approve;


                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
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
            getBudgets(){

                var self = this;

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
            },

            toggleMoreFilters(){
                if(this.moreFilters){
                    this.moreFilters = false
                }
                else{
                    this.moreFilters = true;
                }
            },

            openCancelModalBulk(){
                this.$refs.cancelPOBulk.open();
            },

            openApproveModalBulk(){
                this.$refs.approvePOBulk.open();
            },

            openAutoApproveBulk(){
              this.$refs.autoApprovePO.open();
            },
            openRejectModalBulk(){
                this.$refs.rejectPOBulk.open();
            },
            openArchiveModalBulk(){
                this.$refs.archivePOBulk.open();
            },

            selectAll(){

                if(!this.allSelected){
                    this.selected_items = this.getPOByStatus();

                    this.allSelected = true;
                }
                else{
                    this.allSelected = false;
                    this.selected_items = [];
                }

            },
            openCancelAndReviseModal(purchase_order){

                this.purchase_order = purchase_order;

                this.error_message = "Do you want to cancel and revise purchase request ?";

                this.$refs.cancelAndRevisePO.open();
            },
            openCancelModal(purchase_order){

                this.purchase_order = purchase_order;
                let po_number = purchase_order.status == 'pending' ? 'N/A' : purchase_order.po_number;

                this.error_message = "Do you want to cancel LPO: "+ po_number +" ?";

                this.$refs.cancelPO.open();
            },
            cancelPO(){
                var self = this;

                this.$refs.cancelPO.close();

                self.isLoading = true;



                axios.post('/cancelPO',{ id:this.purchase_order.id })
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){
                                self.$refs.successCancelledPO.open();

                                location.replace("/allPurchaseOrders");
                            }
                            else{
                                self.$refs.errorPO.open();
                                self.error_message = response.data.message;
                            }






                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            cancelAndRevisePO(){
                var self = this;

                this.$refs.cancelAndRevisePO.close();

                self.isLoading = true;

                axios.post('/cancelPO',{ id:this.purchase_order.id })
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){
                                location.replace("/purchaseOrder/copy/"+self.purchase_order.id);
                            }
                            else{
                                self.$refs.errorPO.open();
                                self.error_message = response.data.message;
                            }





                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            archivePOBulk(){

                if(this.items_selected.length > 0){

                    this.isLoading = true;

                    let self = this;

                    this.$refs.archivePOBulk.close();

                    axios.post('/archivePurchaseOrderBulk',this.items_selected)
                        .then(
                            function(response){


                                self.isLoading = false;

                                if(response.data.status_code == 200){


                                    self.$toastr.s("Success");

                                    self.getPurchaseOrders();


                                }
                                else{

                                    self.error_message = response.data.message;

                                    self.$refs.errorPO.open();


                                }



                            }
                        )
                        .catch(
                            function(error){


                                self.isLoading = false;
                            });
                }


            },
            cancelPOBulk(){

                if(this.items_selected.length > 0){
                    this.isLoading = true;
                    //filter from database
                    var self = this;

                    this.$refs.cancelPOBulk.close();

                    axios.post('/cancelPOBulk',this.items_selected)
                        .then(
                            function(response){

                                self.error_message = response.data;

                                self.isLoading = false;

                                if(response.data.status_code == 200){


                                    self.$toastr.s("Success");

                                    location.replace("/allPurchaseOrders");
                                }
                                else{
                                    self.$refs.errorPO.open();

                                    self.error_message = response.data.message;
                                }



                            }
                        )
                        .catch(
                            function(error){


                                self.isLoading = false;
                            });
                }


            },
            checkIfPending(checked_purchase_order){
                var self = this;

                if(checked_purchase_order.status.match(/pending/g) === null  ){

                    let i = 0;

                    this.selected_items.forEach(function (purchase_order) {

                        if(checked_purchase_order.id == purchase_order.id ){
                            self.selected_items.splice(i, 1);

                            return;
                        }

                        i++;
                    })
                }
            },
            filterByDates(){

                this.duration = this.morefilter.selected_num_of_days;

                this.getPurchaseOrders();


                /*if(this.this.moreFilters.selected_num_of_days != "") {
                    this.getPOSByDates(this.moreFilters.selected_num_of_days, this.pagination.current_page);
                }
                else{
                    alert("Please select number of days!");
                }*/

            },
            getPOSByDates(number_of_days,page){
                let self = this;

                this.isLoading = true;

                axios.get('/getPOSByDate/'+number_of_days+"?page="+page)
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){
                                self.filtered_purchase_orders = self.purchase_orders = response.data.po_data.data;
                                self.pagination =  response.data.po_data.pagination;
                            }
                            else{
                                self.$refs.errorPO.open();

                                self.error_message = response.data.message;
                            }

                        }
                    )
                    .catch(
                        function(error){

                            self.isLoading = false;
                            console.log(error);
                        });
            },
            openCommentsModal(bulk_action_type){
                this.$refs.comments.open();
                this.bulk_action_type = bulk_action_type;
            },
            exportToExcel(){
                location.replace('/exportPurchaseOrders/'+this.status+'/'+this.budget+'/'+this.supplier+'/'+this.requester+'/'+this.duration+'/'+this.payment_status+'/'+this.delivery_status);
            },
            changePage: function (page) {
                this.pagination.current_page = page;
                this.getPurchaseOrders(this.pagination.current_page);
            },
            changePage2(page) {
                this.pagination2.current_page = page;
                this.searchItem(this.pagination2.current_page); // call the searchPO method to get the search results for the new page
            },

            // searchItem(){
            //     var self = this;



            //     if( this.search_item != "" ){

            //         this.isLoading = true;

            //         axios.get('/searchPOByKeyword/'+self.search_item)
            //             .then(
            //                 function(response){

            //                     self.isLoading = false;

            //                    self.purchase_orders = response.data;


            //                 }
            //             )
            //             .catch(
            //                 function(error){
            //                     self.isLoading = false;

            //                 });
            //     }
            //     else{
            //         self.$toastr.e("Please enter search keyword");
            //     }
            // },
            
            searchItem() {
        var self = this;

        if (this.search_item != "") {
            this.isLoading = true;
            this.isSearchActive = true;

            axios.get('/searchPOByKeyword/' + self.search_item + '?page=' +  self.pagination2.current_page)
                .then(function(response) {
                    self.isLoading = false;

                    self.purchase_orders = response.data.data; // modify this line
                    self.pagination2 = response.data.pagination; // add this line
                })
                .catch(function(error) {
                    self.isLoading = false;
                });
        } else {
            self.$toastr.e("Please enter search keyword");
            this.isSearchActive = false;
        }
    },

            filterRequests(filter_type){
                this.isLoading = true;

                this.status = filter_type;

                this.getPurchaseOrders();

                /*//filter from database
                var self = this;
                axios.get('/getPurchaseOrdersJson/'+filter_type+"?page=1")
                    .then(
                        function(response){
                            self.isLoading = false;

                            self.filtered_purchase_orders = self.purchase_orders = response.data.data;
                            self.pagination =  response.data.pagination;

                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            console.log(error);
                        });*/

            },

            filterRequestByDeliveryStatus(delivery_status){
                this.delivery_status = delivery_status;

                this.getPurchaseOrders();
            },
            filterRequestByPaymentStatus(payment_status){
                this.payment_status = payment_status

                this.getPurchaseOrders();
            },
            filterArchivedRequests(){


                var self = this;

                this.isLoading = true;

                axios.get('/getPurchaseOrdersJsonArchived')
                    .then(
                        function(response){

                            self.isLoading = false;

                            self.purchase_orders = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            console.log(error);
                        });
            },
            purchaseOrderClicked(purchaseOrder){
                location.replace('/poDetails/'+purchaseOrder.po_id)
            },

            getPurchaseOrders(){
                var self = this;

                this.isLoading = true;

                axios.get('/getPurchaseOrdersJson/'+this.status+'/'+this.budget+'/'+this.supplier+'/'+this.requester+'/'+this.duration+'/'+this.payment_status+'/'+this.delivery_status+'?page='+this.pagination.current_page)
                    .then(
                        function(response){

                            self.isLoading = false;

                            self.filtered_purchase_orders = self.purchase_orders = response.data.data;
                            self.pagination =  response.data.pagination;



                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            console.log(error);
                        });
            },
            getPOByStatus(){
                return this.purchase_orders.filter(function (purchase_order) {
                    return purchase_order.status.match(/pending/g) !== null && purchase_order.status.match(/pending/g).length > 0;
                })
            },
            rejectBulk(){

                if(this.items_selected.length > 0){

                    this.isLoading = true;

                    let self = this;

                    this.$refs.rejectPOBulk.close();

                    axios.post('/rejectPOBulk',this.items_selected)
                        .then(
                            function(response){


                                self.isLoading = false;

                                if(response.data.status_code == 200){

                                    self.$toastr.s("Purchase order(s) rejected");

                                    self.getPurchaseOrders();


                                }
                                else{
                                    self.$refs.errorPO.open();

                                    self.error_message = response.data.message;
                                }
                            }
                        )
                        .catch(
                            function(error){

                                console.log(error);
                                self.isLoading = false;
                            });
                }
                else {
                    this.$toastr.s("No items selected");
                }


            },
            approveBulk(){

                this.$refs.approvePOBulk.close();

                if(this.items_selected.length > 0){

                    let self = this;

                    this.isLoading = true;

                    axios.post('/purchaseOrderBulkApproval',this.items_selected)
                        .then(
                            function(response){

                                self.isLoading = false;

                                if(response.data.status_code == 200){


                                    self.$toastr.s("Purchase order(s) approved");

                                    self.getPurchaseOrders();

                                    window.events.$emit('poapproved');

                                }
                                else{
                                    self.$refs.errorPO.open();

                                    self.error_message = response.data.message;
                                }
                            }
                        )
                        .catch(
                            function(error){

                                self.isLoading = false;
                            });



                }
                else{
                    this.$toastr.s("No items selected");
                }


            },
        },
        watch:{
            items_selected(){

                this.number_of_pending_pos = 0;

                let pending_pos = this.purchase_orders.filter(purchase_order => {
                    return purchase_order.status == "pending";
                });


                this.number_of_pending_pos = pending_pos.length;

            }
        },
        components:{
            'vue-ladda': VueLadda,
            Loading,
            SweetModal,
            Multiselect
        },
        computed: {
            isActived: function () {
                return this.pagination.current_page;
            },
            pagesNumber: function () {
                if (!this.pagination.to) {
                    return [];
                }
                var from = this.pagination.current_page - this.offset;
                if (from < 1) {
                    from = 1;
                }
                var to = from + (this.offset * 2);
                if (to >= this.pagination.last_page) {
                    to = this.pagination.last_page;
                }
                var pagesArray = [];
                while (from <= to) {
                    pagesArray.push(from);
                    from++;
                }
                return pagesArray;
            },
            isActived2: function () {
        return this.pagination2.current_page;
    },
    pagesNumber2: function () {
        if (!this.pagination2.to) {
            return [];
        }
        var from = this.pagination2.current_page - this.offset;
        if (from < 1) {
            from = 1;
        }
        var to = from + (this.offset * 2);
        if (to >= this.pagination2.last_page) {
            to = this.pagination2.last_page;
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
<style type="text/css">
    .v-datatable__actions{
        display:none;
    }

    .v-datatable thead{
        background-color: #3e59b0;
    }

    table.v-table thead th{
        color:#fff;
        font-weight: 700;
        font-size: 1em;
    }

    .nav-pills .nav-link.active, .nav-pills .show>.nav-link{
        background-color:#3e59b0;
        color:#fff;
    }

    .nav-pills .nav-link{
        border-radius: 0px;
    }

    .nav-pills ul li a{
        color:#fff;
    }

    .theme--light.v-table thead th{
        color:#fff;
    }
</style>
