<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"

                 :is-full-page="fullPage"></loading>

       <!-- <div class="row" id="date_filters">
            <div class="col-md-3">
                <div class="form-group">
                    <label  >
                        <b>PO Status: </b>
                    </label>

                        <br/>

                    <div >
                        <multiselect  @input="filterByStatus"   v-model="morefilter.selected_status" :options="statuses"  placeholder="Search status"  ></multiselect>
                    </div>
                </div>
            </div>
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
        </div>-->
        <div class="row">
           <!-- <div class="col-md-2">
                <div class="form-group">
                    <label>
                        <b>From: </b>
                    </label>

                    <date-picker  style="width: 100%;" :lang="lang" v-model="from_date" valueType="format" :first-day-of-week="1"></date-picker>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <label  >
                        <b>To: </b>
                    </label>
                    <date-picker  style="width: 100%;" :lang="lang" v-model="to_date" valueType="format" :first-day-of-week="1"></date-picker>
                </div>
            </div>-->
            <div class="col-md-12">
                <div class="form-group float-right">
                    <br/>
                    <!--<a style="color:#fff;border-radius: 0px;"  class="btn btn-lg btn-danger" @click="downloadReport()"><i class="fa fa-download"></i> Download PDF</a> &nbsp;&nbsp;&nbsp;-->
                    <a style="border-radius: 0px;"  v-on:click.stop.prevent="exportToExcel()"   href="" class="btn btn-lg btn-info"><i class="fa fa-file-excel-o"></i> Export Excel</a>
                </div>
            </div>
        </div>

        <v-data-table
                class="purple"
                :hide-default-footer="true"
                :rows-per-page-items="rowsPerPageItems"
                :headers="headers"
                :items="purchase_orders"
                item-key="id"

        >
            <template slot="items" slot-scope="props">
                <tr  >

                    <td>
                         {{ props.item.submitted_on }}
                    </td>


                    <td>
                        <span v-if="props.item.status == 'approved'">{{ props.item.po_number }} </span>
                        <span v-else >N/A</span>
                    </td>

                    <td>
                        {{ props.item.from }}
                    </td>
                    <td>
                        {{ props.item.supplier_name}}
                    </td>
                    <td>
                        {{ props.item.total }}
                    </td>
                    <td>
                        {{ props.item.amount_paid }}
                    </td>
                    <td>
                        <span class="badge badge-primary" v-if="props.item.status == 'approved'">{{ props.item.status }}</span>
                        <span class="badge badge-danger" v-if="props.item.status == 'cancelled' || props.item.status == 'rejected'">{{ props.item.status }}</span>
                        <span class="badge badge-success" v-if="props.item.status == 'delivered'">{{ props.item.status }}</span>
                        <span class="badge badge-warning" v-if="props.item.status == 'pending'">{{ props.item.status }}</span>
                    </td>
                </tr>
            </template>
        </v-data-table>

        <nav aria-label="Page navigation " style="margin-top: 20px;">
            <ul class="pagination justify-content-center">
                <li v-if="pagination.current_page > 1" class="page-item"><a @click.prevent="changePage(pagination.current_page - 1)" class="page-link" href="#">Previous</a></li>
                <li v-for="page in pagesNumber"
                    v-bind:class="[ page == isActived ? 'active' : '']" class="page-item"><a @click.prevent="changePage(page)" class="page-link" href="#">{{ page }}</a></li>
                <li v-if="pagination.current_page < pagination.last_page"  class="page-item"><a  @click.prevent="changePage(pagination.current_page + 1)"class="page-link" href="#">Next</a></li>
            </ul>
        </nav>



    </div>
</template>

<script>

    import Multiselect from 'vue-multiselect';
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    export default {
        name: 'purchase-orders',
        data: () => ({
            statuses:["all","pending","approved","cancelled","rejected"],
            morefilter:{
                selected_status:"",
                selected_supplier:"",
                selected_budget:"",
                selected_requester:"",
                selected_num_of_days:""
            },
            rowsPerPageItems: [50, 100, 150, 200],
            fullPage:false,
            isLoading: false,
            headers: [
                { text: 'DATE', value: 'name' , sortable: false},
                { text: 'PO NUMBER', value: 'po_number', sortable: false },
                { text: 'FROM', value: 'from' , sortable: false},
                { text: 'SUPPLIER', value: 'supplier' , sortable: false},
                { text: 'GROSS AMOUNT', value: 'gross_amount' , sortable: false},
                { text: 'AMOUNT PAID', value: 'amount_paid' , sortable: false},
                { text: 'STATUS', value: 'status' , sortable: false},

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
            purchase_orders: [],
            filtered_purchase_orders:[],
            purchase_order: {},
            from_date:"",
            to_date:"",
            status:"all",
            duration:"100",
            users:[],
            budgets:[],
            suppliers:[],
            pagination: {
                total: 0,
                per_page: 2,
                from: 1,
                to: 0,
                current_page: 1
            },
            budget:"all",
            requester:"all",
            supplier:"all",
            delivery_status:"all",
            payment_status:"all",
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted(){
            this.getPurchaseOrders();
            this.getBudgets();
            this.getSuppliersJson();
            this.getAllUsers();
        },
        methods:{
            changePage: function (page) {
                this.pagination.current_page = page;
                this.getPurchaseOrders(this.pagination.current_page);
            },

            filterByRequester(){
                this.requester = this.morefilter.selected_requester.id;
                this.getPurchaseOrders();
            },

            filterBySuppliers(){

                this.supplier = this.morefilter.selected_supplier.id;

                this.getPurchaseOrders();


            },

            filterByBudget(){


                this.budget = this.morefilter.selected_budget.budget_id;

                this.getPurchaseOrders();


            },

            filterRequestByDeliveryStatus(delivery_status){
                this.delivery_status = delivery_status;

                this.getPurchaseOrders();
            },

            filterByStatus(){

                this.status = this.morefilter.selected_status;

                this.getPurchaseOrders();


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

            getPurchaseOrders(){
                let self = this;

                this.isLoading = true;


                axios.get('/getPurchaseOrdersJson/'+this.status+'/'+this.budget+'/'+this.supplier+'/'+this.requester+'/'+this.duration+'/'+this.payment_status+'/'+this.delivery_status+'?page='+this.pagination.current_page)
                    .then(
                        function(response){


                            self.isLoading = false;

                            self.purchase_orders = response.data.data;
                            self.pagination =  response.data.pagination;

                            console.log(self.purchase_orders);

                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            console.log(error);
                        });
            },

            exportToExcel(){
                let from_date = this.from_date != "" ? this.from_date.replace("/",'-').replace("/",'-') : "no_date";
                let to_date = this.to_date != "" ? this.to_date.replace("/",'-').replace("/",'-') : "no_date";

                location.replace("/exportPoReport/"+from_date+"/"+to_date+"/"+this.status);
            },


           /* getPurchaseOrders(from_date_pr, to_date_pr, status){
                var self = this;

                axios.post('/getPurchaseOrdersReport',
                    {
                        from_date: from_date_pr,
                        to_date: to_date_pr,
                        status: status,
                        _token: self.csrf
                    }
                )
                    .then(
                        function(response){

                            console.log(response.data);

                            self.purchase_orders = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },*/

            filterReport(){
                this.from_date = $("#from_date").val();
                this.to_date = $("#to_date").val();

                if(this.from_date != ""){

                    if(this.to_date != "") {
                        this.getPurchaseOrders(this.from_date, this.to_date, this.status);
                    }
                    else{
                        alert("Please select TO date");
                    }
                }
                else{
                    alert("Please select FROM date");
                }
            },
            downloadReport(){

                let from_date = this.from_date != "" ? this.from_date.replace("/",'-').replace("/",'-') : "no_date";
                let to_date = this.to_date != "" ? this.to_date.replace("/",'-').replace("/",'-') : "no_date";

                location.replace("/downloadPoReport/"+from_date+"/"+to_date+"/"+this.status);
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
            Loading,
            Multiselect
        }
    }
</script>
