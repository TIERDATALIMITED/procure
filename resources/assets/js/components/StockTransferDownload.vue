<template>
    <div>
        <loading :active.sync="isLoading" :can-cancel="false" :is-full-page="fullPage"></loading>

        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h3 class="text-themecolor">Stock Transfer preview</h3>
            </div>
            <div class="col-md-7">
                <button style="margin-bottom: 10px" class="btn btn-danger float-right" type="button"
                    @click="printpurchaseOrder">
                    Download
                </button>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <div id="purchaseOrderPrint">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="header-logo">
                                            <img style="max-width: 200px" src="/be_energy_logo.png" />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div style="clear: both">
                                            <p style="margin-bottom: 5px !important" class="float-right">
                                                <strong>Africa-Re Centre, 4th Floor</strong>
                                            </p>
                                        </div>
                                        <div style="clear: both">
                                            <p style="margin-bottom: 5px !important" class="float-right">
                                                <strong>Hospital Road, Upper Hill</strong>
                                            </p>
                                        </div>
                                        <div style="clear: both">
                                            <p style="margin-bottom: 5px !important" class="float-right">
                                                <strong>P.O.Box 19095, 00501</strong>
                                            </p>
                                        </div>
                                        <div style="clear: both">
                                            <p style="margin-bottom: 5px !important" class="float-right">
                                                <strong>Nairobi, Kenya</strong>
                                            </p>
                                        </div>
                                        <div style="clear: both">
                                            <p style="margin-bottom: 5px !important" class="float-right">
                                                <strong>Tel: +254 20 273 0003/8/9</strong>
                                            </p>
                                        </div>
                                        <div style="clear: both">
                                            <p style="margin-bottom: 5px !important" class="float-right">
                                                <strong>Fax: +254 20 273 8555</strong>
                                            </p>
                                        </div>
                                        <div style="clear: both">
                                            <p style="margin-bottom: 5px !important" class="float-right">
                                                <strong>Web: www.beenergy.co.ke</strong>
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <br />
                                <br />

                                <br />
                                <br />

                                <!-- <div
                    class="row"
                    v-if="loading_order.details.order_type == 'loading order'"
                  >
                    <div class="col-md-12 text-center">
                      <h1>Loading Order</h1>
                    </div>
                  </div> -->
                                <div class="row">
                                    <div class="col-md-12 text-center">
                                        <h1>Stock Transfer</h1>
                                    </div>
                                </div>

                                <div class="header">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th>
                                                <strong>Stock Transfer No:</strong>
                                                {{ stock_transfer.transfer_number }}
                                            </th>
                                            <th>
                                                <strong>Stock Transfer Date:</strong>
                                                {{ formatDate(stock_transfer.created_at) }}
                                            </th>
                                            <th>
                                                <strong>Delivery Type:</strong>
                                                Stock Transfer
                                            </th>
                                        </tr>
                                    </table>
                                    <br />
                                    <table class="table table-bordered">
                                        <tr>
                                            <th>
                                                <span><strong>Station :</strong>
                                                    {{ stock_transfer.station_name}}
                                                </span>
                                                <!-- <span v-else
                            ><strong>Station :</strong>
                            {{ loading_order.details.station }}
                          </span> -->
                                            </th>
                                            <!-- <th>
                          <span
                            v-if="
                              loading_order.details.order_type == 'loading order'
                            "
                            ><strong>Customer Acc:</strong>
                            {{ loading_order.details.acc_number }}
                          </span>
                        </th>
                        <th>
                          <span
                            v-if="
                              loading_order.details.order_type == 'loading order'
                            "
                            ><strong>Customer Phone Number. :</strong>
                            {{ loading_order.details.phone_number }}
                          </span>
                        </th> -->
                                            <!-- <th>
                          <strong>LPO No. :</strong>
                          {{ loading_order.details.loading_no }}
                        </th> -->
                                        </tr>
                                        <!-- <tr>
                        <th>
                          <strong>Driver Name :</strong>
                          {{ loading_order.details.driver_name }}
                        </th>
                        <th>
                          <strong>Driver Phone Number :</strong>
                          {{ loading_order.details.driver_phone_number }}
                        </th>
                        <th>
                          <strong>Driver ID Number:</strong>
                          {{ loading_order.details.driver_id_number }}
                        </th>
                        <th>
                          <strong>Type of Sale:</strong>
                          {{ loading_order.details.type_of_sale }}
                        </th>
                      </tr>
                      <tr>
                        <th>
                          <strong>Truck No:</strong>
                          {{ loading_order.details.truck_no }}
                        </th>
                        <th colspan="2">
                          <strong>Warehouse:</strong>
                          {{ loading_order.warehouse }}
                        </th>
                      </tr> -->
                                    </table>
                                    <br />
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th><strong>ITEM NAME</strong></th>
                                                <th><strong>PRODUCT CODE</strong></th>
                                                <th><strong>Warehouse</strong></th>
                                                <th><strong>QTY</strong></th>
                                                <th><strong>PACK SIZE</strong></th>
                                                <th><strong>Pieces</strong></th>
                                                <th><strong>Cost / Piece</strong></th>
                                                <th><strong>Net / Piece</strong></th>
                                                <th><strong>Tax / Piece</strong></th>
                                                <th><strong>Total Price/ Piece</strong></th>   
                                                <th><strong>Total Tax</strong></th>  
                                                <th><strong>Total Cost(kes)</strong></th>                                              
                                                <th><strong>Margin/Piece (Kes)</strong></th>
                                                <th><strong>Volume Sold</strong></th>
                                                <th><strong>Total Margin (kes)</strong></th>
                                                <th><strong>Total Net Value</strong></th>
                                                <th><strong>Total Sales Value</strong></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="stock_transfer_item in stock_transfer.items"
                                                :key="stock_transfer_item.id">
                                                <td>{{ stock_transfer_item.item_name }}</td>
                                                <td>{{ stock_transfer_item.product_code }}</td>
                                                <td>{{ stock_transfer.warehouse_name }}</td>
                                                <td>{{ stock_transfer_item.qty }}</td>
                                                <td>{{ stock_transfer_item.pack_size }}</td>
                                                <td>{{ stock_transfer_item.pieces }}</td>
                                                <td>{{ stock_transfer_item.unit_cost }}</td>
                                                <td>{{ stock_transfer_item.unit_price }}</td>
                                                <td>{{ parseFloat(stock_transfer_item.tax).toFixed(2) }}</td>
                                                <td>{{ parseFloat(stock_transfer_item.tax +
                                                    stock_transfer_item.unit_price).toFixed(2) }}</td>
                                                <td>{{ parseFloat(stock_transfer_item.tax *
                                                    stock_transfer_item.pieces).toFixed(2) }}</td>
                                                <td>{{ parseFloat(stock_transfer_item.unit_cost *
                                                    stock_transfer_item.pieces).toFixed(2) }}</td>
                                                <td><span>{{ calculateMargin(stock_transfer_item) }}</span></td>
                                                <td><span>{{ calculateVolumeSold(stock_transfer_item) }}</span></td>
                                                <td><span>{{ calculateTotalMargin(stock_transfer_item) }}</span></td>
                                                <td>{{ parseFloat(stock_transfer_item.pieces *
                                                    stock_transfer_item.unit_price).toFixed(2) }}</td>
                                                <td>{{ parseFloat(stock_transfer_item.net +
                                                    stock_transfer_item.tax).toFixed(2) }}</td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <br />

                                    <table class="table table-bordered">
                                        <tr>
                                            <th>
                                                <strong>Delivery Cost:</strong>
                                                <br />
                                                KES {{stock_transfer.delivery_cost }}
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>
                                                <strong>Total Volume Sold:</strong>
                                                <br />
                                                KES {{ thetotalVolumeSold(stock_transfer.items) }}
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>
                                                <strong>Margin Percentage:</strong>
                                                <br />
                                                {{ marginPercentage(stock_transfer.items) }}%
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>
                                                <strong>Total Cost Per Piece:</strong>
                                                <br />
                                                KES {{ totalCostPerPiece(stock_transfer.items) }}
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>
                                                <strong>Total Margin Per Piece:</strong>
                                                <br />
                                                KES {{ totalMarginPerPiece(stock_transfer.items) }}
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>
                                                <strong>Total Net</strong>
                                                <br />
                                                KES {{parseFloat(stock_transfer.total_gross - totalTax(stock_transfer.items)).toFixed(2)}}
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>
                                                <strong>Total Sales:</strong>
                                                <br />
                                                {{ parseFloat(stock_transfer.total_net).toFixed(2) }}
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>
                                                <strong>Net Margin</strong>
                                                <br />
                                                {{ netMargin(stock_transfer.items) }}
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>
                                                <strong>Total Gross Margin</strong>
                                                <br />
                                                {{ totalGrossMargin(stock_transfer.items) }}
                                            </th>
                                        </tr>
                                    </table>

                                    <table class="table table-bordered">
                                        <tr>
                                            <th>
                                                <strong>Prepared By:</strong>
                                                <br />
                                                {{ stock_transfer.user_name }}
                                            </th>
                                            <th>
                                                <strong>Reviewed By:</strong>

                                                <br />
                                                <br />
                                                Lubricants Accountant
                                            </th>
                                            <th>
                                                <strong>Reviewed By:</strong>
                                                <br />
                                                <br />
                                                Chief Accountant
                                            </th>
                                            <th>
                                                <strong>Approved By:</strong>
                                                <br />
                                                <br />
                                                GM
                                            </th>
                                        </tr>
                                    </table>
                                    <br />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import Loading from "vue-loading-overlay";
import "vue-loading-overlay/dist/vue-loading.css";
import VueHtmlToPaper from "vue-html-to-paper";
import { create } from "lodash";

const options = {
    name: "BE_energy",
    specs: ["fullscreen=yes", "titlebar=yes", "scrollbars=yes"],
    styles: [
        "https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css",
        "css/print.css",
    ],
};

Vue.use(VueHtmlToPaper, options);

require("vue-toastr/src/vue-toastr.scss");

export default {
    name: "download-po-form",
    data: () => ({
        can_approve_invoice: false,
        permissions: [],
        // loading_order: {
        //   details: {
        //     order_type: "",
        //     station: "",
        //     id: "",
        //     status: "",
        //     loading_no: "",
        //     comments: "",
        //     truck_no: "",
        //     driver_phone_number: "",
        //     date_of_request: "",
        //     driver_id_number: "",
        //     driver_name: "",
        //     type_of_sale: "",
        //     delivery_type: "",
        //     company_name: "",
        //     acc_number: "",
        //     raised_by: "",
        //   },
        //   products: [],
        //   attachments: [],
        //   approvers: [],
        // },
        stock_transfer: {
            id: "",
            customer_company_name: "",
            warehouse_name: "",
            so_number: "",
            items: [],
            comments: [],
            total_tax: "",
            total_gross: "",
            total_net: "",
            created_at: "",
        },
        isLoading: false,
        fullPage: true,
        loadingOrderId: "",
        warehouseId: "",
        csrf: document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute("content"),
    }),
    mounted() {
        var url_arr = location.href.split("/");

        this.transferId = url_arr[4];
        this.getStockTransferDetails(this.transferId);
        console.log(this.transferId);

        // this.loadingOrderId = url_arr[4];
        // this.warehouseId = url_arr[5];
        // console.log(this.loadingOrderId, this.warehouseId);

        // this.getLoadingOrderDetailsByWarehouse(this.loadingOrderId, this.warehouseId);
    },
    methods: {
        getStockTransferDetails(transfer_id) {
            console.log('Fetching sales order details...');
                let self = this;
                this.isLoading = true;
                axios.get('/getStockTransferDetails/' + transfer_id)
                  .then(response => {
                      self.isLoading = false;
                      self.stock_transfer = response.data;
                      console.log(self.stock_transfer)

                      for (const item of self.stock_transfer.items) {
                          item.margin = self.calculateMargin(item);
                          item.volume = self.calculateVolumeSold(item);
                      }

                      console.log('sales ', self.stock_transfer);
                  })
                  .catch(error => {
                      self.isLoading = false;
                      console.log(error);
                  });
        },

        calculateMargin(item) {
            if (item.unit_price && item.net && item.pack_size && item.unit_cost) {
                // const new_initial_cost = item.initial_cost;
                const margin = (parseFloat(item.unit_price) - parseFloat(item.unit_cost));
                console.log('margineee', margin);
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
            console.log("Pieces:", item.pieces);
            console.log("Qty:", item.qty);

            if (!isNaN(parseFloat(item.unit_price)) && !isNaN(parseFloat(item.unit_cost)) && !isNaN(parseFloat(item.qty)) && !isNaN(parseFloat(item.pieces))) {
                const totalMargin = (parseFloat(item.unit_price) - parseFloat(item.unit_cost)) * parseFloat(item.pieces);
                return totalMargin.toFixed(2);
            } else {
                return "N/A"; // Or any other fallback value to indicate an error
            }
        },

        formatDate(dateTimeString) {
            if (!dateTimeString) return "";
            const dateTime = new Date(dateTimeString);
            if (isNaN(dateTime.getTime())) return "Invalid Date";

            const options = { year: 'numeric', month: 'short', day: 'numeric', hour: 'numeric', minute: 'numeric' };
            return dateTime.toLocaleDateString(undefined, options);
        },

        totalCostPerPiece(item) {
              let totalcostPerPiece= 0;
                // let totalGrossMargin = this.totalGrossMargin(item);
                // let delivery_cost = this.stock_transfer.delivery_cost;
                

                // return (totalGrossMargin - delivery_cost).toFixed(2);
                // ((parseFloat(item.unit_price) - parseFloat(item.unit_cost))*parseFloat(item.pieces)).toFixed(2)
                item.forEach(item => {
                    const unitCost = parseFloat(item.unit_cost).toFixed(2);


                    const costPerPiece = (parseFloat(unitCost));
                    // console.log('netmargin', margin);

                    totalcostPerPiece += costPerPiece;
                });
                return totalcostPerPiece.toFixed(2);
            },

        totalMarginPerPiece(item) {
            let totalmarginPerPiece= 0;
            // let totalGrossMargin = this.totalGrossMargin(item);
            // let delivery_cost = this.stock_transfer.delivery_cost;
            

            // return (totalGrossMargin - delivery_cost).toFixed(2);
            // ((parseFloat(item.unit_price) - parseFloat(item.unit_cost))*parseFloat(item.pieces)).toFixed(2)
            item.forEach(item => {
                // const unitCost = parseFloat(item.unit_cost).toFixed(2);


                const margin = (parseFloat(item.unit_price) - parseFloat(item.unit_cost));

                totalmarginPerPiece += margin;
            });
            return totalmarginPerPiece.toFixed(2);
        },

        totalTax(items){
            let totalTax = 0;
            items.forEach(item => {
            const tax = parseFloat((item.tax* item.pieces));
            totalTax += tax
            })
            return totalTax.toFixed(2);
        },

        thetotalVolumeSold(item) {
            let totalVolumeSold= 0;
            // let totalGrossMargin = this.totalGrossMargin(item);
            // let delivery_cost = this.stock_transfer.delivery_cost;
            

            // return (totalGrossMargin - delivery_cost).toFixed(2);
            // ((parseFloat(item.unit_price) - parseFloat(item.unit_cost))*parseFloat(item.pieces)).toFixed(2)
            item.forEach(item => {
                const volumeSold = (item.qty * item.pack_size)
                // console.log('netmargin', margin);

                totalVolumeSold += volumeSold;
            });
            return totalVolumeSold.toFixed(0);
        },

        marginPercentage(items) {
            const totalGrossMargin = this.totalGrossMargin(items);
            const totalGross = this.stock_transfer.total_gross;

            // Ensure totalGross is not zero to avoid division by zero
            if (totalGross === 0) {
            throw new Error("Total gross amount cannot be zero");
            }

            const percentage = ((totalGrossMargin / totalGross) * 100).toFixed(2);
            console.log(`Total Gross Margin: ${totalGrossMargin}`);
            console.log(`Gross Amount: ${totalGross}`);
            console.log(`Percentage: ${percentage}`);

            return parseFloat(percentage);
        },

        getTotalVolumeSold() {
            let totalVolume = 0;
            this.stock_transfer.items.forEach(item => {
                totalVolume += parseFloat(item.volume);
            });
            return totalVolume.toFixed(0);
        },

        netMargin(item) {
            let netMargin = 0;
            // let totalGrossMargin = this.totalGrossMargin(item);
            // let delivery_cost = this.stock_transfer.delivery_cost;
            

            // return (totalGrossMargin - delivery_cost).toFixed(2);
            ((parseFloat(item.unit_price) - parseFloat(item.unit_cost))*parseFloat(item.pieces)).toFixed(2)
            item.forEach(item => {
                const unitPrice = parseFloat(item.unit_price).toFixed(2);
                const unitCost = parseFloat(item.unit_cost).toFixed(2);
                const pieces = parseInt(item.pieces);
                const qty = parseInt(item.qty);

                console.log(qty, pieces, unitPrice, unitCost);

                const margin = ((parseFloat(unitPrice) - parseFloat(unitCost))*parseFloat(pieces));
                console.log('netmargin', margin);

                netMargin += margin;
            });
            return netMargin.toFixed(2);
        },

        getTotalMargin() {
            let totalMargin = 0;
            this.stock_transfer.items.forEach(item => {
                const itemTotalMargin = parseFloat(this.calculateTotalMargin(item));
                if (!isNaN(itemTotalMargin)) {
                    totalMargin += itemTotalMargin;
                }
            });
            return totalMargin.toFixed(2);
        },

        totalGrossMargin(items) {
                let grossMargin = 0;

                // Calculate total gross margin
                items.forEach(item => {
                    const unitPrice = parseFloat(item.unit_price);
                    const unitCost = parseFloat(item.unit_cost);
                    const pieces = parseInt(item.pieces);

                    console.log(item.qty, item.pack_size, unitPrice, unitCost);

                    const margin = (unitPrice - unitCost) * pieces;
                    console.log(margin);

                    grossMargin += margin;
                });

                return parseFloat(grossMargin.toFixed(2));
            },

        // getLoadingOrderDetailsByWarehouse(loading_order_id, warehouse_id) {
        //   console.log(loading_order_id, warehouse_id);
        //   let self = this;

        //   this.isLoading = true;


        //   axios
        //     .get(
        //       "/getLoadingOrderDetailsByWarehouse/" +
        //       loading_order_id +
        //         "/" +
        //         warehouse_id
        //     )
        //     .then(function (response) {
        //       console.log("Response", response.data);
        //       self.isLoading = false;
        //       self.loading_order = {
        //         details: response.data.details,
        //         products: response.data.products,
        //         attachments: response.data.attachments,
        //         warehouse: response.data.warehouse,
        //         approvers: response.data.approvers
        //       };
        //       console.log(self.loading_order);
        //     })
        //     .catch(function (error) {
        //       self.isLoading = false;
        //       console.log(error);
        //     });
        // },
        // getLoadingOrderDetails(loading_order_id, warehouseId) {
        //   let self = this;

        //   this.isLoading = true;

        //   axios
        //     .get("/getLoadingOrderDetails/" + loading_order_id + "/" + warehouseId)
        //     .then(function (response) {
        //       self.isLoading = false;
        //       self.loading_order = response.data;
        //     })
        //     .catch(function (error) {
        //       self.isLoading = false;
        //       console.log(error);
        //     });
        // },
        printpurchaseOrder() {
            this.$htmlToPaper("purchaseOrderPrint");
        },
    },
    components: {
        Loading,
    },
    watch: {},
    computed: {
        totalMargin() {
            return this.getTotalMargin();
        },
        totalVolumeSold() {
            return this.getTotalVolumeSold();
        }
        // a computed getter
    },
};
</script>