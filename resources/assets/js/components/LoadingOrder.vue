<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

      <div class="row page-titles">
        <div class="col-md-12 align-self-center">
          <h3 class="text-themecolor"><span v-if="loadingOrder.details.order_type == 'loading order'">Loading Order</span>
            <span v-else>Stock Transfer</span>
            <span v-if="loadingOrder.details.status == 'approved'">- {{ loadingOrder.details.loading_no }} </span> <span v-else> - N/A </span> &nbsp;&nbsp;&nbsp;
            <span class="badge badge-warning" v-if="loadingOrder.details.status == 'pending'" > {{ loadingOrder.details.status }}</span>
            <span class="badge badge-primary" v-if="loadingOrder.details.status == 'approved'" >{{ loadingOrder.details.status }}</span>
            <span class="badge badge-danger" v-if="loadingOrder.details.status == 'not approved'" > Rejected </span>
          </h3>
        </div>
      </div>

      <div class="row">
        <div class="col-md-12">
          <div class="card card-body printableArea">
            <div class="row mb-4">
              <div class="col-md-12">
                <div class="table-responsive m-t-40" style="clear: both;">

                  <table class="table color-table muted-table">
                    <thead>
                      <tr style="background-color: #3e59b0;color:#fff;">
                        <th><strong>PRODUCT CODE</strong></th>
                        <th><strong>PRODUCT DESCRIPTION</strong></th>
                        <th><strong>QTY</strong></th>
                        <th><strong>UOM</strong></th>
                        <th><strong>Item in Warehouse</strong></th>
                      </tr>
                    </thead>
                    <tbody>
                        <tr v-for="loadingOrder_item in loadingOrder.products">
                          <td>{{ loadingOrder_item.product_code }}</td>
                          <td>{{ loadingOrder_item.item_name }}</td>
                          <td>{{ loadingOrder_item.quantity_requested }}</td>
                          <td>{{ loadingOrder_item.uom }}</td>
                          <td> {{ loadingOrder_item.name }}</td>
                        </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

              <div class="row">
                <div class="col-md-4">
                  <table class="table">
                    <tr>
                      <td style="color:#000;"><h5 style="font-weight: 700;">Prepared By:</h5>
                      </td>
                      <td>{{ loadingOrder.details.raised_by  }}</td>
                    </tr>
                    <!-- <tr v-if="loadingOrder.details.order_type == 'loading order'">
                      <td style="color:#000;"><h5 style="font-weight: 700;">
                        Sales Order Warehouse:</h5>
                      </td>
                      <td>
                        {{ loadingOrder.details.warehouse  }}
                      </td>
                    </tr> -->
                    <tr v-if="loadingOrder.details.order_type == 'loading order'">
                      <td style="color:#000;"><h5 style="font-weight: 700;">
                        Customer Name:</h5>
                      </td>
                      <td>
                        {{ loadingOrder.details.company_name  }}
                      </td>
                    </tr>
                    <tr v-if="loadingOrder.details.order_type == 'stock transfer'">
                      <td style="color:#000;">
                        <h5 style="font-weight: 700;">
                        Station Name:</h5>
                      </td>
                      <td>
                        {{ loadingOrder.details.station }}
                      </td>
                    </tr>
                    <tr v-if="loadingOrder.details.order_type == 'loading order'">
                      <td style="color:#000;"><h5 style="font-weight: 700;">Customer Account:</h5>

                      </td>
                      <td>
                        {{ loadingOrder.details.acc_number }}
                      </td>
                    </tr>
                    <tr>
                      <td style="color:#000;"><h5 style="font-weight: 700;">Type of Sale:</h5>

                      </td>
                      <td>
                        {{ loadingOrder.details.type_of_sale  }}
                      </td>
                    </tr>
                    <tr>
                      <td style="color:#000;"><h5 style="font-weight: 700;">LPO No.:</h5>

                      </td>
                      <td>
                        {{ loadingOrder.details.lpo_no  }}
                      </td>
                    </tr>
                    <tr>
                      <td style="color:#000;"><h5 style="font-weight: 700;">Delivery Type:</h5>

                      </td>
                      <td>
                        {{ loadingOrder.details.delivery_type  }}
                      </td>
                    </tr>
                    <!-- <tr>
                      <td style="color:#000;"><h5 style="font-weight: 700;">Payment Method:</h5>

                      </td>
                      <td>
                        {{ loadingOrder.details.payment_method  }}
                      </td>
                    </tr> -->
                    <tr>
                      <td style="color:#000;"><h5 style="font-weight: 700;">Driver Name:</h5>

                      </td>
                      <td>
                        {{ loadingOrder.details.driver_name  }}
                      </td>
                    </tr>
                    <tr>
                      <td style="color:#000;"><h5 style="font-weight: 700;">Driver Phone Number:</h5>

                      </td>
                      <td>
                        {{ loadingOrder.details.driver_phone_number  }}
                      </td>
                    </tr>
                    <tr>
                      <td style="color:#000;"><h5 style="font-weight: 700;">Driver ID Number:</h5>

                      </td>
                      <td>
                        {{ loadingOrder.details.driver_id_number  }}
                      </td>
                    </tr>
                    <tr>
                      <td style="color:#000;"><h5 style="font-weight: 700;">Truck No:</h5>

                      </td>
                      <td>
                        {{ loadingOrder.details.truck_no  }}
                      </td>
                    </tr>

                    <tr>
                      <td style="color:#000;"><h5 style="font-weight: 700;">Date Submitted:</h5>

                      </td>
                      <td>
                        {{  loadingOrder.details.date_of_request }}
                      </td>

                    </tr>
                    <tr>
                      <td style="color:#000;" ><h5 style="font-weight: 700;">Notes: </h5>

                      </td>
                      <td>
                        {{ loadingOrder.details.comments }}
                      </td>
                    </tr>

                  </table>

                  <div>
                    <ul style="list-style-type:none;">

                    </ul>
                  </div>

                </div>
                <div class="col-md-4">
                  <div class="list-group">
                    <div href="javascript:void(0)" class="list-group-item active">Approvers
                    </div>

                    <li v-for="approver in loadingOrder.approvers"  class="list-group-item"    >   <b>{{ approver.name }} </b>
                      <span class="pull-right" v-if="approver.approval_status == 'approved'" ><i style="color: green; font-size:24px;" class="fa fa-check-circle"></i></span>
                      <span class="pull-right" v-else-if="approver.approval_status == 'rejected'"><i  style="color: red; font-size:24px;" class="fa fa-times-circle"></i></span>
                      <span class="pull-right" v-else><i  style="font-size:24px;" class="fa fa-question"></i></span>
                    </li>

                  </div>

                  <br/>

                  <button style="border-radius:0px;color:#fff;" @click="openApproveModal" class="btn btn-success  btn-block" v-if="loadingOrder.details.status == 'pending'" type="button"> APPROVE </button>



                  <button style="border-radius:0px;color:#fff;" @click="openRejectModal" class="btn btn-danger btn-block" v-if="loadingOrder.details.status == 'pending'"  type="button">  REJECT </button>


                  <div>
                    <br/>
                    <h4>Other actions</h4>
                    <hr style="width: 100%;"/>
                  </div>
                  <div >
                    <!-- <a  style="color:blue;cursor: pointer;font-weight: 700;"    :href="'/previewLoadingOrder/' + loadingOrder.details.id + '/' + loadingOrder.details.warehouse_id">Preview Loading Order </a> <br/> -->
                    <!-- <a  style="color:blue;cursor: pointer;font-weight: 700;"    :href="'/previewLoadingOrder/' + loadingOrder.details.id + '/' + loadingOrder.details.warehouse_id">Preview Loading Order </a> <br/> -->
                    <!-- <a  @click="getSalesOrderDetails(loadingOrder.details.so_id)" style="text-decoration: underline;font-weight: bolder;color:blue;cursor: pointer;" > View Sales Order </a> -->
                    <div v-if="loadingOrder.details.order_type === 'loading order'">
                      <a @click="getSalesOrderDetails(loadingOrder.details.so_id)" style="text-decoration: underline; font-weight: bolder; color: blue; cursor: pointer;">
                        View Sales Order
                      </a>
                    </div>

                  </div>


                </div>
                <div class="col-md-4">
                  <div class="list-group">
                    <div href="javascript:void(0)" class="list-group-item active">Attachments
                    </div>

                    <li class="list-group-item"  style="margin-bottom: 20px;" v-for="attachment in loadingOrder.attachments"><a style="font-weight:bold;font-size:1em;text-decoration: underline;" target="_blank" :href="attachment.file_url">{{ attachment.file_name }}</a> <span class="pull-right"> </span> </li>

                  </div>
                </div>
              </div>
            </div>
        </div>
      </div>

      <sweet-modal ref="salesOrderView"  title="Sales Order" width="70%" >
          <sales-order-view :sales_order="sales_order_prop"></sales-order-view>
      </sweet-modal>

      <sweet-modal ref="approveLoadingOrder" icon="warning">
        Please confirm loading order approval ?

        <hr/>
        <div class="row">
          <div class="col-md-12">
            <div style="text-align: center;">
              <button @click="approveLoadingOrder()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
            </div>
          </div>
        </div>
      </sweet-modal>

      <sweet-modal ref="rejectLoadingOrder" icon="warning">
        Reject this loading order ?

        <hr/>
        <div class="row">
          <div class="col-md-12">
            <div style="text-align: center;">
              <button @click="rejectLoadingOrder()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
            </div>
          </div>
        </div>
      </sweet-modal>

    </div>
</template>

<script>

    import Loading from 'vue-loading-overlay';
    import SalesOrderView from "./SalesOrderView.vue";
    import 'vue-loading-overlay/dist/vue-loading.css';
    import VueHtmlToPaper from "vue-html-to-paper";
    import {SweetModal} from 'sweet-modal-vue';

    // ...
    const options = {
        name: "BE_energy",

        specs: ["fullscreen=yes", "titlebar=yes", "scrollbars=yes"],
        styles: [
            "https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css",
            "css/print.css"
        ]
    };

    Vue.use(VueHtmlToPaper, options);

    require('vue-toastr/src/vue-toastr.scss');



    export default {
        name: 'download-po-form',
        data: () => ({
            can_approve_invoice:false,
            permissions:[],
            loadingOrder:"",
            isLoading: false,
            fullPage: true,
            sales_order_prop:{},

            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
          /*var url_arr = location.href.split("/");

            this.getLoadingOrderDetails(url_arr[4], url_arr[5]);*/

        },
        methods:{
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
             getSalesOrderDetails(so_id) {
                let self = this;

                console.log('so_id: ', so_id);

                this.isLoading = true;

                axios.get('/getSalesOrderDetails/' + so_id)
                    .then(function(response) {
                        self.isLoading = false;
                        self.sales_order_prop = response.data;

                        for (const item of self.sales_order_prop.items) {
                            item.margin = self.calculateMargin(item);
                            item.volume = self.calculateVolumeSold(item);
                        }

                        self.$refs.salesOrderView.open();
                    })
                    .catch(function(error) {
                        self.isLoading = false;
                        console.error('Error fetching sales order details:', error);
                    });
                },

            getLoadingOrderDetails(){
              let self = this;

              this.isLoading = true;

              axios.get('/getLoadingOrderDetails/'+this.loadingOrder_id+"/"+this.warehouse_id)
                  .then(
                      function(response){

                        self.isLoading = false
                        self.loadingOrder = response.data;

                      }
                  )
                  .catch(
                      function(error){
                        self.isLoading = false
                        console.log(error);
                      });
            },
            printpurchaseOrder(){
                this.$htmlToPaper("purchaseOrderPrint");
            },
            openRejectModal(){
              this.$refs.rejectLoadingOrder.open();
            },
            openApproveModal(){
              this.$refs.approveLoadingOrder.open();
            },
            rejectLoadingOrder(){
              this.$refs.rejectLoadingOrder.close();

              let self = this;

              this.isLoading = true;

              axios.post('/rejectLoadingOrder', {loadingId: this.loadingOrder.details.id})
                  .then(
                      function(response){

                        self.isLoading = false;

                        if(response.data.status_code == 200){
                          self.$toastr.s("Loading order rejected");
                          self.getLoadingOrderDetails(self.loadingOrder.details.id);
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
            approveLoadingOrder(){
              this.$refs.approveLoadingOrder.close();

              let self = this;

              this.isLoading = true;

              axios.post('/approveLoadingOrder', {loadingId: this.loadingOrder.details.id})
                  .then(
                      function(response){

                        self.isLoading = false;

                        if(response.data.status_code == 200){
                          self.$toastr.s("Loading order approved");
                          self.getLoadingOrderDetails(self.loadingOrder.details.id);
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
            }
        },
        components: {
            Loading,
            SweetModal,
            SalesOrderView,

        },
        watch:{



        },
        computed: {
            // a computed getter
            salesOrderTitle() {
                if (this.sales_order_prop && this.sales_order_prop.id) {
                    return `Sales Order - ${this.sales_order_prop.id}`;
                } else {
                    return "Sales Order";
                }
            },


        },
        props:{
          loadingOrder:{
            type:Object,
            required: true
          }
        }
    }
</script>
