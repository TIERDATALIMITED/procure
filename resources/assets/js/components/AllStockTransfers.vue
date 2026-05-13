<template>
    <div>

        <loading :active.sync="isLoading" :can-cancel="false" :is-full-page="fullPage"></loading>


        <!-- <div class="row">
        <div class="col-md-12">
          <a href="/createStockTransfer" class="btn btn-danger float-right"> Add New Stock Transfer</a>
        </div>
      </div> -->

        <div class="row">
            <div class="col-md-12">
                <a v-if="permissions.includes('Inventory')" href="/createStockTransfer"
                    class="btn btn-danger float-right"> Add New Stock Transfer</a>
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
                <select class="form-control" v-model="status" @change="filterRequests">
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
                        v-model="items_selected" :headers="headers" :items="stock_transfers" item-key="id" select-all>
                        <template slot="items" slot-scope="props">
                            <tr style="cursor: pointer;">
                                <td>
                                    <v-checkbox v-model="props.selected" primary></v-checkbox>
                                </td>
                                <td>
                                    <a @click="getStockTransferDetails(props.item)"
                                        style="text-decoration: underline;font-weight: bolder;color:blue;cursor: pointer;">
                                        {{ props.item.submitted_on }} </a>
                                </td>

                                <td>
                                    <span v-if="props.item.status == 'approved'">{{ props.item.transfer_number }}
                                    </span>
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
                                                :href="'/editStockTransfer/' + props.item.id"
                                                class="dropdown-item">Edit</a>
                                            <a v-if="props.item.status == 'approved'"
                                                @click="openStockTransferPreview(props.item)" href="#"
                                                style="margin-top: 5px;" data-toggle="tooltip" data-placement="top"
                                                class="dropdown-item"> Stock Transfer </a>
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

        <sweet-modal ref="stockTransferView" title="Stock Transfer" width="99%">
            <stock-transfer-view :stock_transfer="stock_transfer_prop"></stock-transfer-view>
        </sweet-modal>

        <sweet-modal ref="approveStockTransfer" icon="warning">
            Please confirm stock transfer approval ?

            <hr />
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="approveStockTransfer()" type="button"
                            style="border: none;background-color: #00c4f6;" class="btn btn-success">Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>

        <sweet-modal ref="rejectStockTransfer" icon="warning">
            Reject approval of this stock transfer ?

            <hr />
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="rejectStockTransfer()" type="button"
                            style="border: none;background-color: #00c4f6;" class="btn btn-success">Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>
        <sweet-modal ref="cancelStockTransfer" icon="warning">
            {{ error_message }}
            <hr />
            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="cancelStockTransfer()" type="button"
                            style="border: none;background-color: #00c4f6;" class="btn btn-success">Continue</button>
                    </div>
                </div>
            </div>
        </sweet-modal>
        <sweet-modal ref="successCancelledSO" icon="success">
            stock transfer cancelled.
        </sweet-modal>

        <sweet-modal ref="successSORejected" icon="success">
            stock transfer marked as rejected.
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
import stockTransferView from "./StockTransferDetails.vue";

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
            { text: 'TRANSFER NUMBER', value: 'transfer_number', sortable: false },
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
        stock_transfers: [],
        stock_transfer: {},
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

        delivery_status: "all",
        payment_status: "all",
        suppliers: [],
        users: [],
        moreFilters: false,
        can_approve: false,
        stock_transfer_prop: {},
        // role: '',
        permissions: [],
        csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    }),
    mounted() {
        this.getStockTransfers();
        this.isApprover();

        this.role = localStorage.getItem("permissions");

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
        openStockTransferPreview(sales_order) {
            this.sales_order = sales_order;
            location.replace('/stockTransferPreview/' + sales_order.id);
        },

        openApprovePOModal(stock_transfer) {
            this.stock_transfer = stock_transfer;

            this.$refs.approveStockTransfer.open();
        },
        openRejectPOModal(stock_transfer) {
            this.stock_transfer = stock_transfer;

            this.$refs.rejectStockTransfer.open();
        },
        openCancelModal(stock_transfer) {

            this.stock_transfer = stock_transfer;
            let transfer_number = stock_transfer.status == 'pending' ? 'N/A' : stock_transfer.id;

            this.error_message = "Do you want to cancel stock transfer: " + transfer_number + " ?";

            this.$refs.cancelStockTransfer.open();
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

        approveStockTransfer() {
            this.$refs.approveStockTransfer.close();

            let self = this;

            this.isLoading = true;

            axios.post('/approvestockTransfer/' + this.stock_transfer.id)
                .then(
                    function (response) {

                        self.isLoading = false;

                        if (response.data.status_code == 200) {
                            self.$toastr.s("stock transfer approved");
                            self.getStockTransfers();
                            window.events.$emit('stockTransferapproved');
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

        rejectStockTransfer() {
            this.$refs.rejectStockTransfer.close();

            let self = this;

            this.isLoading = true;

            axios.post('/rejectstockTransfer/' + this.stock_transfer.id)
                .then(
                    function (response) {

                        self.isLoading = false;

                        if (response.data.status_code == 200) {
                            self.$toastr.s("stock transfer rejected");
                            self.getStockTransfers();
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

        cancelStockTransfer() {
            var self = this;

            this.$refs.cancelStockTransfer.close();

            self.isLoading = true;



            axios.post('/cancelstockTransfer/' + this.stock_transfer.id)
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



        getStockTransferDetails(stock_transfer) {
            let self = this;

            this.stock_transfer.id = stock_transfer.id;
            console.log('this.stock_transfer.id ', this.stock_transfer.id)

            this.isLoading = true;

            axios.get('/getStockTransferDetails/' + this.stock_transfer.id)
                .then(
                    function (response) {

                        self.isLoading = false
                        self.stock_transfer_prop = response.data;

                        for (const item of self.stock_transfer_prop.items) {
                            item.margin = self.calculateMargin(item);
                            item.volume = self.calculateVolumeSold(item);
                        }

                        self.$refs.stockTransferView.open();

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
            this.stock_transfer.items.forEach(item => {
                totalMargin += parseFloat(item.margin * item.volume);
            });
            return totalMargin.toFixed(2);
        },
        getTotalVolumeSold() {
            let totalVolume = 0;
            this.stock_transfer.items.forEach(item => {
                totalVolume += parseFloat(item.volume);
            });
            return totalVolume.toFixed(0);
        },


        marginPercentage(item) {
            let totalGross = 0;
            let grossAmount = stock_transfer.total_gross;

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
            this.getStockTransfers(this.pagination.current_page);
        },
        searchItem() {
            var self = this;



            if (this.search_item != "") {

                this.isLoading = true;

                axios.get('/searchSOByKeyword/' + self.search_item)
                    .then(
                        function (response) {

                            self.isLoading = false;

                            self.stock_transfers = response.data;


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

            this.getStockTransfers();

            /*//filter from database
            var self = this;
            axios.get('/getPurchaseOrdersJson/'+filter_type+"?page=1")
                .then(
                    function(response){
                        self.isLoading = false;

                        self.filtered_stock_transfers = self.stock_transfers = response.data.data;
                        self.pagination =  response.data.pagination;

                    }
                )
                .catch(
                    function(error){
                        self.isLoading = false;
                        console.log(error);
                    });*/

        },

        changePage: function (page) {
            this.pagination.current_page = page;
            this.getStockTransfers(this.pagination.current_page);
        },



        getStockTransfers() {
            var self = this;

            this.isLoading = true;

            axios.get('/stockTransfers/' + this.status + '?page=' + this.pagination.current_page)
                .then(
                    function (response) {

                        self.isLoading = false;

                        self.stock_transfers = response.data.data;
                        self.pagination = response.data.pagination;
                        console.log('stock transfers', response.data.data);

                    }
                )
                .catch(
                    function (error) {
                        self.isLoading = false;
                        console.log(error);
                    });
        }
    },

    components: {
        'vue-ladda': VueLadda,
        Loading,
        SweetModal,
        stockTransferView,
        Multiselect
    },
    computed: {
        stockTransferTitle() {
            if (this.stock_transfer_prop && this.stock_transfer_prop.id) {
                return `stock transfer - ${this.stock_transfer_prop.id}`;
            } else {
                return "stock transfer";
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
