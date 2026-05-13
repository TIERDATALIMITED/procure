<template>
    <div >
        <loading :active.sync="isLoading"
                 :can-cancel="false"

                 :is-full-page="fullPage"></loading>



        <div class="row ">
            <div class="col-md-2" >
                <div class="card card-icon mb-4">
                    <div class="card-body text-center"><i class="i-Checkout-Bag"></i>
                        <p class="text-muted mt-2 mb-2">Totol POs</p>
                        <p class="text-primary text-24 line-height-1 m-0">{{ po_stats.total_pos }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-2" >
                <div class="card card-icon mb-4">
                    <div class="card-body text-center"><i class="i-Checkout-Bag"></i>
                        <p class="text-muted mt-2 mb-2">Approved POs</p>
                        <p class="text-primary text-24 line-height-1 m-0">{{ po_stats.approved_pos }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2" >
                <div class="card card-icon mb-4">
                    <div class="card-body text-center"><i class="i-Checkout-Bag"></i>
                        <p class="text-muted mt-2 mb-2">Pending POs</p>
                        <p class="text-primary text-24 line-height-1 m-0">{{ po_stats.pending_pos }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2" >
                <div class="card card-icon mb-4">
                    <div class="card-body text-center"><i class="i-Checkout-Bag"></i>
                        <p class="text-muted mt-2 mb-2">Rejected POs</p>
                        <p class="text-primary text-24 line-height-1 m-0">{{ po_stats.rejected_pos }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2" >
                <div class="card card-icon mb-4">
                    <div class="card-body text-center"><i class="i-Checkout-Bag"></i>
                        <p class="text-muted mt-2 mb-2">Totol Approved Amount</p>
                        <p class="text-primary text-24 line-height-1 m-0">{{ po_stats.total_amount_approved }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-2" >
                <div class="card card-icon mb-4">
                    <div class="card-body text-center"><i class="i-Checkout-Bag"></i>
                        <p class="text-muted mt-2 mb-2">Totol Pending Amount</p>
                        <p class="text-primary text-24 line-height-1 m-0">{{ po_stats.total_amount_pending }}</p>
                    </div>
                </div>
            </div>
        </div>
        <br/>




        <!-- Tab panes -->
        <div class="tab-content">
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

                    >
                        <template slot="items" slot-scope="props">
                            <tr style="cursor: pointer;" @click="navigatePoDetails(props.item.id, $event)">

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
                                    <span class="badge badge-primary" v-if="props.item.status == 'approved'">{{ props.item.status }}</span>
                                    <span class="badge badge-danger" v-if="props.item.status == 'cancelled' || props.item.status == 'rejected'">{{ props.item.status }}</span>
                                    <span class="badge badge-success" v-if="props.item.status == 'delivered'">{{ props.item.status }}</span>
                                    <span class="badge badge-warning" v-if="props.item.status == 'pending'">{{ props.item.status }}</span>
                                </td>


                            </tr>
                        </template>
                    </v-data-table>
                </v-card>
            </div>
        </div>
        <div class="row">

            <div class="col-md-6">
                <nav aria-label="Page navigation float-right" style="margin-top: 20px;">
                    <ul class="pagination justify-content-center">
                        <li v-if="pagination.current_page > 1" class="page-item"><a @click.prevent="changePage(pagination.current_page - 1)" class="page-link" href="#">Previous</a></li>
                        <li v-for="page in pagesNumber"
                            v-bind:class="[ page == isActived ? 'active' : '']" class="page-item"><a @click.prevent="changePage(page)" class="page-link" href="#">{{ page }}</a></li>
                        <li v-if="pagination.current_page < pagination.last_page"  class="page-item"><a  @click.prevent="changePage(pagination.current_page + 1)"class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>
        </div>

    </div>
</template>

<script>
    import {SweetModal} from 'sweet-modal-vue';
    import Multiselect from 'vue-multiselect';
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    export default {
        name: 'budgets',
        data: () => ({
            po_stats:{
                total_pos:"",
                approved_pos:"",
                pending_pos:"",
                rejected_pos:"",
                total_amount_approved:"",
                total_amount_pending:""
            },
            budgets_selected:[],
            errorMessage:"",
            options: {
                labels: []
            },
            series: [],
            selected:[],
            rowsPerPageItems: [50, 100, 150, 200],
            headers: [
                { text: 'DATE', value: 'name' , sortable: false},
                { text: 'PO NUMBER', value: 'po_number', sortable: false },
                { text: 'GROSS AMOUNT', value: 'gross_amount' , sortable: false},
                { text: 'FROM', value: 'from' , sortable: false},
                { text: 'STATUS', value: 'status' , sortable: false}
            ],
            department_spends:[],
            department: "",
            budgets: [],
            archived_budgets:[],
            isLoading: false,
            fullPage: true,
            departments:[],
            pagination: {
                total: 0,
                per_page: 2,
                from: 1,
                to: 0,
                current_page: 1
            },
            paginationArchived:{
                total: 0,
                per_page: 2,
                from: 1,
                to: 0,
                current_page: 1
            },
            budget_summaries:{
                paid:0,
                approved:0,
                requested:0,
                balance:0
            },
            purchase_orders:[],
            offset: 4,
            offsetArchived: 4,
            default_currency:"",
            supplier_id:"",
            status:"all",
            budget:"all",
            requester:"all",
            duration:"all",
            supplier:"all",
            delivery_status:"all",
            payment_status:"all",
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {

            let url_arr = location.href.split("/");

            this.supplier_id = this.supplier = url_arr[4];

            this.getSupplierStats();

            this.getPurchaseOrders()

        },
        methods:{

            navigatePoDetails(po_id, event){

                if(event.target.localName == "td"){
                    location.replace("/poDetails/"+po_id);
                }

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



                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            console.log(error);
                        });
            },

            getSupplierStats(){
                let self = this;

                axios.get('/getSupplierStats/'+this.supplier_id)
                    .then(
                        function(response){

                           self.po_stats = response.data

                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;

                            console.log(error);
                        });
            },

            changePage: function (page) {
                this.pagination.current_page = page;
                this.getPurchaseOrders();
            },

        },
        computed: {
            isActived: function () {
                return this.pagination.current_page;
            },
            isActivedArchived: function () {
                return this.paginationArchived.current_page;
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
            pagesNumberArchived: function () {
                if (!this.paginationArchived.to) {
                    return [];
                }
                var from = this.paginationArchived.current_page - this.offsetArchived;
                if (from < 1) {
                    from = 1;
                }
                var to = from + (this.offset * 2);
                if (to >= this.paginationArchived.last_page) {
                    to = this.paginationArchived.last_page;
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
            Loading,
            Multiselect
        },
        watch:{
            department(){
                this.filterByDepartment();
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

