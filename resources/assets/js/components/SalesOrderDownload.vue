<template>
  <div>
    <loading
      :active.sync="isLoading"
      :can-cancel="false"
      :is-full-page="fullPage"
    ></loading>

    <div class="row page-titles" >
      <div class="col-md-5 align-self-center">
        <h3 class="text-themecolor">Sales order preview</h3>
      </div>
      <div class="col-md-7">
        <button
          style="margin-bottom: 10px"
          class="btn btn-danger float-right"
          type="button"
          @click="printpurchaseOrder"
        >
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
                      <p
                        style="margin-bottom: 5px !important"
                        class="float-right"
                      >
                        <strong>Africa-Re Centre, 4th Floor</strong>
                      </p>
                    </div>
                    <div style="clear: both">
                      <p
                        style="margin-bottom: 5px !important"
                        class="float-right"
                      >
                        <strong>Hospital Road, Upper Hill</strong>
                      </p>
                    </div>
                    <div style="clear: both">
                      <p
                        style="margin-bottom: 5px !important"
                        class="float-right"
                      >
                        <strong>P.O.Box 19095, 00501</strong>
                      </p>
                    </div>
                    <div style="clear: both">
                      <p
                        style="margin-bottom: 5px !important"
                        class="float-right"
                      >
                        <strong>Nairobi, Kenya</strong>
                      </p>
                    </div>
                    <div style="clear: both">
                      <p
                        style="margin-bottom: 5px !important"
                        class="float-right"
                      >
                        <strong>Tel: +254 20 273 0003/8/9</strong>
                      </p>
                    </div>
                    <div style="clear: both">
                      <p
                        style="margin-bottom: 5px !important"
                        class="float-right"
                      >
                        <strong>Fax: +254 20 273 8555</strong>
                      </p>
                    </div>
                    <div style="clear: both">
                      <p
                        style="margin-bottom: 5px !important"
                        class="float-right"
                      >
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
                <div class="row" >
                  <div class="col-md-12 text-center">
                    <h1>Sales Order</h1>
                  </div>
                </div>

                <div class="header">
                  <table class="table table-bordered">
                    <tr>
                      <th>
                        <strong>Sales Order No:</strong>
                        {{ salesOrder.so_number }}
                      </th>
                      <th>
                        <strong>Sales Order Date:</strong>
                        {{ salesOrder.created_at }}
                      </th>
                      <th>
                        <strong>Delivery Type:</strong>
                        Sales Order
                      </th>
                    </tr>
                  </table>
                  <br />
                  <table class="table table-bordered">
                    <tr>
                      <th>
                        <span
                          ><strong>Customer :</strong>
                          {{ salesOrder.customer_company_name }}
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
                        <th><strong>PRODUCT CODE</strong></th>
                        <th><strong>PRODUCT DESCRIPTION</strong></th>
                        <th><strong>QTY</strong></th>
                        <th><strong>PACK SIZE</strong></th>
                        <th><strong>Margin/LTR (Kes)</strong></th>
                        <th><strong>Volume Sold</strong></th>
                        <th><strong>Total Margin (kes)</strong></th>
                        <th><strong>Total Net Value</strong></th>
                        <th><strong>Total Tax</strong></th>
                        <th><strong>Total Sales Value</strong></th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr
                        v-for="sales_order_item in salesOrder.items"
                        :key="sales_order_item.id"
                      >
                        <td>{{ sales_order_item.product_code }}</td>
                        <td>{{ sales_order_item.item_name }}</td>
                        <td>{{ sales_order_item.qty }}</td>
                        <td>{{ sales_order_item.pack_size }}</td>
                        <td><span>{{ calculateMargin(sales_order_item) }}</span></td>
                        <td><span>{{ calculateVolumeSold(sales_order_item) }}</span></td>
                        <td><span>{{ calculateTotalMargin(sales_order_item) }}</span></td>
                        <td>{{ parseFloat(sales_order_item.gross).toFixed(2) }}</td>
                        <td>{{ parseFloat(sales_order_item.tax).toFixed(2) }}</td>
                        <td>{{ parseFloat(sales_order_item.net).toFixed(2) }}</td>
                      </tr>
                    </tbody>
                  </table>

                  <br />

                <table class="table table-bordered">
                    <tr>
                      <th>
                        <strong>Total Gross</strong>
                        <br />
                        KES {{ salesOrder.total_gross}}
                      </th>
                    </tr>
                    <tr>
                      <th>
                        <strong>Total Tax</strong>
                        <br />
                        KES {{ salesOrder.total_tax}}
                      </th>
                    </tr>
                    <tr>
                      <th>
                        <strong>Total Net</strong>
                        <br />
                        KES {{ salesOrder.total_net}}
                      </th>
                    </tr>
                    <tr>
                      <th>
                        <strong>Margin Percentage</strong>
                        <br />
                        {{ marginPercentage(salesOrder.items) }}%
                      </th>
                    </tr>
                    <tr>
                      <th>
                        <strong>Net Margin</strong>
                        <br />
                        {{ netMargin(salesOrder.items) }}
                      </th>
                    </tr>
                    <tr>
                      <th>
                        <strong>Total Gross Margin</strong>
                        <br />
                        {{ totalGrossMargin(salesOrder.items) }}
                      </th>
                    </tr>
                  </table>

                  <table class="table table-bordered">
                    <tr>
                      <th>
                        <strong>Prepared By:</strong>
                        <br />
                        {{ salesOrder.user_name}}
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
    salesOrder:{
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

    this.salesOrderId = url_arr[4];
    this.getSalesOrderDetails(this.salesOrderId);
    console.log(this.salesOrderId);

    // this.loadingOrderId = url_arr[4];
    // this.warehouseId = url_arr[5];
    // console.log(this.loadingOrderId, this.warehouseId);

    // this.getLoadingOrderDetailsByWarehouse(this.loadingOrderId, this.warehouseId);
  },
  methods: {
    marginPercentage(item) {
          let grossAmount = this.salesOrder.total_gross;
          let totalGross = this.totalGrossMargin(item);
          
          if (grossAmount !== 0) {
              return ((totalGross / grossAmount) * 100).toFixed(2);
          } else {
              return 0;
          }
      },

      netMargin(item) {
                let totalGrossMargin = this.totalGrossMargin(item);
                let delivery_cost = this.salesOrder.delivery_cost;
                console.log("Delivery Cost:", delivery_cost);
                console.log("Total Gross Margin:", totalGrossMargin);
                

                return (totalGrossMargin - delivery_cost).toFixed(2);
            },
      totalGrossMargin(item) {
          let grossMargin = 0;

          // Calculate total gross margin
          item.forEach(item => {
              const unitPrice = parseFloat(item.unit_price).toFixed(2);
              const unitCost = parseFloat(item.unit_cost).toFixed(2);
              const packSize = parseInt(item.pack_size);
              const qty = parseInt(item.qty);

              console.log(qty, packSize, unitPrice, unitCost);

              const margin = ((unitPrice - unitCost) / packSize) * (packSize * qty);
              console.log(margin);

              grossMargin += margin;
          });

          return grossMargin;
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
    calculateVolumeSold(item) {
                return isNaN(item.qty * item.pack_size) ? 0 : (item.qty * item.pack_size).toFixed(0);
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

    getSalesOrderDetails(sales_order_id) {
      let self = this;

      this.isLoading = true;

      axios
        .get("/getSalesOrderDetails/" + sales_order_id)
        .then(function (response) {
          self.isLoading = false;
          self.salesOrder = {
            id: response.data.id,
            delivery_cost: response.data.delivery_cost,
            customer_company_name: response.data.customer_company_name,
            warehouse_name: response.data.warehouse_name,
            so_number: response.data.so_number,
            items: response.data.items,
            comments: response.data.comments,
            total_tax: response.data.total_tax,
            total_gross: response.data.total_gross,
            total_net: response.data.total_net,
            created_at: new Date(response.data.created_at).toLocaleString(),
            user_name: response.data.user_name,
          };

          for (const item in self.salesOrder.items) {
            self.salesOrder.items[item].margin = self.calculateMargin(self.salesOrder.items[item]);
            self.salesOrder.items[item].volume = self.calculateVolumeSold(self.salesOrder.items[item]);
          }

          console.log(self.salesOrder);
        })
        .catch(function (error) {
          self.isLoading = false;
          console.log(error);
        });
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
    // a computed getter
  },
};
</script>
