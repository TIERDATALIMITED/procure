  <template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

      <div class="row page-titles">
        <div class="col-md-12 align-self-center">
          <h3 class="text-themecolor"> Sales Order - {{ sales_order.so_number }}
            <span v-if="sales_order.status == 'approved'">-</span> <span v-else> - N/A </span> &nbsp;&nbsp;&nbsp;
            <span class="badge badge-warning" v-if="sales_order.status == 'pending'" > {{ sales_order.status }}</span>
            <span class="badge badge-primary" v-if="sales_order.status == 'approved'" >{{ sales_order.status }}</span>
            <span class="badge badge-danger" v-if="sales_order.status == 'not approved'" > Rejected </span>
          </h3>
        </div>
      </div>

      <div class="row">
        <div class="col-md-12">
          <div class="card card-body printableArea">
            <div class="row mb-4">
              <div class="col-md-12">
                <div class="table-responsive m-t-40" style="clear: both;">

                  <table class="table  muted-table">
                    <thead>
                      <tr style="background-color: #3e59b0;color:#fff;">
                        <th><strong>ITEM NAME</strong></th>
                        <th><strong>PRODUCT CODE</strong></th>
                        <th><strong>QTY</strong></th>
                        <th><strong>PACK SIZE</strong></th>
                        <th><strong>Warehouse</strong></th>
                        <th><strong>Margin/LTR (Kes)</strong></th>
                        <th><strong>Volume Sold</strong></th>
                        <th><strong>Total Margin (kes)</strong></th>
                        <th><strong>Total Net Value</strong></th>
                        <th><strong>Total Tax</strong></th>
                        <th><strong>Total Sales Value</strong></th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="item in sales_order.items" :key="item.id">
                          <td>{{ item.item_name }}</td>
                          <td>{{ item.product_code }}</td>
                          <td>{{ item.qty }}</td>
                          <td>{{ item.pack_size }}</td>
                          <td>{{ sales_order.warehouse_name }}</td>
                          <td><span>{{ calculateMargin(item) }}</span></td>
                          <td><span>{{ calculateVolumeSold(item) }}</span></td>
                          <td><span>{{ calculateTotalMargin(item) }}</span></td>
                          <td>{{ parseFloat(item.gross).toFixed(2) }}</td>
                          <td>{{ parseFloat(item.tax).toFixed(2) }}</td>
                          <td>{{ parseFloat(item.net).toFixed(2) }}</td>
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
                      <td>{{ sales_order.user_name  }}</td>
                    </tr>
                    <tr>
                      <td style="color:#000;"><h5 style="font-weight: 700;">
                        Customer Name:</h5>
                      </td>
                      <td>
                        {{ sales_order.customer_company_name  }}
                      </td>
                    </tr>
                    <!-- <tr v-if="sales_order.order_type == 'stock transfer'">
                      <td style="color:#000;">
                        <h5 style="font-weight: 700;">
                        Station Name:</h5>
                      </td>
                      <td>
                        {{ sales_order.station }}
                      </td>
                    </tr>
                    <tr v-if="sales_order.order_type == 'loading order'">
                      <td style="color:#000;"><h5 style="font-weight: 700;">Customer Account:</h5>

                      </td>
                      <td>
                        {{ sales_order.acc_number }}
                      </td>
                    </tr>
                    <tr>
                      <td style="color:#000;"><h5 style="font-weight: 700;">Type of Sale:</h5>

                      </td>
                      <td>
                        {{ sales_order.type_of_sale  }}
                      </td>
                    </tr>
                    <tr>
                      <td style="color:#000;"><h5 style="font-weight: 700;">Delivery Type:</h5>

                      </td>
                      <td>
                        {{ sales_order.delivery_type  }}
                      </td>
                    </tr>
                    <tr>
                      <td style="color:#000;"><h5 style="font-weight: 700;">Driver Name:</h5>

                      </td>
                      <td>
                        {{ sales_order.driver_name  }}
                      </td>
                    </tr>
                    <tr>
                      <td style="color:#000;"><h5 style="font-weight: 700;">Driver Phone Number:</h5>

                      </td>
                      <td>
                        {{ sales_order.driver_phone_number  }}
                      </td>
                    </tr>
                    <tr>
                      <td style="color:#000;"><h5 style="font-weight: 700;">Driver ID Number:</h5>

                      </td>
                      <td>
                        {{ sales_order.driver_id_number  }}
                      </td>
                    </tr>
                    <tr>
                      <td style="color:#000;"><h5 style="font-weight: 700;">Truck No:</h5>

                      </td>
                      <td>
                        {{ sales_order.truck_no  }}
                      </td>
                    </tr> -->
                    <tr>
                      <td style="color:#000;"><h5 style="font-weight: 700;">Delivery Cost:</h5>

                      </td>
                      <td>
                        {{sales_order.delivery_cost }}
                      </td>

                    </tr>
                    <tr>
                      <td style="color:#000;"><h5 style="font-weight: 700;">Payment Method:</h5>

                      </td>
                      <td>
                        {{sales_order.payment_method }}
                      </td>

                    </tr>
                    <tr>
                      <td>
                        <b>KEBS 0.2% applied:</b>
                      </td>
                      <td v-if="sales_order.kebs_checked==1">
                        <b>Yes</b>
                      </td>
                      <td v-else>
                        <b>No</b>
                      </td>
                    </tr>
                    <tr>
                      <td v-if="sales_order.items">
                        <b>Margin Percentage:</b>
                      </td>
                      <td v-if="sales_order.items">
                        <b>{{ marginPercentage(sales_order.items) }}%</b>
                      </td>
                    </tr>
                    <tr>
                      <td v-if="sales_order.items">
                        <b>Net Margin:</b>
                      </td>
                      <td v-if="sales_order.items">
                          <b>{{ netMargin(sales_order.items) }}</b>
                      </td>
                    </tr>
                    <tr>
                      <td v-if="sales_order.items">
                        <b>Total Gross Margin:</b>
                      </td>
                      <td v-if="sales_order.items">
                          <b>{{ totalGrossMargin(sales_order.items) }}</b>
                      </td>
                    </tr>                          

                    <tr>
                      <td style="color:#000;"><h5 style="font-weight: 700;">Gross Total:</h5>

                      </td>
                      <td>
                        {{sales_order.total_gross }}
                      </td>

                    </tr>
                    <tr>
                      <td style="color:#000;"><h5 style="font-weight: 700;">Total Tax:</h5>

                      </td>
                      <td>
                        {{ parseFloat(sales_order.total_tax).toFixed(2) }}
                      </td>

                    </tr>
                    <tr>
                      <td style="color:#000;"><h5 style="font-weight: 700;">Net Total:</h5>

                      </td>
                      <td>
                        {{ parseFloat(sales_order.total_net).toFixed(2) }}
                      </td>

                    </tr>
                    <tr>
                      <td style="color:#000;"><h5 style="font-weight: 700;">Date Submitted:</h5>

                      </td>
                      <td>
                        {{ formatDate(sales_order.created_at) }}
                      </td>

                    </tr>
                    <tr>
                      <td style="color:#000;" ><h5 style="font-weight: 700;">Notes: </h5>

                      </td>
                      <td>
                        <!-- {{ sales_order.created_at }}
                        {{ formatDate(sales_order.created_at) }} -->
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
                          <div class="list-group-item active">Approvers</div>
                          <li v-for="approver in sales_order.approvers" class="list-group-item">
                              <b>{{ approver.approver.approver_name }}</b>
                              <span class="pull-right" v-if="approver.approver.approval_status == 'approved'">
                                  <i style="color: green; font-size:24px;" class="fa fa-check-circle"></i>
                              </span>
                              <span class="pull-right" v-else-if="approver.approver.approval_status == 'rejected'">
                                  <i style="color: red; font-size:24px;" class="fa fa-times-circle"></i>
                              </span>
                              <span class="pull-right" v-else>
                                  <i style="font-size:24px;" class="fa fa-question"></i>
                              </span>
                              <ul v-if="approver.alternate_approver" class="list-group">
                                  <li class="list-group-item list-group-item-secondary">
                                      <small>Alternate: {{ approver.alternate_approver.name }}</small>
                                  </li>
                              </ul>
                          </li>
                      </div>

                      <br/>

                      <button style="border-radius:0px;color:#fff;" @click="openApproveModal" class="btn btn-success btn-block" v-if="sales_order.status == 'pending'" type="button"> APPROVE </button>

                      <button style="border-radius:0px;color:#fff;" @click="openRejectModal" class="btn btn-danger btn-block" v-if="sales_order.status == 'pending'" type="button"> REJECT </button>
                  </div>

                  <div class="col-md-4">
                      <ul class="nav nav-tabs customtab" role="tablist">
                          <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#comments" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Comments</span></a> </li>
                          <!-- <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#payments" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Payments </span></a> </li> -->
                      </ul>
                      <div class="tab-content">
                          <div class="tab-pane active" id="comments" role="tabpanel">
                              <div class="p-20">
                                  <div class="chat-right-aside" style="background-color: #EDF1F4;width: 100%;border: 2px solid #d0dae2;">
                                      <div class="chat-rbox" style="width: 100%;">
                                          <ul class="chat-list" style="width: 100%;">
                                              <li v-for="so_comment in sales_order.comments" style="width: 100%;">
                                                  <div class="chat-content" style="width: 100%;">
                                                      <div class="box" style="color:#000;width: 100%;margin: 0px;padding: 0px;">
                                                          <h5 style="font-weight: 700;color:#000;margin-bottom: 5px;">{{ so_comment.user_name }}</h5>
                                                          <div style="width: 100%;margin-bottom: 5px;" v-html="so_comment.so_comment"></div>
                                                          <span class="text-gray">{{ so_comment.created_at }} </span>
                                                      </div>
                                                  </div>
                                              </li>
                                          </ul>
                                          <div class="row">
                                              <div class="col-md-12">
                                                  <form method="post" action="#" v-on:submit.prevent="uploadCommentFile" enctype="multipart/form-data">
                                                      <div class="col-12" style="margin-top: 10px;">
                                                          <h4>Leave a comment</h4>
                                                          <textarea style="width: 100%;" name="comment" v-model="comment" placeholder="Your comment here" class="form-control b-0"></textarea>
                                                      </div>
                                                      <br/>
                                                      <div class="col-12">
                                                          <span style="font-weight: 700;color:#000;">Upload File</span> <br/>
                                                          <input type="file" ref="comment_upload_file" name="comment_upload_file" />
                                                      </div>
                                                      <br/>
                                                      <div class="col-12" style="margin-bottom: 10px;">
                                                          <button type="submit" style="background-color: #3e59b0;border-radius:0px;color:#fff;" class="btn btn-default btn-lg btn-block"> COMMENT / ATTACH </button>
                                                      </div>
                                                  </form>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
                <div class="row">
                  

                  
              </div>

                
                <!-- <div class="col-md-4">
                  <div class="list-group">
                    <div href="javascript:void(0)" class="list-group-item active">Attachments
                    </div>

                    <li class="list-group-item"  style="margin-bottom: 20px;" v-for="attachment in sales_order.attachments"><a style="font-weight:bold;font-size:1em;text-decoration: underline;" target="_blank" :href="attachment.file_url">{{ attachment.file_name }}</a> <span class="pull-right"> </span> </li>

                  </div>
                </div> -->
              </div>
            </div>
        </div>
      </div>

      <sweet-modal ref="approveSalesOrder" icon="warning">
        Please confirm Sales order approval ?

        <hr/>
        <div class="row">
          <div class="col-md-12">
            <div style="text-align: center;">
              <button @click="approveSalesOrder()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
            </div>
          </div>
        </div>
      </sweet-modal>

      <sweet-modal ref="rejectSalesOrder" icon="warning">
        Reject this Sales order ?

        <hr/>
        <div class="row">
          <div class="col-md-12">
            <div style="text-align: center;">
              <button @click="rejectSalesOrder()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue</button>
            </div>
          </div>
        </div>
      </sweet-modal>

    </div>
</template>

<script>

    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';
    import VueHtmlToPaper from "vue-html-to-paper";
    import { SweetModal } from 'sweet-modal-vue';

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
        name: 'sales-order-view',
        data: () => ({
            can_approve_invoice: false,
            permissions: [],
            sales_order: [],
            isLoading: false,
            comments:"",
            so_file:{},
            comment:"",
            fullPage: true,
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            // var url_arr = location.href.split("/");
            // this.getSalesOrderDetails(url_arr[4]);
        },
        methods: { 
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
            formatDate(dateTimeString) {
                if (!dateTimeString) return "";
                const dateTime = new Date(dateTimeString);
                if (isNaN(dateTime.getTime())) return "Invalid Date";

                const options = { year: 'numeric', month: 'short', day: 'numeric', hour: 'numeric', minute: 'numeric' };
                return dateTime.toLocaleDateString(undefined, options);
            },
            marginPercentage(item) {
                let grossAmount = this.sales_order.total_gross;
                let totalGross = this.totalGrossMargin(item);
                
                if (grossAmount !== 0) {
                    return ((totalGross / grossAmount) * 100).toFixed(2);
                } else {
                    return 0;
                }
            },
            netMargin(item) {
                let totalGrossMargin = this.totalGrossMargin(item);
                let delivery_cost = this.sales_order.delivery_cost;
                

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
            getSalesOrderDetails() {
                console.log('Fetching sales order details...');
                let self = this;
                this.isLoading = true;
                axios.get('/getSalesOrderDetails/' + this.sales_order.id)
                  .then(response => {
                      self.isLoading = false;
                      self.sales_order = response.data;
                      console.log(self.sales_order)

                      for (const item of self.sales_order.items) {
                          item.margin = self.calculateMargin(item);
                          item.volume = self.calculateVolumeSold(item);
                      }

                      console.log('sales ', self.sales_order);
                  })
                  .catch(error => {
                      self.isLoading = false;
                      console.log(error);
                  });
            },
            printpurchaseOrder() {
                this.$htmlToPaper("purchaseOrderPrint");
            },
            openRejectModal() {
                this.$refs.rejectSalesOrder.open();
            },
            openApproveModal() {
                this.$refs.approveSalesOrder.open();
            },
            rejectSalesOrder() {
                this.$refs.rejectSalesOrder.close();
                let self = this;
                this.isLoading = true;
                axios.post('/rejectSalesOrder/' + this.sales_order.id)
                    .then(
                        function (response) {
                            self.isLoading = false;
                            if (response.data.status_code == 200) {
                                self.$toastr.s("Loading order rejected");
                                self.getSalesOrderDetails(self.sales_order.id);
                            } else {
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
            approveSalesOrder() {
                this.$refs.approveSalesOrder.close();
                let self = this;
                this.isLoading = true;
                axios.post('/approveSalesOrder/' + this.sales_order.id)
                    .then(
                        function (response) {
                            self.isLoading = false;
                            if (response.data.status_code == 200) {
                                self.$toastr.s("Sales order approved");
                                self.getSalesOrderDetails(self.sales_order.id);
                            } else {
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
            uploadCommentFile(){

              if(this.$refs.comment_upload_file.files.length > 0){
                  let self = this;

                  this.isLoading = true;


                  let formData = new FormData();
                  formData.append('so_file', this.$refs.comment_upload_file.files[0]);

                  axios.post("/uploadSOFile", formData, {
                      headers: {
                          'Content-Type': 'multipart/form-data'
                      }
                  }).then((response) => {

                      if(response.data.statusCode == 200){

                          self.so_file.fileUrl = response.data.fileUrl;
                          self.so_file.fileName = response.data.fileName;
                          self.so_file.fileSize = response.data.fileSize;

                          self.addCommentSO()
                      }
                      else{
                          self.isLoading = false;
                          self.$toastr.e("An error occurred. Please try again");
                      }
                  })
                      .catch(error => {
                          self.isLoading = false;
                          self.$toastr.e("An error occurred. Please try again");
                      })
              }
              else{
                  this.addCommentSO()
              }

              },

              addCommentSO(){



              if(this.$refs.comment_upload_file.files.length > 0 || this.comment.trim() != ""){

                  let self = this;

                  this.isLoading = true;

                  axios.post('/addSOComment', {
                      id: this.sales_order.id,
                      comment: this.comment,
                      comment_file: this.so_file
                  } )
                      .then(
                          function(response){

                              self.isLoading = false;

                              if(response.data.status_code == 200){
                                  self.comment = "";
                                  self.$toastr.s("Comment added!");

                                  self.getSalesOrderDetails(self.sales_order.id);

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

                          });

              }
              else{
                  alert("Add comment or file");
              }
            }

        },
        components: {
            Loading,
            SweetModal
        },
        computed: {
            totalMargin() {
                return this.getTotalMargin();
            },
            totalVolumeSold() {
                return this.getTotalVolumeSold();
            }
        },
        props: {
            sales_order: {
                type: Object,
                required: true
            }
        }
    }
</script>

