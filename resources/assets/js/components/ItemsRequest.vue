<template>
  <div >

    <loading :active.sync="isLoading"
             :can-cancel="false"

             :is-full-page="fullPage"></loading>


    <div class="row">

      <div class="col-md-2">
        <div class="btn-group" style="margin-bottom: 20px; margin-top: 30px;">
          <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            Filter By Status
          </button>
          <div class="dropdown-menu">
            <a  @click="filterRequests('all')" class="dropdown-item">All</a>
            <a  @click="filterRequests('pending')" class="dropdown-item">Pending</a>
            <a  @click="filterRequests('issued')"  class="dropdown-item">Issued</a>
            <a  @click="filterRequests('approved')"  class="dropdown-item">Approved</a>
            <a  @click="filterRequests('cancelled')"  class="dropdown-item">Cancelled</a>
          </div>
        </div>
      </div>

      <div class="col-md-2">
        <div class="form-group">
          <label  >
            <span style="font-weight: 700;">From: </span>
          </label>

          <date-picker   style="width: 100%;" :lang="lang" v-model="from_date" valueType="format" :first-day-of-week="1"></date-picker>

        </div>
      </div>
      <div class="col-md-2">
        <div class="form-group">
          <label  >
            <span style="font-weight: 700;">To: </span>
          </label>

          <date-picker @input="getRequestsByDates"   style="width: 100%;" :lang="lang" v-model="to_date" valueType="format" :first-day-of-week="1"></date-picker>


        </div>
      </div>

      <!-- <div class="col-md-6">
        <a v-if="role != 'Inventory Team Member'" style="margin-top: 30px;" href="/createRequest" class="btn btn-danger float-right"> <i class="fa fa-plus-circle"></i> New Loading Order</a>
      </div> -->

      <div class="col-md-6">
        <a v-if="permissions.includes('Inventory')" style="margin-top: 30px;" href="/createRequest" class="btn btn-danger float-right"> <i class="fa fa-plus-circle"></i> New Loading Order</a>
      </div>
    </div>

    <v-card>
      <v-data-table
          :headers="headers"
          :items="filtered_irf_requests"
          item-key="id"
          :rows-per-page-items="rowsPerPageItems"
      >
        <template slot="items" slot-scope="props">

          <td>
            <strong><a @click="getLoadingOrderDetails(props.item)" style="text-decoration: underline;font-weight: bolder;color:blue;cursor: pointer;" >{{ props.item.date_of_request }}</a></strong>
          </td>
          <td>
            <span v-if="props.item.order_type == 'loading order'">{{ props.item.customer }} </span>
            <span v-else> {{ props.item.station}} </span>
          </td>
          <!--            <td> {{ props.item.name }} </td>
                      <td>
                        <ul>
                          <li v-for="inventory_item in props.item.inventory_items" >
                            <div v-if="inventory_item.skus.length < 1">
                              {{ inventory_item.item_name }} - <button type="button" class="btn btn-sm btn-outline-info">{{ inventory_item.qty }}</button>
                            </div>
                            <div v-else>
                              <ul>
                                <li v-for="sku in inventory_item.skus"> {{ sku.name }} <button type="button" class="btn btn-sm btn-outline-info">{{ sku.qty }}</button> </li>
                              </ul>
                            </div>

                          </li>
                        </ul>
                      </td>-->
          <td>
            <span class="badge badge-warning" v-if="props.item.status == 'pending'">{{ props.item.status }} </span>
            <span class="badge badge-primary" v-if="props.item.status == 'approved'">{{ props.item.status }}</span>
            <span class="badge badge-danger" v-if="props.item.status == 'not approved'"> Rejected </span>
            <span class="badge badge-danger" v-if="props.item.status == 'cancelled'"> Cancelled </span>
            <span class="badge badge-success" v-if="props.item.status == 'issued'">{{ props.item.status }}</span>
          </td>
          <td>
            <span class="badge badge-success" v-if="props.item.order_type == 'loading order'">Loading Order </span>
            <span class="badge badge-warning" v-else> Stock Transfer </span>

          </td>
          <td>
            <div class="btn-group">
              <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Action
              </button>
              <div class="dropdown-menu">
                <a v-if="props.item.status == 'issued'" href="#" @click="openDeliveryNote(props.item)"   style="margin-top: 5px;"   data-toggle="tooltip" data-placement="top" class="dropdown-item"  > Delivery Note </a>
                <a v-if="role != 'Inventory Team Member'"  @click="openCancelLoadingOrder(props.item)" href="#"   style="margin-top: 5px;"   data-toggle="tooltip" data-placement="top" class="dropdown-item"  > Cancel </a>
                <a v-if="props.item.status == 'pending' && role != 'Inventory Team Member'" @click="openDeleteLoadingOrder(props.item)" href="#"   style="margin-top: 5px;"   data-toggle="tooltip" data-placement="top" class="dropdown-item"  > Delete </a>
                <a v-if="props.item.status == 'pending' && role != 'Inventory Team Member'" @click="editLoadingOrder(props.item)" href="#"   style="margin-top: 5px;"   data-toggle="tooltip" data-placement="top" class="dropdown-item"  > Edit </a>
                <a v-if="props.item.status == 'approved'" href="#" @click="issueItems(props.item)"  style="margin-top: 5px;"   data-toggle="tooltip" data-placement="top" class="dropdown-item"  > Create Delivery Note </a>
                <a v-if="props.item.status == 'approved' || props.item.status == 'issued'" @click="openPreviewLoadingOrder(props.item)" href="#"   style="margin-top: 5px;"   data-toggle="tooltip" data-placement="top"  class="dropdown-item" > Loading Order  </a>

              </div>
            </div>
          </td>

        </template>
      </v-data-table>
    </v-card>
    <br/>
    <br/>

    <nav aria-label="Page navigation example">
      <ul class="pagination">
        <li v-if="pagination.current_page > 1" class="page-item"><a @click.prevent="changePage(pagination.current_page - 1)" class="page-link" href="#">Previous</a></li>
        <li v-for="page in pagesNumber"
            v-bind:class="[ page == isActived ? 'active' : '']" class="page-item"><a @click.prevent="changePage(page)" class="page-link" href="#">{{ page }}</a></li>
        <li v-if="pagination.current_page < pagination.last_page"  class="page-item"><a  @click.prevent="changePage(pagination.current_page + 1)"class="page-link" href="#">Next</a></li>
      </ul>
    </nav>

    <sweet-modal ref="cancelLoadingOrder" icon="warning"  >
      <div class="row">
        <div class="col-md-12">
          Are you sure you want to cancel this loading order?
        </div>
      </div>

      <div class="row">
        <div class="col-md-12">
          <hr/>
        </div>
      </div>

      <div class="row">
        <div class="col-md-12">
          <div style="text-align: center;">
            <button v-on:click="cancelLoadingOrder" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Confirm </button>
          </div>
        </div>
      </div>

    </sweet-modal>

    <sweet-modal ref="deleteLoadingOrder" icon="warning"  >
      <div class="row">
        <div class="col-md-12">
          Are you sure you want to delete this loading order?
        </div>
      </div>

      <div class="row">
        <div class="col-md-12">
          <hr/>
        </div>
      </div>

      <div class="row">
        <div class="col-md-12">
          <div style="text-align: center;">
            <button v-on:click="confirmDeleteLoadingOrder" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Confirm </button>
          </div>
        </div>
      </div>

    </sweet-modal>

    <sweet-modal ref="issue_entry" icon="warning"  >
      <div class="row">
        <div class="col-md-12">
          Issue  <strong><span v-for="inventory_item in item.inventory_items" >{{ inventory_item.name }}, </span> </strong>
          to {{ item.customer }} confirm?
        </div>
      </div>

      <div class="row">
        <div class="col-md-12">
          <hr/>
        </div>
      </div>

      <div class="row">
        <div class="col-md-12">
          <div style="text-align: center;">
            <button v-on:click="confirmIssue" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Confirm </button>
          </div>
        </div>
      </div>

    </sweet-modal>

    <sweet-modal ref="loadingOrderView"  :title="loadingOrderTitle" width="90%" >
      <loading-order :loading-order="loading_order_prop"  ></loading-order>
    </sweet-modal>

    <sweet-modal ref="loadingOrderRequest"  title="Select Warehouse" >
      <form method="post" action="#" v-on:submit.prevent="previewWarehouseLoadingOrder" >
        <div class="row">
          <div class="col-md-12">
            <div class="form-group row">
              <label class="control-label text-right col-md-3">Warehouse:</label>
              <div class="col-md-9">
                <select class="form-control" v-model="loadingOrderWarehouse">
                  <option :value="warehouse.id" v-for="warehouse in loadingOrder.warehouses"> {{ warehouse.name }}</option>
                </select>
              </div>
            </div>
          </div>
        </div>
        <hr/>
        <div class="row">
          <div class="col-md-12">
            <div style="text-align: center;">
              <button type="submit" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Confirm </button>
            </div>
          </div>
        </div>
      </form>
    </sweet-modal>

    <sweet-modal ref="reject_request"  title="Reject Request" >
      <form method="post" action="#" v-on:submit.prevent="validateBeforeSubmit" >
        <div class="row">
          <div class="col-md-12">
            <div class="form-group row">
              <label class="control-label text-right col-md-3">Comments:</label>
              <div class="col-md-9">
                <textarea style="width: 100%;" rows="7" v-model="comments"></textarea>
              </div>
            </div>
          </div>
        </div>
        <hr/>
        <div class="row">
          <div class="col-md-12">
            <div style="text-align: center;">
              <button type="submit" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Confirm </button>
            </div>
          </div>
        </div>
      </form>
    </sweet-modal>

    <sweet-modal ref="loading" hide-close-button blocking >
      <i class="fa fa-spinner fa-3x"></i>
    </sweet-modal>

    <sweet-modal ref="successitemsIssued" icon="success">
      Success
    </sweet-modal>

    <sweet-modal ref="erroritemsIssued" icon="error">
      An error occurred. Please try again
    </sweet-modal>

    <sweet-modal ref="errorRequest" icon="error">
      {{ error_message }}
    </sweet-modal>

  </div>
</template>

<script>

import LoadingOrder from "./LoadingOrder";
import {SweetModal} from 'sweet-modal-vue';
import VueLadda from 'vue-ladda';
import Toastr from 'vue-toastr';
import Multiselect from 'vue-multiselect';
import DatePicker from 'vue2-datepicker';

require('vue-toastr/src/vue-toastr.scss');
import Loading from 'vue-loading-overlay';
import 'vue-loading-overlay/dist/vue-loading.css';

Vue.component('vue-ladda', VueLadda);

Vue.use(Toastr);

export default {
  name: 'irfs',
  data: () => ({
    // role:"",
    permissions: [],
    lang: {
      days: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
      months: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
      pickers: ['next 7 days', 'next 30 days', 'previous 7 days', 'previous 30 days'],
      placeholder: {
        date: 'Select Date',
        dateRange: 'Select Date Range'
      }
    },
    loadingOrderTitle:"",
    loadingOrderWarehouse:"",
    rowsPerPageItems: [50, 100, 150, 200],
    headers: [
      { text: 'Date', value: 'date' , sortable: false},
      { text: 'Customer', value: 'customer' , sortable: false},
      /*{ text: 'Prepared By', value: 'raised_by' , sortable: false},
      { text: 'Products', value: 'items' , sortable: false},*/
      { text: 'Status', value: 'status' , sortable: false},
      { text: 'Type', value: 'type' , sortable: false},
      { text: 'Update', value: 'options' , sortable: false}
    ],
    comments:"",
    items_selected:"",
    show_actions:false,
    irf_requests: [],
    irf_requests2: [
      {
        id: 1,
        date_of_request: '2025-02-10',
        order_type: 'loading order',
        customer: 'ABC Ltd.',
        station: '',
        status: 'pending',
        approvers: { name: 'John Doe' }
      },
      {
        id: 2,
        date_of_request: '2025-02-09',
        order_type: 'stock transfer',
        customer: '',
        station: 'Station X',
        status: 'approved',
        approvers: { name: 'Jane Doe' }
      },
      {
        id: 3,
        date_of_request: '2025-02-08',
        order_type: 'loading order',
        customer: 'XYZ Corp.',
        station: '',
        status: 'issued',
        approvers: { name: 'Mark Smith' }
      }
    ],
    selected_items:[],
    filtered_irf_requests:[],
    departments:[],
    department:"",
    item:{},
    loading:false,
    isLoading: false,
    fullPage: true,
    allSelected: false,
    error_message:"",
    from_date:"",
    to_date:"",
    pagination: {
      total: 0,
      current_page: 1,
      last_page: 1,
      per_page: 20
    },
    options:{
      page: 1,
      itemsPerPage: 20,
      sortBy: [],
      sortDesc: [],
    },
    offset: 4,
    loadingOrder:{
      warehouseId:"",
      warehouses:[],
      id:""
    },
    loading_order_prop:{},
    csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
  }),
  mounted() {
    console.log("Component mounted, fetching IRF requests...");
    console.log("current page:",this.pagination.current_page);
    this.getIRFRequests(this.pagination.current_page);
    this.getAllDepartments();
    const storedPermissions = localStorage.getItem("permissions");
    if (storedPermissions) {
      this.permissions = storedPermissions.split(',');
    }
    console.log(this.permissions);
  },
  created() {
    // this.role = localStorage.getItem("permissions");

    // console.log(this.role);

    const storedPermissions = localStorage.getItem("permissions");
    if (storedPermissions) {
      this.permissions = storedPermissions.split(',');
    }
    console.log(this.permissions);
  },
  watch:{
    department(){
      this.filterByDepartments();
    },
    selected_items(){
      if(this.selected_items.length > 0){
        this.show_actions = true;
      }
      else{
        this.show_actions = false;
      }
    },
    options: {
      handler(newVal, oldVal) {
        if (oldVal.page !== newVal.page) {
          this.getIRFRequests(newVal.page);
        }
      },
      deep: true,
      immediate: false // Ensure this is false to avoid immediate triggering
    }
  },

  methods:{

    editLoadingOrder(loadingOrder){

      if(loadingOrder.warehouses.length > 0){
        location.replace("/editLoadingOrder/"+loadingOrder.id+"/"+loadingOrder.warehouses[0].id)
      }
      else{
        location.replace("/editLoadingOrder/"+loadingOrder.id+"/0");
      }



    },

    getLoadingOrderDetails(loadingOrder){
      let self = this;

      this.loadingOrder.id = loadingOrder.id;

      // if(loadingOrder.warehouses.length > 0){
      //   this.loadingOrder.warehouseId = loadingOrder.warehouses[0].id;
      // }
      // else {
      //   this.loadingOrder.warehouseId = 0;
      // }

      this.loadingOrder.warehouseId = loadingOrder.warehouses[0].id;


      if(loadingOrder.order_type == 'loading order'){
        this.loadingOrderTitle = "Loading Order";
      }
      else{
        this.loadingOrderTitle = "Stock Transfer";
      }

      this.isLoading = true;

      axios.get('/getLoadingOrderDetailsView/'+this.loadingOrder.id)
          .then(
              function(response){
                console.log("issue")

                console.log("this issue",response.data);

                self.isLoading = false
                self.loading_order_prop = response.data;

                self.$refs.loadingOrderView.open();

              }
          )
          .catch(
              function(error){
                self.isLoading = false
                console.log(error);
              });
    },

    openPreviewLoadingOrder(loadingOrder){
      this.loadingOrder = loadingOrder;

      if(loadingOrder.warehouses.length < 2){
        location.replace("/previewLoadingOrder/"+loadingOrder.id+"/"+loadingOrder.warehouses[0].id);
      }
      else{
        // this.$refs.loadingOrderRequest.open();
        let warehouseIds = loadingOrder.warehouses.map(warehouse => warehouse.id).join(',');
        location.replace("/previewLoadingOrder/" + loadingOrder.id + "/" + warehouseIds);
      }
    },
    openCancelLoadingOrder(loadingOrder){
      this.loadingOrder = loadingOrder;
      this.$refs.cancelLoadingOrder.open();
    },
    openDeleteLoadingOrder(loadingOrder){
      this.loadingOrder = loadingOrder;
      this.$refs.deleteLoadingOrder.open();
    },

    // openDeliveryNote(loadingOrder){

    //   location.replace("/deliveryNote/"+loadingOrder.id+"/"+loadingOrder.warehouses[0].id);
    // },
    // deliveryNote
    openDeliveryNote(loadingOrder){
      this.loadingOrder = loadingOrder;

      if(loadingOrder.warehouses.length < 2){
        location.replace("/deliveryNote/"+loadingOrder.id+"/"+loadingOrder.warehouses[0].id);
      }
      else{
        // this.$refs.loadingOrderRequest.open();
        let warehouseIds = loadingOrder.warehouses.map(warehouse => warehouse.id).join(',');
        location.replace("/deliveryNote/" + loadingOrder.id + "/" + warehouseIds);
      }
    },
    viewLoadingOrder(loadingOrder){
      location.replace("/loadingOrder/"+loadingOrder.id+"/"+loadingOrder.warehouses[0].id);
    },

    previewWarehouseLoadingOrder(){
      this.$refs.loadingOrderRequest.close();
      // location.replace("/previewWarehouseLoadingOrder/"+this.loadingOrder.id+"/"+this.loadingOrderWarehouse);
      location.replace("/previewLoadingOrder/"+this.loadingOrder.id+"/"+this.loadingOrderWarehouse);
    },

    validateBeforeSubmit(){
      this.$refs.reject_request.close();

      let self = this;

      this.isLoading = true;

      axios.post("/rejectDepartmentRequest",{
        comments: this.comments,
        request_id: this.item.id
      })
          .then(
              function(response){

                self.isLoading = false;

                if(response.data.status_code == 200){
                  self.$refs.successitemsIssued.open();
                  location.replace("/inventory_requests");
                }
                else{
                  this.error_message = response.data.message;
                  self.$refs.errorRequest.open();
                }


              }
          )
          .catch(
              function(error){

                self.isLoading = false;
                console.log(error);
              });;


    },
    rejectRequest(item){
      this.item = item;
      this.$refs.reject_request.open();
    },
    /*filterByDates(){
        this.from_date = $("#from_date").val();
        this.to_date = $("#to_date").val();

        if(this.from_date != ""){

            if(this.to_date != "") {
                this.getRequestsByDates(this.from_date, this.to_date,this.pagination.current_page);
            }
            else{
                alert("Please select a date range!");
            }
        }
        else{
            alert("Please select a date range!");
        }
    },*/
    getRequestsByDates(){

      let self = this;

      this.isLoading = true;

      axios.get('/getRequestsByDates/'+this.from_date+"/"+this.to_date+"?page=1")
          .then(
              function(response){

                self.isLoading = false;
                console.log("filtered",response.data.data);
                self.filtered_irf_requests = self.irf_requests = response.data.data;
                self.pagination =  response.data.pagination;


              }
          )
          .catch(
              function(error){

                self.isLoading = false;
                console.log(error);
              });
    },
    nameWithLang ({ department_name }){
      return `${department_name}`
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
      return this.filtered_irf_requests.filter(function (irf) {
        return irf.status.match(/approved/g) !== null && irf.status.match(/approved/g).length > 0;
      })
    },
    checkIfIssued(irf_request){

    },

    filterByDepartments(){
      this.isLoading = true;

      var self = this;
      axios.get('/getItemsRequestsByDepartment/'+this.department.department_id)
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

                console.log(error);
              });
    },

    getAllDepartments(){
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

    openCommentsModal(action_type){

    },

    filterRequests(filter_type){
      this.isLoading = true;
      //filter from database
      var self = this;
      axios.get('/getItemsRequests/'+filter_type+"?page=1")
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
                console.log(error);
              });

    },
    setFromDate(){
      var self = this;

      this.from_date = $(self.$refs.from_date).val();
    },


    setToDate(){
      var self = this;

      this.to_date = $(self.$refs.to_date).val();
    },

    cancelLoadingOrder(){

      this.$refs.cancelLoadingOrder.close();

      this.isLoading = true;

      var  self = this;

      axios.post('/cancelStock', this.loadingOrder).then(function (response){

        console.log(response.data);

        self.isLoading = false;

        if(response.data.status_code == 200){

          self.getIRFRequests(self.pagination.current_page)
        }
        else{
          self.$refs.erroritemsIssued.open();
        }

      })
          .catch(function (error) {

            self.isLoading = false;

            self.$refs.erroritemsIssued.open();
          });
    },
    confirmDeleteLoadingOrder(){

      this.$refs.deleteLoadingOrder.close();

      this.isLoading = true;

      var  self = this;

      axios.get('/deleteInventoryRequest/'+this.loadingOrder.id).then(function (response){

        self.isLoading = true;

        if(response.data.status_code == 200){
          self.getIRFRequests(self.pagination.current_page)
        }
        else{
          self.$refs.erroritemsIssued.open();
        }

      })
          .catch(function (error) {

            self.isLoading = true;

            self.$refs.erroritemsIssued.open();
          });
    },
    confirmIssue(){

      this.$refs.issue_entry.close();

      this.isLoading = true;

      var  self = this;


      axios.post('/issueItemsIrf', {
        item_id: self.item.id
      }).then(function (response){

        self.isLoading = false;

        if(response.data.status_code == 200){

          location.replace("/deliveryNote/"+self.item.id+"/"+self.item.warehouses[0].id);
        }
        else{


          self.$refs.erroritemsIssued.open();
        }

      })
          .catch(function (error) {

            self.$refs.loading.close();

            self.$refs.erroritemsIssued.open();
          });
    },

    getIRFRequests(page) {
      var self = this;
      console.log("Fetching IRF requests for page:", page);
      axios.get(`/getItemsRequests/all?page=${page}`)
          .then(response => {
            console.log("Loading orders:", response.data.data);
            console.log('Evans Mburu');
            self.irf_requests = response.data.data;
            self.filtered_irf_requests = response.data.data; // Ensure this is set
            self.pagination = response.data.pagination;
            self.loading = false;
            console.log('Evans Mburu 2');
          })
          .catch(error => {
            console.error(error);
            self.loading = false;
          });
    },
    issueItems(irf_request){
      this.$refs.issue_entry.open();
      this.item = irf_request;

    },
    filterItem(){
      var self = this;


      self.loading = true;

      if(self.to_date != "" && self.from_date != ""){

        let from_date = "";
        let to_date = "";
        let search_item = "";


        if(self.from_date.trim() == ""){
          from_date = "no_date";
        }
        else{
          from_date = self.from_date;
        }

        if(self.to_date.trim() == ""){
          to_date = "no_date";
        }
        else{
          to_date = self.to_date;
        }



        axios.get('/searchInventoryItem/'+from_date+"/"+to_date+"?page="+this.pagination.current_page)
            .then(
                function(response){

                  self.loading = false;

                  self.inventory_items = response.data.data.data ;
                  self.pagination =  response.data.pagination;

                }
            )
            .catch(
                function(error){

                  self.loading = false;

                });
      }
      else{
        self.$toastr.e("Please select dates");
      }
    },
    changePage: function (page) {
      this.pagination.current_page = page;
      this.getIRFRequests(this.pagination.current_page);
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
  },
  components:{
    SweetModal,
    LoadingOrder,
    Loading,
    DatePicker,
    Multiselect,
    'vue-ladda': VueLadda
  }
}
</script>
