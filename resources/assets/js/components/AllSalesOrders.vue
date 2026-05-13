<template>
    <div>

        <loading :active.sync="isLoading" :can-cancel="false" :is-full-page="fullPage"></loading>


        <!-- <div class="row">
        <div class="col-md-12">
          <a href="/createSalesOrder" class="btn btn-danger float-right"> Add New</a>
        </div>
      </div> -->

        <div class="row">
            <div class="row">
                <div class="col-md-12">
                    <a v-if="permissions.includes('Inventory')" href="/createSalesOrder"
                        class="btn btn-danger float-right"> Add New</a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <hr />
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <label>Filter by Status</label>
                <select class="form-control" v-model="status" @change="filterRequests($event.target.value)">
                    <option value="all"> -- All -- </option>
                    <option value="pending"> Pending </option>
                    <option value="approved"> Approved </option>
                    <option value="not approved"> Not Approved </option>
                    <option value="cancelled"> Cancelled </option>
                </select>
            </div>

            <div class="col-md-4"></div>

            <div class="col-md-4">

                <div>
                    <div class="input-group mb-3">
                        <input @keyup.enter="searchItem" placeholder="Search By SO #, customer, creator" type="text"
                            v-model="search_item" class="form-control" aria-label="" aria-describedby="basic-addon1">
                        <div class="input-group-append">
                            <button style="background-color: #3e59b0;" @click="searchItem" class="btn btn-info"
                                type="button"> <i style="font-size: 15px;" class="fa fa-search fa-2x"></i> </button>
                        </div>
                    </div>

                </div>

            </div>
        </div>


        <!-- Tab panes -->
        <div class="tab-content">
            <div class="tab-pane active" id="pos" role="tabpanel">

                <v-card>
                    <v-data-table class="purple" :hide-default-footer="true" :rows-per-page-items="rowsPerPageItems"
                        v-model="items_selected" :headers="headers" :items="sales_orders" item-key="id" select-all>
                        <template slot="items" slot-scope="props">
                            <tr style="cursor: pointer;">
                                <td>
                                    <v-checkbox v-model="props.selected" primary></v-checkbox>
                                </td>
                                <td>
                                    <a @click="getSalesOrderDetails(props.item)"
                                        style="text-decoration: underline;font-weight: bolder;color:blue;cursor: pointer;">
                                        {{ props.item.submitted_on }} </a>
                                </td>

                                <td>
                                    <span v-if="props.item.status == 'approved'">{{ props.item.so_number }} </span>
                                    <span v-else>N/A</span>
                                </td>
                                <td>
                                    {{ props.item.total }}
                                </td>
                                <td>
                                    {{ props.item.from }}
                                </td>
                                <td>
                                    {{ props.item.customer_name }}
                                </td>
                                <td>
                                    <span class="badge badge-primary" v-if="props.item.status == 'approved'">{{
                                        props.item.status }}</span>
                                    <span class="badge badge-danger"
                                        v-if="props.item.status == 'cancelled' || props.item.status == 'rejected'">{{
                                        props.item.status }}</span>
                                    <span class="badge badge-success" v-if="props.item.status == 'delivered'">{{
                                        props.item.status }}</span>
                                    <!-- <span class="badge badge-warning" v-if="props.item.status == 'pending' && props.item.approvers">{{ props.item.status }}-{{ props.item.approvers[0].approver.name }}</span> -->
                                    <span class="badge badge-warning"
                                        v-if="props.item.status == 'pending' && props.item.approvers">
                                        {{ props.item.status }}-{{ props.item.approvers.find(approver =>
                                            approver.approver.approval_status !== 'approved').approver.name }}
                                    </span>
                                </td>

                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-primary dropdown-toggle btn-sm"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Action
                                        </button>
                                        <div class="dropdown-menu">
                                            <a v-if="props.item.status == 'pending' && can_approve" href="#"
                                                @click="openApprovePOModal(props.item)"
                                                class="dropdown-item">Approve</a>
                                            <a v-if="props.item.status == 'pending' && can_approve" href="#"
                                                @click="openRejectPOModal(props.item)" class="dropdown-item">Reject</a>
                                            <a v-if="props.item.status == 'pending'"
                                                :href="'/editSalesOrder/' + props.item.id" class="dropdown-item">Edit</a>
                                            <a v-if="props.item.status == 'approved'"
                                                @click="openSalesOrderPreview(props.item)" href="#"
                                                style="margin-top: 5px;" data-toggle="tooltip" data-placement="top"
                                                class="dropdown-item"> Sales Order </a>
                                            <a href="#"
                                                v-if="props.item.status != 'cancelled' && props.item.status != 'approved'"
                                                class="dropdown-item" @click="openCancelModal(props.item)">Mark as
                                                Cancelled</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </v-data-table>
                </v-card>
            </div>
        </div>

        <nav aria-label="Page navigation example">
            <ul class="pagination">
                <li v-if="pagination.current_page > 1" class="page-item"><a
                        @click.prevent="changePage(pagination.current_page - 1)" class="page-link" href="#">Previous</a>
                </li>
                <li v-for="page in pagesNumber" v-bind:class="[page == isActived ? 'active' : '']" class="page-item"><a
                        @click.prevent="changePage(page)" class="page-link" href="#">{{ page }}</a></li>
                <li v-if="pagination.current_page < pagination.last_page" class="page-item"><a
                        @click.prevent="changePage(pagination.current_page + 1)" class="page-link" href="#">Next</a>
                </li>
            </ul>
        </nav>

        <sweet-modal ref="salesOrderView" title="Sales Order" width="99%">
            <sales-order-view :sales_order="sales_order_prop"></sales-order-view>
        </sweet-modal>

        <sweet-modal ref="approveSO" icon="warning">
            Please confirm sales order approval ?

            <hr />
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="approveSO()" type="button" style="border: none;background-color: #00c4f6;"
                            class="btn btn-success">Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>

        <sweet-modal ref="rejectSO" icon="warning">
            Reject approval of this sales order ?

            <hr />
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="rejectSO()" type="button" style="border: none;background-color: #00c4f6;"
                            class="btn btn-success">Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>
        <sweet-modal ref="cancelSO" icon="warning">
            {{ error_message }}
            <hr />
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="cancelSO()" type="button" style="border: none;background-color: #00c4f6;"
                            class="btn btn-success">Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>
        <sweet-modal ref="successCancelledSO" icon="success">
            Sales order cancelled.
        </sweet-modal>

        <sweet-modal ref="successSORejected" icon="success">
            Sales order marked as rejected.
        </sweet-modal>
        <sweet-modal ref="successSO" icon="success">
            External requisition(s) approved.
        </sweet-modal>
        <sweet-modal ref="errorSO" icon="error">
            {{ error_message }}
        </sweet-modal>

    </div>
</template>

<script>

import Toastr from 'vue-toastr';
import VueLadda from 'vue-ladda';
import { SweetModal } from 'sweet-modal-vue';
import SalesOrderView from "./SalesOrderView.vue";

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
        rowsPerPageItems: [50, 100, 150, 200],
        headers: [
            { text: 'DATE', value: 'name', sortable: false },
            { text: 'SO NUMBER', value: 'so_number', sortable: false },
            { text: 'GROSS AMOUNT', value: 'gross_amount', sortable: false },
            { text: 'FROM', value: 'from', sortable: false },
            { text: 'CUSTOMER', value: 'customer', sortable: false },
            { text: 'STATUS', value: 'status', sortable: false },
            { text: 'OPTIONS', value: 'options', sortable: false }
        ],
        error_message: "",
        additional_comments: "",
        from_date: "",
        items_selected: [],
        to_date: "",
        sales_orders: [],
        sales_order: {},
        search_item: "",
        status: "all",
        loading: false,
        isLoading: false,
        fullPage: true,
        allSelected: false,
        show_actions: false,
        selected_items: [],
        bulk_action_type: "",
        number_of_pending_pos: 0,
        pagination: {
            total: 0,
            per_page: 2,
            from: 1,
            to: 0,
            current_page: 1
        },
        offset: 4,
        approvers: [],
        delivery_status: "all",
        payment_status: "all",
        suppliers: [],
        users: [],
        moreFilters: false,
        can_approve: false,
        sales_order_prop: {},
        // role: "",
        permissions: [],
        csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    }),
    mounted() {
        this.getSalesOrders();
        this.isApprover();
        this.getSalesOrderApprovers();
        // roles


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
    methods: {
        openSalesOrderPreview(sales_order) {
            this.sales_order = sales_order;
            location.replace('/salesOrderPreview/' + sales_order.id);
        },

        openApprovePOModal(sales_order) {
            this.sales_order = sales_order;

            this.$refs.approveSO.open();
        },
        openRejectPOModal(sales_order) {
            this.sales_order = sales_order;

            this.$refs.rejectSO.open();
        },
        openCancelModal(sales_order) {

            this.sales_order = sales_order;
            let so_number = sales_order.status == 'pending' ? 'N/A' : sales_order.id;

            this.error_message = "Do you want to cancel sales order: " + so_number + " ?";

            this.$refs.cancelSO.open();
        },

        isApprover() {
            var self = this;

            axios.get('/isApprover')
                .then(
                    function (response) {


                        self.can_approve = response.data.can_approve;


                    }
                )
                .catch(
                    function (error) {
                        console.log(error);
                    });
        },

        approveSO() {
            this.$refs.approveSO.close();

            let self = this;

            this.isLoading = true;

            axios.post('/approveSalesOrder/' + this.sales_order.id)
                .then(
                    function (response) {

                        self.isLoading = false;

                        if (response.data.status_code == 200) {
                            self.$toastr.s("Sales order approved");
                            self.getSalesOrders();
                            window.events.$emit('salesorderapproved');
                        }
                        else {
                            self.$toastr.e(response.data.message);
                        }


                    }
                )
                .catch(
                    function (error) {
                        self.isLoading = false;
                        self.$toastr.e("An error ocurred. Please contact system admin");
                        console.log(error);
                    });


        },

        rejectPO() {
            this.$refs.rejectSO.close();

            let self = this;

            this.isLoading = true;

            axios.post('/rejectSalesOrder/' + this.sales_order.id)
                .then(
                    function (response) {

                        self.isLoading = false;

                        if (response.data.status_code == 200) {
                            self.$toastr.s("Purchase order rejected");
                            self.getSalesOrders();
                        }
                        else {
                            self.$toastr.e(response.data.message);
                        }


                    }
                )
                .catch(
                    function (error) {
                        self.isLoading = false;
                        self.$toastr.e("An error ocurred. Please contact system admin");
                        console.log(error);
                    });
        },

        cancelSO() {
            var self = this;

            this.$refs.cancelSO.close();

            self.isLoading = true;



            axios.post('/cancelSalesOrder/' + this.sales_order.id)
                .then(
                    function (response) {

                        self.isLoading = false;

                        if (response.data.status_code == 200) {
                            self.$refs.successCancelledSO.open();

                            location.replace("/inventory");
                        }
                        else {
                            self.$refs.errorSO.open();
                            self.error_message = response.data.message;
                        }






                    }
                )
                .catch(
                    function (error) {
                        console.log(error);
                    });
        },



        getSalesOrderDetails(sales_order) {
            let self = this;

            this.sales_order.id = sales_order.id;
            console.log('this.sales_order.id ', this.sales_order.id)

            this.isLoading = true;

            axios.get('/getSalesOrderDetails/' + this.sales_order.id)
                .then(
                    function (response) {

                        self.isLoading = false
                        self.sales_order_prop = response.data;

                        for (const item of self.sales_order_prop.items) {
                            item.margin = self.calculateMargin(item);
                            item.volume = self.calculateVolumeSold(item);
                        }

                        self.$refs.salesOrderView.open();

                    }
                )
                .catch(
                    function (error) {
                        self.isLoading = false
                        console.log(error);
                    });
        },

        calculateMargin(item) {
            if (item.unit_price && item.net && item.pack_size && item.unit_cost) {
                // const new_initial_cost = item.initial_cost;
                const margin = (parseFloat(item.unit_price) - parseFloat(item.unit_cost)) / parseFloat(item.pack_size);
                return isNaN(margin) ? 0 : margin.toFixed(2);
            } else {
                return 0;
            }
        },
        calculateVolumeSold(item) {
            return isNaN(item.qty * item.pack_size) ? 0 : (item.qty * item.pack_size).toFixed(0);
        },
        calculateTotalMargin(item) {

            console.log("Item:", item);
            console.log("Margin:", item.margin);
            console.log("Volume:", item.volume);
            // Check if item.margin and item.volume are valid numbers
            if (!isNaN(parseFloat(item.margin)) && !isNaN(parseFloat(item.volume))) {
                return (parseFloat(item.margin) * parseFloat(item.volume)).toFixed(2);
            } else {
                return "N/A"; // Or any other fallback value to indicate an error
            }
        },

        getTotalMargin() {
            let totalMargin = 0;
            this.sales_order.items.forEach(item => {
                totalMargin += parseFloat(item.margin * item.volume);
            });
            return totalMargin.toFixed(2);
        },
        getTotalVolumeSold() {
            let totalVolume = 0;
            this.sales_order.items.forEach(item => {
                totalVolume += parseFloat(item.volume);
            });
            return totalVolume.toFixed(0);
        },


        marginPercentage(item) {
            let totalGross = 0;
            let grossAmount = sales_order.total_gross;

            // Calculate total gross and gross amount
            item.forEach(item => {
                totalGross += parseFloat(item.gross);
                grossAmount += parseFloat(item.unit_price) * parseInt(item.qty);
            });

            if (grossAmount !== 0) {
                return ((totalGross / grossAmount) * 100).toFixed(2);
            } else {
                return 0;
            }
        },
        netMargin(item, deliveryCost) {
            let totalGross = 0;

            // Calculate total gross
            item.forEach(item => {
                totalGross += parseFloat(item.gross);
            });

            return totalGross - parseFloat(deliveryCost);
        },
        totalGrossMargin(item) {
            let grossMargin = 0;

            // Calculate total gross margin
            item.forEach(item => {
                const unitPrice = parseFloat(item.unit_price);
                const initialCost = parseFloat(item.initial_cost);
                const packSize = parseInt(item.pack_size);
                const qty = parseInt(item.qty);

                console.log(qty, packSize, unitPrice, initialCost);

                const margin = ((unitPrice - initialCost) / packSize) * (packSize * qty);
                console.log(margin);

                grossMargin += margin;
            });

            return grossMargin;
        },



        changePage: function (page) {
            this.pagination.current_page = page;
            this.getSalesOrders(this.pagination.current_page);
        },
        searchItem() {
            var self = this;

            if (this.search_item != "") {

                this.isLoading = true;

                axios.post('/searchSOByKeyword', { keyword: self.search_item, status: 'all' })
                    .then(
                        function (response) {

                            self.isLoading = false;

                            self.sales_orders = response.data.data;

                        }
                    )
                    .catch(
                        function (error) {
                            self.isLoading = false;

                        });
            }
            else {
                self.$toastr.e("Please enter search keyword");
            }
        },
        filterRequests(filter_type) {
            this.isLoading = true;
            this.status = filter_type;

            var self = this;
            axios.get('/salesOrdersJson/' + filter_type + "?page=1")
                .then(
                    function (response) {
                        self.isLoading = false;

                        self.filtered_sales_orders = self.sales_orders = response.data.data;
                        self.pagination = response.data.pagination;
                    }
                )
                .catch(
                    function (error) {
                        self.isLoading = false;
                        console.log(error);
                    });
        },



        getSalesOrders() {
            var self = this;

            this.isLoading = true;

            axios.get('/salesOrders/' + this.status + '?page=' + this.pagination.current_page)
                .then(
                    function (response) {

                        self.isLoading = false;

                        self.sales_orders = response.data.data;
                        self.pagination = response.data.pagination;
                        console.log('sales orders', response.data.data);

                    }
                )
                .catch(
                    function (error) {
                        self.isLoading = false;
                        console.log(error);
                    });
        },
        changePage: function (page) {
            this.pagination.current_page = page;
            this.getSalesOrders(this.pagination.current_page);
        }
    },

    components: {
        'vue-ladda': VueLadda,
        Loading,
        SweetModal,
        SalesOrderView,
        Multiselect
    },
    computed: {
        salesOrderTitle() {
            if (this.sales_order_prop && this.sales_order_prop.id) {
                return `Sales Order - ${this.sales_order_prop.id}`;
            } else {
                return "Sales Order";
            }
        },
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
<style type="text/css">
.v-datatable__actions {
    display: none;
}

.v-datatable thead {
    background-color: #3e59b0;
}

table.v-table thead th {
    color: #fff;
    font-weight: 700;
    font-size: 1em;
}

.nav-pills .nav-link.active,
.nav-pills .show>.nav-link {
    background-color: #3e59b0;
    color: #fff;
}

.nav-pills .nav-link {
    border-radius: 0px;
}

.nav-pills ul li a {
    color: #fff;
}

.theme--light.v-table thead th {
    color: #fff;
}
</style>
