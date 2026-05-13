<template>
  <div>
    <loading
      :active.sync="isLoading"
      :can-cancel="false"
      :is-full-page="fullPage"
    ></loading>

    <div class="row page-titles">
      <div class="col-md-5 align-self-center">
        <h3 class="text-themecolor">Delivery Note</h3>
      </div>
      <div class="col-md-7">
        <button
          style="margin-bottom: 10px"
          class="btn btn-danger float-right"
          type="button"
          @click="printpurchaseOrder"
        >
          Download Delivery Note
        </button>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-12 col-md-12">
        <div class="card">
          <div class="card-body">
            <div class="table-responsive">
              <div id="purchaseOrderPrint">
                <div
                  class="row"
                  v-if="
                    loading_order.company_details &&
                    loading_order.company_details.company_name === 'BE Energy'
                  "
                >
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
                <div
                  class="row"
                  v-if="
                    loading_order.company_details &&
                    loading_order.company_details.company_name !== 'BE Energy'
                  "
                >
                  <div class="col-md-6">
                    <div class="header-logo">
                      <img
                        style="max-width: 400px"
                        :src="loading_order.company_details.company_logo"
                      />
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div style="clear: both">
                      <p
                        style="margin-bottom: 5px !important"
                        class="float-right"
                      >
                        <strong>{{
                          loading_order.company_details.company_name
                        }}</strong>
                      </p>
                    </div>
                    <div style="clear: both">
                      <p
                        style="margin-bottom: 5px !important"
                        class="float-right"
                      >
                        <strong
                          >Tel:
                          {{
                            loading_order.company_details.phone_number
                          }}</strong
                        >
                      </p>
                    </div>
                    <div style="clear: both">
                      <p
                        style="margin-bottom: 5px !important"
                        class="float-right"
                      >
                        <strong
                          >Email:
                          {{
                            loading_order.company_details.email_address
                          }}</strong
                        >
                      </p>
                    </div>
                  </div>
                </div>

                <br />
                <br />

                <div class="row">
                  <div class="col-md-12 text-center">
                    <h1>Delivery Note</h1>
                  </div>
                </div>

                <div class="header">
                  <table class="table table-bordered">
                    <tr>
                      <th>
                          <strong>Loading Order No.:</strong>
                          {{ loading_order.details.loading_no }}
                        </th>
                        <th>
                          <strong>LO No:</strong>
                          {{ loading_order.details.lpo_no }}
                        </th>
                      <th>
                        <strong>LO Date:</strong>
                        {{ loading_order.details.date_of_request }}
                      </th>
                      <th>
                        <strong>Delivery Type:</strong>
                        {{ loading_order.details.delivery_type }}
                      </th>
                    </tr>
                  </table>
                  <br />
                  <table class="table table-bordered">
                    <tr
                      v-if="loading_order.details.order_type == 'loading order'"
                    >
                      <th>
                        <strong>Customer :</strong>
                        {{ loading_order.details.company_name }}
                      </th>
                      <th>
                        <strong>Customer Acc:</strong>
                        {{ loading_order.details.acc_number }}
                      </th>
                      <th>
                        <strong>Customer Phone Number. :</strong>
                        {{ loading_order.details.phone_number }}
                      </th>
                      <th>
                        <strong>LO No. :</strong>
                        {{ loading_order.details.loading_no }}
                      </th>
                    </tr>
                    <tr v-else>
                      <td colspan="4">
                        <strong>Station :</strong>
                        {{ loading_order.details.station }}
                      </td>
                    </tr>

                    <tr>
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
                      <th>
                        <strong>Warehouse:</strong>
                        {{ loading_order.warehouse }}
                      </th>
                      <!--                                      <th colspan="2">
                                        <strong>Nature or Class Of Goods:</strong> {{ loading_order.details.loading_no }}
                                      </th>-->
                      <th colspan="2">
                        <strong>Delivery Location:</strong>
                        {{ loading_order.details.delivery_site }}
                      </th>

                    </tr>
                    <tr>
                      <th colspan="4">
                        <strong>Comments:</strong>
                        {{ loading_order.details.comments }}
                      </th>
                    </tr>
                  </table>

                  <br />

                  <table class="table table-bordered">
                    <thead>
                      <tr>
                        <th><strong>PRODUCT CODE</strong></th>
                        <th><strong>PRODUCT DESCRIPTION</strong></th>
                        <th><strong>QTY</strong></th>
                        <th><strong>UOM</strong></th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr
                        v-for="loading_order_item in loading_order.products"
                        :key="loading_order_item"
                      >
                        <td>{{ loading_order_item.product_code }}</td>
                        <td>{{ loading_order_item.item_name }}</td>
                        <td>{{ loading_order_item.quantity_requested }}</td>
                        <td>{{ loading_order_item.uom }}</td>
                      </tr>
                    </tbody>
                  </table>

                  <br />

                  <table class="table table-bordered">
                    <tr>
                      <th>
                        <strong>Delivered By Driver:</strong> <br />
                        <span>
                          Name of Driver:
                          {{ loading_order.details.driver_name }}
                        </span>
                        <br /><br />
                        <span>
                          Id Number:
                          {{ loading_order.details.driver_id_number }} </span
                        ><br /><br />
                        <span>
                          Mobile Numberr:
                          {{ loading_order.details.driver_phone_number }}
                        </span>
                      </th>
                      <th>
                        <strong>Received By Customer / Customer's Agent:</strong
                        ><br />
                        <span> Name: </span> <br /><br />
                        <span> Date: </span> <br /><br />
                        <span> Signature: </span><br /><br />
                        <span> Stamp: </span>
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

// ...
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
    loading_order: {
      details: {
        id: "",
        status: "",
        loading_no: "",
        comments: "",
        truck_no: "",
        driver_phone_number: "",
        driver_id_number: "",
        driver_name: "",
        type_of_sale: "",
        delivery_type: "",
        company_name: "",
        acc_number: "",
        raised_by: "",
        delivery_site:"",
      },
      products: [],
      attachments: [],
      approvers: [],
      company_details: []
    },
    isLoading: false,
    fullPage: true,
    loadingOrderId: "",
    csrf: document
      .querySelector('meta[name="csrf-token"]')
      .getAttribute("content"),
  }),
  // mounted() {
  //   var url_arr = location.href.split("/");

  //   this.loadingOrderId = url_arr[4];

  //   this.getLoadingOrderDetails(url_arr[4], url_arr[5]);
  // },
    mounted() {
      var url_arr = location.href.split("/");
  
      this.loadingOrderId = url_arr[4];
      this.warehouseId = url_arr[5];
      console.log(this.loadingOrderId, this.warehouseId);
  
      this.getLoadingOrderDetailsByWarehouse(this.loadingOrderId, this.warehouseId);
    },
  methods: {
    getLoadingOrderDetailsByWarehouse(loading_order_id, warehouse_id) {
        console.log(loading_order_id, warehouse_id);
        let self = this;
  
        this.isLoading = true;
        
  
        axios
          .get(
            "/getLoadingOrderDetailsByWarehouse/" +
            loading_order_id +
              "/" +
              warehouse_id
          )
          .then(function (response) {
            console.log("Response", response.data);
            self.isLoading = false;
            self.loading_order = {
              details: response.data.details,
              products: response.data.products,
              attachments: response.data.attachments,
              warehouse: response.data.warehouse,
              approvers: response.data.approvers,
              company_details: response.data.company_details,
              comments: response.data.comments,
              delivery_site: response.data.delivery_site,
            };
            console.log(self.loading_order);
          })
          .catch(function (error) {
            self.isLoading = false;
            console.log(error);
          });
      },
    // getLoadingOrderDetails(loading_order_id, warehouse_id) {
    //   let self = this;

    //   this.isLoading = true;

    //   axios
    //     .get("/getLoadingOrderDetails/" + loading_order_id + "/" + warehouse_id)
    //     .then(function (response) {
    //       console.log("response.data");
    //       console.log(JSON.parse(JSON.stringify(response.data)));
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
      /*let self = this;

              this.isLoading = true;


              axios.post('/downloadDeliveryNote',{id: this.loadingOrderId})
                  .then(
                      function(response){

                        self.isLoading = false

                        if(response.data.status_code == 200){
                          self.$htmlToPaper("purchaseOrderPrint");
                        }
                        else {
                          self.$toastr.e(response.data.message);
                        }

                      }
                  )
                  .catch(
                      function(error){
                        self.isLoading = false
                        console.log(error);
                      });*/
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
