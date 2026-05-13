<template>

    <div >
        <loading :active.sync="isLoading"
                 :can-cancel="false"

                 :is-full-page="fullPage"></loading>

        <div class="row">
            <div class="col-md-6">

                <div v-if="items_selected.length > 0" class="btn-group pull-right" style="margin-bottom: 20px; margin-top: 30px;">
                    <button type="button" class="btn btn-danger dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Bulk actions
                    </button>
                    <div class="dropdown-menu">
                        <a style="cursor: pointer;" v-if="items_selected.length <= number_of_pending_pos && number_of_pending_pos > 0 && can_approve" @click="openApproveModalBulk" class="dropdown-item" >Approve</a>
                        <a style="cursor: pointer;" @click="openArchiveModalBulk()"  class="dropdown-item" >Archive</a>
                    </div>
                </div>

            </div>
            <div class="col-md-6 " style="margin-top: 10px;">

                <a data-toggle="tooltip" data-placement="top" data-original-title="New External Requisition"  href="/createIRF" class="btn waves-effect waves-light btn-danger pull-right"><i class="fa fa-plus-circle"></i> New External request</a>
                <!--<a data-toggle="tooltip" data-placement="top" v-on:click.stop.prevent="exportToExcel()" data-original-title="Export to excel" style="margin-right:30px;"  href="" class="btn waves-effect waves-light btn-info pull-right"><i class="fa fa-file-excel-o"></i> &nbsp;&nbsp; Export to excel </a>-->
            </div>
        </div>
        <hr/>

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
                                <a style="font-size: 1.2em;" class="dropdown-item"  @click="filterArchivedRequests()" href="#">Archived</a>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="col-md-4">

                <div >
                    <div class="input-group mb-3">
                        <a data-toggle="tooltip" title="Filter Options" style="font-size: 20px;margin-top: 7px;color:#888888;margin-right: 30px;" href="#" @click="toggleMoreFilters"><i class="i-Filter-2" ></i> </a> &nbsp;
                        <input @keyup.enter="searchItem" placeholder="Search By PR #, Department, Creator" type="text" v-model="search_item" class="form-control"  aria-label="" aria-describedby="basic-addon1">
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
                    <label for="duration-filter" class="col-form-label" style="font-weight: 700;">Duration:</label> <br/>
                    <div >
                        <select v-model="morefilters.selected_num_of_days" name="duration-filter" id="duration-filter" class="form-control" @change="filterByDates">
                            <option value=""> -- Select -- </option>
                            <option value="2">Yesterday</option>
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


        <!--<div class="row">

            <div class="col-md-8">

                <div class="row">
                    <div class="col-md-3">
                        <div class="btn-group" style="margin-bottom: 20px; margin-top: 30px;">

                            <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Filter By Status
                            </button>
                            <div class="dropdown-menu">
                                <a style="cursor: pointer;" @click="filterRequests('all')" class="dropdown-item" >All</a>
                                <a style="cursor: pointer;" @click="filterRequests('pending')" class="dropdown-item" >Pending</a>
                                <a style="cursor: pointer;" @click="filterRequests('approved')" class="dropdown-item" >Approved</a>
                                <a style="cursor: pointer;" @click="filterRequests('not approved')" class="dropdown-item">Not Approved</a>
                                <a style="cursor: pointer;" @click="filterRequests('cancelled')" class="dropdown-item" >Cancelled</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label  >
                                <b>From: </b>
                            </label>

                            <input placeholder="Select Date"  type="text" class="form-control filter-dates" v-model="from_date" ref="from_date" id="from_date"  autocomplete="off" />

                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label  >
                                <b>To: </b>
                            </label>

                            <input placeholder="Select Date"  type="text" class="form-control filter-dates" v-model="to_date" ref="to_date" id="to_date"  autocomplete="off" />

                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <a style=" margin-top: 30px;color:#fff;"  @click="filterByDates()" class="btn btn-warning"><i class="fa fa-filter"></i> Filter</a>
                        </div>
                    </div>
                </div>


            </div>

            <div class="col-md-4">
                <button style="margin-top: 30px;" type="button" @click="openCommentsModal('reject')" v-show="show_actions" class="btn btn-danger pull-right"><i class="fa fa-remove"></i> Reject</button>
                <button style="margin-top: 30px;margin-right:20px;" @click="openCommentsModal('approve')" v-if="show_actions" type="button" class="btn btn-success pull-right"><i class="fa fa-check"></i> Approve</button>
            </div>
        </div>-->


        <v-card>
            <v-data-table
                    class="purple"
                    :hide-default-footer="true"
                    :rows-per-page-items="rowsPerPageItems"
                    v-model="items_selected"
                    :headers="headers"
                    :items="filtered_irf_requests"
                    item-key="id"
                    select-all
            >
                <template slot="items" slot-scope="props">
                    <tr style="cursor: pointer;" @click="navigateIRFDetails(props.item.id, $event)">


                        <td>
                            <v-checkbox
                                    v-model="props.selected"
                                    primary
                            ></v-checkbox>
                        </td>
                        <td>{{ props.item.date_of_request }}</td>

                        <td>
                            <a style="text-decoration: underline;color:blue;cursor: pointer;" :href="'/getIRFDetails/'+props.item.id" > {{ props.item.irf_no }} </a>
                        </td>

                        <td>{{ props.item.name }}</td>
                        <td>{{ props.item.department_name }}</td>
                        <td>
                            <span class="badge badge-primary" v-if="props.item.status == 'approved'">{{ props.item.status }}</span>
                            <span class="badge badge-danger" v-else-if="props.item.status == 'cancelled' || props.item.status == 'rejected'">{{ props.item.status }}</span>
                            <span class="badge badge-success" v-else-if="props.item.status == 'issued'">{{ props.item.status }}</span>
                            <span class="badge badge-warning" v-else >{{ props.item.status }}</span>
                        </td>
                        <td>

                            <span class="badge badge-success" v-if="props.item.po_status == 'processed'"> PO Raised </span>
                            <span class="badge badge-warning" v-else > Pending </span>
                        </td>
                        <!--<td>
                            <a v-show="props.item.status != 'approved' && props.item.status != 'cancelled' && props.item.can_cancel " style="color:#fff;" data-original-title="Cancel Request" @click="openCancelModal(props.item)"  data-toggle="tooltip" data-placement="top" class="btn btn-danger btn-sm"><i class="fa fa-undo"></i></a>
                        </td>-->

                        <td>
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Action
                                </button>
                                <div class="dropdown-menu">
                                    <a v-if="props.item.status == 'pending' && can_approve" href="#"  class="dropdown-item">Approve</a>
                                    <a v-if="props.item.status == 'pending' && can_approve" href="#"  class="dropdown-item">Reject</a>
                                    <a v-if="props.item.status == 'approved'" href="#" class="dropdown-item">PDF</a>
                                    <a :href="'/purchaseRequest/copy/'+props.item.id" class="dropdown-item">Copy</a>
                                    <a @click="openArchivePRModal(props.item)" v-if="(props.item.status.match(/pending/g) !== null && props.item.status.match(/pending/g).length > 0) || props.item.status == 'cancelled'" href="#"  class="dropdown-item">Archive</a>
                                    <!--<a class="dropdown-item">Approval Override</a>-->
                                    <a class="dropdown-item" :href="'/department/'+props.item.department_id+'/'+props.item.id+'/createPurchaseOrder'"  v-if="props.item.status == 'approved'"> Create Purchase Order </a>
                                    <a v-if="props.item.status.match(/pending/g) !== null && props.item.status.match(/pending/g).length > 0" class="dropdown-item" @click="resendIRF(props.item)">Resend</a>
                                    <a   :href="'/purchaseRequest/edit/'+props.item.id"  class="dropdown-item">Edit</a>
                                </div>
                            </div>
                        </td>
                    </tr>
                </template>
            </v-data-table>
        </v-card>

        <br/>
        <br/>

        <nav aria-label="Page navigation" v-if="from_date == '' && to_date == ''">
            <ul class="pagination">
                <li v-if="pagination.current_page > 1" class="page-item"><a @click.prevent="changePage(pagination.current_page - 1)" class="page-link" href="#">Previous</a></li>
                <li v-for="page in pagesNumber"
                    v-bind:class="[ page == isActived ? 'active' : '']" class="page-item"><a @click.prevent="changePage(page)" class="page-link" href="#">{{ page }}</a></li>
                <li v-if="pagination.current_page < pagination.last_page"  class="page-item"><a  @click.prevent="changePage(pagination.current_page + 1)"class="page-link" href="#">Next</a></li>
            </ul>
        </nav>
        <nav aria-label="Page navigation datefilters" v-else>
            <ul class="pagination">
                <li v-if="pagination.current_page > 1" class="page-item"><a @click.prevent="changePageOnDateFilters(pagination.current_page - 1)" class="page-link" href="#">Previous</a></li>
                <li v-for="page in pagesNumber"
                    v-bind:class="[ page == isActived ? 'active' : '']" class="page-item"><a @click.prevent="changePageOnDateFilters(page)" class="page-link" href="#">{{ page }}</a></li>
                <li v-if="pagination.current_page < pagination.last_page"  class="page-item"><a  @click.prevent="changePageOnDateFilters(pagination.current_page + 1)"class="page-link" href="#">Next</a></li>
            </ul>
        </nav>

        <sweet-modal ref="resendIRFToApprover" icon="warning">
            Resend purchase request to approvers?
            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="resendIRFToApprover()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>

        <sweet-modal ref="archiveIRFBulk" icon="warning">
            Do you really want to archive the PR(s) ?
            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="archiveIRFBulk()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>

        <sweet-modal ref="successirf" icon="success">
            External requisition(s) approved.
        </sweet-modal>

        <sweet-modal ref="successCancelledIrf" icon="success">
            External requisition cancelled.
        </sweet-modal>

        <sweet-modal ref="successirfRejected" icon="success">
            External requisition(s) marked as rejected.
        </sweet-modal>

        <sweet-modal ref="cancelIrf" icon="warning">
            {{ error_message }}

            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="cancelIrf()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>

        <sweet-modal ref="errorirf" icon="error">
            {{ error_message }}
        </sweet-modal>

        <sweet-modal  ref="comments" title="Add your Comments" >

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

        <sweet-modal ref="archivePR" icon="warning">
            Are you sure you want to archive this purchase request ?

            <hr/>
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="deletePR()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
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

    require('vue-toastr/src/vue-toastr.scss');
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    Vue.use(Toastr);
    Vue.component('vue-ladda', VueLadda);

    export default {
        name: 'irfs',
        data: () => ({
            morefilters:{
                selected_num_of_days:""
            },
            headers: [
                { text: 'DATE', value: 'name' , sortable: false},
                { text: 'IRF NUMBER', value: 'po_number', sortable: false },
                { text: 'FROM', value: 'gross_amount' , sortable: false},
                { text: 'DEPARTMENT', value: 'from' , sortable: false},
                { text: 'STATUS', value: 'status' , sortable: false},
                { text: 'PO STATUS', value: 'po_status' , sortable: false},
                { text: 'OPTIONS', value: 'options' , sortable: false}
            ],
            rowsPerPageItems: [50, 100, 150, 200],
            irf:{},
            items_selected:[],
            irf_requests: [],
            filtered_irf_requests:[],
            selected_items:[],
            additional_comments:"",
            error_message:"",
            search_item:"",
            loading:false,
            status:"all",
            isLoading: false,
            fullPage: true,
            allSelected: false,
            show_actions: false,
            can_raise_irf: false,
            approve_irf: false,
            moreFilters: false,
            bulk_action_type: "",
            pagination: {
                total: 0,
                per_page: 2,
                from: 1,
                to: 0,
                current_page: 1
            },
            offset: 4,
            from_date:"",
            to_date:"",
            duration:"all",
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getIRFRequests();
        },
        methods:{

            archiveIRFBulk(){
                if(this.items_selected.length > 0){

                    this.isLoading = true;

                    let self = this;

                    console.log(this.items_selected);

                    this.$refs.archiveIRFBulk.close();

                    axios.post('/archivePurchaseRequestBulk',this.items_selected)
                        .then(
                            function(response){


                                self.isLoading = false;

                                if(response.data.status_code == 200){


                                    self.$toastr.s("Success");

                                    self.getIRFRequests();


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
                            });
                }
            },

            openArchiveModalBulk(){
                this.$refs.archiveIRFBulk.open();
            },

            resendIRF(irf){
                this.irf = irf;
                this.$refs.resendIRFToApprover.open();
            },

            resendIRFToApprover(){

                let self = this;

                this.$refs.resendIRFToApprover.close();

                this.isLoading = true;


                axios.post('/resendIRFToApprover',this.irf)
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){
                                self.$toastr.s("Success");
                            }
                            else{
                                self.$toastr.e(response.data.message);

                            }

                        }
                    )
                    .catch(
                        function(error){

                            self.isLoading = false;


                        });

            },


            openArchivePRModal(irf){
                this.irf = irf;
                this.$refs.archivePR.open();
            },
            filterArchivedRequests(){


                let self = this;

                this.isLoading = true;

                axios.get('/getPurchaseRequestsJsonArchived')
                    .then(
                        function(response){

                            self.isLoading = false;

                            self.filtered_irf_requests = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            console.log(error);
                        });
            },

            deletePR(){
                let self = this;

                this.$refs.archivePR.close();

                this.isLoading = true;



                axios.post('/deletePR',this.irf)
                    .then(
                        function(response){

                            self.isLoading = false;

                            if(response.data.status_code == 200){

                                self.$toastr.s("Success");

                                self.getIRFRequests();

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
            toggleMoreFilters(){
                if(this.moreFilters){
                    this.moreFilters = false
                }
                else{
                    this.moreFilters = true;
                }
            },
            navigateIRFDetails(irf_id, event){

                if(event.target.localName == "td"){
                    location.replace("/getIRFDetails/"+irf_id);
                }

            },
            openCancelModal(irf){
                this.irf = irf;
                this.error_message = "Do you want to cancel External requisition: "+irf.irf_no+" ?";

                this.$refs.cancelIrf.open();
            },
            filterByDates(){



                if(this.morefilters.selected_num_of_days != "") {
                    this.duration = this.morefilters.selected_num_of_days;
                }
                else{
                    this.duration = "all";
                }

                this.getIRFRequests();

            },
            getIRFSByDates(from_date_pr, to_date_pr,page){

                let self = this;

                this.isLoading = true;

                axios.get('/getIRFSByDates/'+from_date_pr+"/"+to_date_pr+"?page="+page)
                    .then(
                        function(response){

                            self.isLoading = false;


                            if(response.data.status_code == 200){
                                self.filtered_irf_requests = self.irf_requests = response.data.irf_data.data;
                                self.pagination =  response.data.irf_data.pagination;

                                self.can_raise_irf =  response.data.irf_data.can_raise_irf;
                                self.approve_irf = response.data.irf_data.can_raise_irf;
                            }
                            else{
                                self.$refs.errorirf.open();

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

            getPendingStatus(status){
            },
            approveBulk(){
                this.isLoading = true;
                //filter from database
                var self = this;

                this.$refs.comments.close();

                if(this.bulk_action_type == 'approve'){

                    axios.post('/approveIrfBulk',{irfs:this.selected_items,additional_comments: self.additional_comments})
                        .then(
                            function(response){

                                self.error_message = response.data;

                                self.isLoading = false;

                                if(response.data.status_code == 200){

                                    self.$refs.successirf.open();

                                    location.replace("/allIRFs");
                                }
                                else{
                                    self.$refs.errorirf.open();

                                    self.error_message = response.data.message;
                                }



                            }
                        )
                        .catch(
                            function(error){


                                self.isLoading = false;
                            });
                }
                else if(this.bulk_action_type ==  "reject"){


                    axios.post('/rejectIrfBulk',{irfs:this.selected_items,additional_comments: self.additional_comments})
                        .then(
                            function(response){

                                self.error_message = response.data;

                                self.isLoading = false;

                                if(response.data.status_code == 200){

                                    self.$refs.successirfRejected.open();

                                    location.replace("/allIRFs");
                                }
                                else{
                                    self.$refs.errorirf.open();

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



            },
            selectAll(){

                if(!this.allSelected){
                    this.selected_items = this.getIRFByStatus();

                    this.allSelected = true;
                }
                else{
                    this.allSelected = false;
                    this.selected_items = [];
                }

            },
            getIRFByStatus(){
                return this.irf_requests.filter(function (irf) {
                   return irf.status.match(/pending/g) !== null && irf.status.match(/pending/g).length > 0;
                })
            },

            checkIfPending(checked_irf_request){

                var self = this;

                if(checked_irf_request.status.match(/pending/g) === null  ){

                    let i = 0;

                    this.selected_items.forEach(function (irf) {

                        if(checked_irf_request.id == irf.id ){
                            self.selected_items.splice(i, 1);

                            return;
                        }

                        i++;
                    })
                }

            },

            filterRequests(filter_type){
                this.isLoading = true;
                //filter from database

                this.status = filter_type;

                this.pagination.current_page = 1;

                this.getIRFRequests();

            },
            itemClicked(item_id){
                location.replace('/getIRFDetails/'+item_id)
            },
            changePage: function (page) {
                this.pagination.current_page = page;

                this.getIRFRequests(this.pagination.current_page);
            },
            changePageOnDateFilters(page){
                this.pagination.current_page = page;

                this.getIRFSByDates(this.from_date,this.to_date,page);

            },
            searchItem(){
                let self = this;

                if( self.search_item != "" ){

                    self.isLoading = true;

                    axios.get('/searchPRByKeyword/'+self.search_item+"?page="+this.pagination.current_page)
                        .then(
                            function(response){

                                self.isLoading = false;

                                self.filtered_irf_requests = self.irf_requests = response.data.data;
                                self.pagination =  response.data.pagination;

                            }
                        )
                        .catch(
                            function(error){

                                self.isLoading = false;

                            });
                }
                else{
                    self.$toastr.e("Please enter irf number");
                }
            },
            getIRFRequests(){
                let self = this;

                self.isLoading = true;
                axios.get('/getIRFRequests/'+this.status+'/'+this.duration+'?page='+this.pagination.current_page)
                    .then(
                        function(response){

                            self.isLoading = false;

                            self.filtered_irf_requests = self.irf_requests = response.data.data;
                            self.pagination =  response.data.pagination;
                            self.can_raise_irf =  response.data.can_raise_irf;
                            self.approve_irf = response.data.can_raise_irf;

                        }
                    )
                    .catch(
                        function(error){

                            self.isLoading = false;
                            console.log(error);
                        });
            },
            cancelIrf(){
                var self = this;

                this.$refs.cancelIrf.close();

                self.isLoading = true;

                axios.post('/cancelIrf',{ id:this.irf.id })
                    .then(
                        function(response){

                            self.isLoading = false;

                            self.$refs.successCancelledIrf.open();

                            location.replace("/allIRFs");

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            exportToExcel(){
                var self = this;

                let from_date = this.from_date != "" ?this.from_date:  "no_date";
                let to_date = this.to_date != ""?this.to_date: "no_date";

                location.replace("exportIRFToExcel/"+this.status+"/"+from_date+"/"+to_date);

            }
        },
        components:{
            'vue-ladda': VueLadda,
            Loading,
            SweetModal
        },

        watch:{
            selected_items(){
                if(this.selected_items.length > 0){
                    this.show_actions = true;
                }
                else{
                    this.show_actions = false;
                }
            }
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
            }
        }
    }
</script>
