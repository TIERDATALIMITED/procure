  <template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

        <div class="row">
            <div class="col-md-12">
                <h3>Items</h3>
            </div>
        </div>

        <form action="#" v-on:submit.prevent="validateBeforeSubmit"  id="createRequestForm" class="form-horizontal" method="post">

            <input type="hidden" name="_token" :value="csrf" />

            <div class="form-body">

              <div class="form-group row mb-3">
                <label class="control-label text-right col-md-3"><strong>Order type </strong></label>
                <div class="col-md-6">
                  <select id="order_type" class="form-control" v-model="loading_order.order_type" @change="handleOrderTypeChange">
                    <option value="loading order">Loading Order</option>
                    <option value="stock transfer">Stock Transfer</option>
                  </select>
                </div>    
                <div class="col-md-3"></div>            
              </div>

              <div class="form-group row mb-3" v-if="loading_order.order_type === 'loading order'">
                  <label class="control-label text-right col-md-3"><strong>Approved Sales Order: </strong></label>
                  <div class="col-md-6">
                      <select class="form-control" v-model="selected_sales_order">
                          <option value="0"> -- Select -- </option>
                          <option :value="sales_order.id" v-for="sales_order in sales_orders">{{ sales_order.so_number }}</option>
                      </select>
                  </div>
                  <div class="col-md-3"></div>
              </div>

              <div class="form-group row mb-3" v-else>
                  <label class="control-label text-right col-md-3"><strong>Approved Stock Transfer: </strong></label>
                  <div class="col-md-6">
                      <select class="form-control" v-model="selected_stock_transfer">
                          <option value="0"> -- Select -- </option>
                          <option :value="stock_transfer.id" v-for="stock_transfer in stock_transfers">{{ stock_transfer.transfer_number }}</option>
                      </select>
                  </div>
                  <div class="col-md-3"></div>
              </div>


              <div class="form-group row mb-3" v-if="loading_order.order_type === 'loading order'">
                <label class="control-label text-right col-md-3"><strong>Customer: </strong></label>
                <div class="col-md-6">
                    <!-- Display the customer_company_name instead of allowing user selection -->
                    <input type="text" class="form-control" v-model="customerCompanyName" disabled />
                </div>
                <div class="col-md-3"></div>
              </div>

              <div class="form-group row mb-3" v-else>
                <label class="control-label text-right col-md-3"><strong>Station: </strong></label>
                <div class="col-md-6">
                  <input type="text" class="form-control" v-model="stationName" disabled />
                  <!-- <select class="form-control" v-model="loading_order.station">
                    <option value="0"> -- Select -- </option>
                    <option :value="station.id" v-for="station in stations"> {{ station.name }} </option>
                  </select> -->
                </div>
                <div class="col-md-3">

                </div>
              </div>
              <div class="form-group row mb-3" v-if="loading_order.order_type === 'loading order'">
                <label class="control-label text-right col-md-3"><strong>Delivery Site: </strong></label>
                <div class="col-md-6">
                  <!-- Display the delivery site -->
                  <input type="text" class="form-control" v-model="loading_order.delivery_site" />
                </div>
                <div class="col-md-3"></div>
              </div>
              <div class="form-group row mb-3">
                <label class="control-label text-right col-md-3"><strong>LPO No.: </strong></label>
                <div class="col-md-6">
                  <input type="text" class="form-control"  v-model="loading_order.lpo_no"/>
                </div>
                <div class="col-md-3">
                </div>
              </div>

              <div class="form-group row mb-3">
                <label class="control-label text-right col-md-3"><strong>Truck No.: </strong></label>
                <div class="col-md-6">
                  <input type="text" class="form-control"  v-model="loading_order.truck_no"/>
                </div>
                <div class="col-md-3">
                </div>
              </div>
              

              <div class="form-group row mb-3">
                <label class="control-label text-right col-md-3"><strong>Type of Delivery: </strong></label>
                <div class="col-md-6">
                  <label for="own_collection">
                    <input id="own_collection" type="radio" class="form-check-inline" name="type_of_delivery" value="Own collection" v-model="loading_order.delivery_type"/> <strong>Own Collection</strong>
                  </label> &nbsp;&nbsp;&nbsp;
                  <label for="company_delivery">
                    <input id="company_delivery" type="radio" class="form-check-inline" name="type_of_delivery" value="Company Delivery" v-model="loading_order.delivery_type"/> <strong>Company Delivery</strong>
                  </label>&nbsp;&nbsp;&nbsp;
                  <label for="contract_transport">
                    <input id="contract_transport" type="radio" class="form-check-inline" name="type_of_delivery" value="Contract Transporter" v-model="loading_order.delivery_type"/> <strong>Contract Transporter</strong>
                  </label>
                </div>
                <div class="col-md-3">
                </div>
              </div>

              <!-- cash or credti -->
              <!-- <div class="form-group row mb-3">
                <label class="control-label text-right col-md-3"><strong>Payment Method: </strong></label>
                <div class="col-md-6">
                  <label for="cash">
                    <input id="cash" type="radio" class="form-check-inline" name="payment_method" value="cash" v-model="loading_order.payment_method"/> <strong>Cash</strong>
                  </label> &nbsp;&nbsp;&nbsp;
                  <label for="credit">
                    <input id="credit" type="radio" class="form-check-inline" name="payment_method" value="credit" v-model="loading_order.payment_method"/> <strong>Credit</strong>
                  </label>
                </div>
                <div class="col-md-3">
                </div>
              </div> -->

              <div class="form-group row mb-3">
                <label class="control-label text-right col-md-3"><strong>Type of sale: </strong></label>
                <div class="col-md-6">
                  <label for="local">
                    <input id="local" type="radio" class="form-check-inline" name="type_of_sale" value="local" v-model="loading_order.type_of_sale"/>  <strong>Local</strong>
                  </label> &nbsp;&nbsp;&nbsp;
                  <label for="export">
                    <input id="export" type="radio" class="form-check-inline" name="type_of_sale" value="export" v-model="loading_order.type_of_sale"/> <strong>Export</strong>
                  </label>
                </div>
                <div class="col-md-3">
                </div>
              </div>

              <div class="row mb-3">

                <div class="col-md-3">

                </div>
                <div class="col-md-6">
                  <div class="row">
                    <div class="col-md-4">
                      <label class="control-label"><strong>Driver Name: </strong></label> <br/>
                      <input type="text" class="form-control"  v-model="loading_order.driver_name"/>
                    </div>
                    <div class="col-md-4">
                      <label class="control-label"><strong>ID Number: </strong></label> <br/>
                      <input type="text" class="form-control"  v-model="loading_order.driver_id_number"/>
                    </div>
                    <div class="col-md-4">
                      <label class="control-label"><strong>Mobile Number: </strong></label> <br/>
                      <input type="text" class="form-control"  v-model="loading_order.driver_phone_number"/>
                    </div>
                  </div>
                </div>
                <div class="col-md-3">

                </div>


              </div>

                <div class="row">

                    <div class="col-md-2">

                    </div>
                    <div class="col-md-8">
                        <table id="irf-table" style="width: 100%;" class="table table-bordered">
                            <thead>
                                <tr>
                                  <th>Warehouse</th>
                                  <th>Product</th>
                                  <th>Quantity</th>
                                </tr>
                            </thead>
                            <tbody v-if="loading_order && loading_order.inventory_items && loading_order.inventory_items.length > 0">
                              <tr v-for="(inventory_item, index) in loading_order.inventory_items" :key="index">
                                  <td>
                                      <!-- Display warehouse name -->
                                      {{ inventory_item.warehouse }}
                                  </td>
                                  <td>
                                      <!-- Display item name -->
                                      {{ inventory_item.item_name }}
                                      <input type="hidden" :name="'inventory_items[' + index + '][item_id]'" :value="inventory_item.value.id">
                                  </td>
                                  <td>
                                      <!-- Display quantity -->
                                      {{ inventory_item.qty }}
                                  </td>
                                  <td style="padding: 10px;">
                                      <!-- You can keep the delete button or modify as needed -->
                                      <button @click="deleteRow(index)" type="button" class="btn btn-danger btn-circle btn-lg float-right"><i class="fa fa-times"></i></button>
                                  </td>
                              </tr>
                          </tbody>
                        </table>
                    </div>
                    <div class="col-md-2">

                    </div>

                    <!--/span-->
                </div>

                <!-- <div class="row">
                    <div class="col-md-2">

                    </div>
                    <div class="col-md-6">
                        <button class="btn btn-info" type="button" v-on:click="addNewRow"> Add Product </button>
                    </div>
                    <div class="col-md-2">

                    </div>
                </div> -->

                <div class="row mt-2">
                  <div class="col-md-4"></div>
                  <div class="col-md-4">
                    <label><strong>Attach LPO / Email</strong></label> <br/>

                    <file-pond
                        @updatefiles="handleFileSelected"
                        v-bind:instantUpload="false"
                        class-name="file-upload"
                        style="cursor: pointer"
                        ref="poFiles"
                        label-idle="Select or drop files."
                        v-bind:allow-multiple="true"
                        v-bind:max-files="20"
                        v-bind:files="myFiles"
                    />
                  </div>
                  <div class="col-md-4"></div>
                </div>


                <div class="row">
                    <div class="col-md-12">
                        <hr/>
                    </div>
                </div>
                <!--/row-->
                <div class="row">
                    <div class="col-md-3">
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label text-right">Comments</label> <br/>
                            <textarea class="form-control" name="reason_for_requisition" v-model="loading_order.comments" style="width: 100%" rows="5"></textarea>
                        </div>
                    </div>
                    <div class="col-md-3">
                    </div>
                </div>
            </div>
            <hr>
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-success pull-right">Submit Request</button>

                    </div>
                </div>
            </div>
        </form>


        <sweet-modal  ref="preview_irf"  >

            <div class="row">
                <div class="col-md-12">
                    <h3> Request Preview </h3>
                </div>
            </div>


            <table class="table table-bordered">
                <tr>
                    <th>Item Name</th>
                    <th>Quantity</th>
                </tr>

                <tr v-for="(inventory_item,index) in inventory_items">
                    <td v-if="inventory_item.value">{{ inventory_item.value.item_name}}</td>
                    <td>{{ inventory_item.qty}}</td>
                </tr>
            </table>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <h4>Reason for requisition</h4>
                        {{ reason_for_requisition }}
                    </div>
                </div>

            </div>

            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button @click="submitRequest()" type="button" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Submit</button>
                    </div>
                </div>
            </div>

        </sweet-modal>
        <sweet-modal ref="errorItems" icon="error">
            {{ error_message }}
        </sweet-modal>

        <sweet-modal ref="errorPostItems" icon="error">
            An error occurred. Please try again
        </sweet-modal>

        <sweet-modal ref="successItems" icon="success">
            Loadin Order Created
        </sweet-modal>

    </div>
</template>

<script>

    import VeeValidate from 'vee-validate';
    import {SweetModal} from 'sweet-modal-vue';
    import Multiselect from 'vue-multiselect';
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';


    Vue.use(VeeValidate);

    export default {
        name: 'create-irf-form',
        data: () => ({

            uoms:[],
            inventory_items: [],
            warehouses:[],
            sales_orders:[],
            stock_transfers: [],
            selected_sales_order: null,
            selected_stock_transfer: null,
            loading_order: {
              station: "",
              order_type: "loading Order",
              delivery_type: "",
              delivery_site:"",
              // payment_method: "",
              driver_name: "",
              driver_id_number: "",
              driver_phone_number: "",
              type_of_sale: "",
              truck_no: "",
              lpo_no: "",
              lpo_url: "",
              customer: "",
              inventory_items: [],
              comments: "",
              files: [],
              sales_order_id: null,
              stock_transfer_id: null
            },
            stations:[],
            items:[],
            error_message:"Quantity not available in warehouse",
            selected_items:[],
            test_items:[],
            test_qty:[],
            isLoading: false,
            fullPage: true,
            form_submitted:false,
            reason_for_requisition:"",
            row_id:"irf-row-0",
            customerCompanyName: '',
            stationName: '',
            post_items:[],
            customers:[],
            myFiles:[],
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getInventoryItems();
            this.getUoMs();
            this.getCustomers();
            this.getStations();
            this.getWarehouses();
            this.getSalesOrders();
            this.getStockTransfers();
        },
        methods:{
          handleOrderTypeChange(orderType) {
            console.log('Order type changed:', orderType);
            this.loading_order.inventory_items = [];
            if (orderType === 'loading order') {
              this.selected_sales_order = null;
            } else if (orderType === 'stock transfer') {
              this.selected_stock_transfer = null;
            }
          },
          filterWarehouses(warehouseId){
            return this.items.filter(function (inventory_item){
                  return warehouseId == inventory_item.warehouse_id
            });
          },
          getWarehouses(){
            var self = this;

            axios.get('/getWarehouses')
                .then(
                    function(response){

                      self.warehouses = response.data;

                    }
                )
                .catch(
                    function(error){
                      console.log(error);
                    });
          },
          getSalesOrders(){
            var self = this;
            var status = 'approved';

            axios.get('/salesOrdersForLoadingOrder/' + status)
              .then(
                function(response){
                  self.sales_orders = response.data.data.map(order => {
                      return {
                          id: order.id,
                          so_number: order.so_number
                      };
                  });
                  console.log('sales_order', self.sales_orders);
                }
              ).catch(
                    function(error){
                      console.log(error);
                    });
          },
          getStockTransfers(){
            var self = this;
            var status = 'approved';

            axios.get('/stockTransfersForLoadingOrder/' + status)
              .then(
                function(response){
                  self.stock_transfers = response.data.data.map(order => {
                      return {
                          id: order.id,
                          transfer_number: order.transfer_number
                      };
                  });
                  console.log('sales_order', self.stock_transfers);
                }
              ).catch(
                    function(error){
                      console.log(error);
                    });
          },
          getStations(){
            var self = this;

            axios.get('/getStations')
                .then(
                    function(response){
                      self.stations = response.data;

                    }
                )
                .catch(
                    function(error){
                      console.log(error);
                    });
          },

          handleFileSelected(files){

            let file_exists = [];

            this.myFiles = [];

            let self = this;

            files.forEach(function (file) {

              if(!file_exists.includes(file.file.name)){
                self.myFiles.push(file.file);
                file_exists.push(file.file.name)
              }

            })

          },

          saveAttachments(){

            let self = this;

            if(this.myFiles.length > 0){

              this.fileNames = [];

              this.isLoading = true;


              this.myFiles.forEach(function (myFile) {
                let formData = new FormData();
                formData.append('po_file', myFile);


                axios.post("/uploadFile", formData, {
                  headers: {
                    'Content-Type': 'multipart/form-data'
                  }
                }).then((response) => {


                  if(response.data.statusCode == 200){
                    self.loading_order.files.push(
                        {
                          fileUrl:response.data.fileUrl,
                          fileName:response.data.fileName,
                          fileSize:response.data.fileSize
                        }

                    );

                    if(self.myFiles.length == self.loading_order.files.length){
                      self.isLoading = false;
                      self.submitRequest();
                    }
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
                //self.$vs.loading.close()
              });

            }
            else{
              this.submitRequest()
            }





          },

          addNewSKU(index){
              this.loading_order.inventory_items[index].sku_items.push({
                id:"",
                qty:""
              });
          },
          getCustomers(){
            var self = this;

            axios.get('/getCustomers')
                .then(
                    function(response){
                      self.customers = response.data;

                    }
                )
                .catch(
                    function(error){
                      console.log(error);
                    });
          },
          getUoMs(){
            var self = this;

            axios.get('/getUoMs')
                .then(
                    function(response){


                      self.uoms = response.data;

                    }
                )
                .catch(
                    function(error){
                      console.log(error);
                    });
          },

            nameWithLang ({ id, item_name }) {
                return `${item_name}`
            },

            checkQuantity(inventory_item, index){

               console.log(inventory_item);

                var self = this;

                if(inventory_item.qty > 0){

                    self.isLoading = true;

                    axios.post('/checkInventoryItemExistence',{
                        item_id: inventory_item.value.id,
                        quantity: inventory_item.qty
                    })
                        .then(
                            function(response){

                                self.isLoading = false;

                                if(response.data.status_code != 200){

                                  self.loading_order.inventory_items[index].qty = response.data.available_balance;

                                  self.$forceUpdate();

                                  self.error_message = "Quantity not available";

                                  self.$refs.errorItems.open();


                                }

                            }
                        )
                        .catch(
                            function(error){
                                self.isLoading = false;
                            });

                    //console.log(item_id);
                }
            },
            checkItem(item){
                //console.log(item);
            },
            getInventoryItems(){
                var self = this;

                axios.get('/getUnpaginatedInventoryItems')
                    .then(
                        function(response){
                            self.items = response.data;
                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },

            submitRequest(){
                //this.form_submitted = true;
                this.loading_order.sales_order_id = this.selected_sales_order;
                this.loading_order.stock_transfer_id = this.selected_stock_transfer;

                var self = this;

                console.log('loading order',this.loading_order.inventory_items)
                console.log('Loading Order Data:', this.loading_order);

                this.isLoading = true;                

                axios.post('/createRequest',this.loading_order)
                    .then(
                        function(response){

                          console.log(response.data);

                            self.isLoading = false;

                            if(response.data.status_code == 200){


                                self.$refs.successItems.open();

                                location.replace("/inventory");
                            }
                            else{
                                self.$refs.errorPostItems.open();


                            }

                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            console.log(error);
                        });

                //this.validateBeforeSubmit();

            },
            validateBeforeSubmit(){

                var self = this;


                this.$validator.validateAll().then((result) => {


                    if (self.form_submitted){
                        return;
                    }
                    else{
                        self.saveAttachments()
                    }

                    //alert('Correct them errors!');
                });
            },
            deleteRow(index){

                this.loading_order.inventory_items.splice(index, 1);

               /* console.log(item);

                this.inventory_items = this.inventory_items.filter(function(inventory_item){

                    let invetory_item_exists = false;

                    inventory_item.items.forEach(function (arrayItem) {

                        console.log(arrayItem);
                        if(arrayItem.id == item.id){
                            alert(item.id);
                            invetory_item_exists = true;
                        }
                        else{
                            invetory_item_exists = false;
                        }
                    });


                    return invetory_item_exists;


                });*/

                var self = this;


                self.selected_items = [];

                for(var i =0; i < self.test_items.length; i++){
                    self.selected_items.push({
                        item_name: self.test_items[i],
                        item_qty: self.test_qty[i]
                    });
                }


               //this.$forceUpdate();
                //this.addSelectedItem();
            },

            itemNameChanged(item){
                console.log(item);
            },


            addNewRow(){

                this.loading_order.inventory_items.push({
                    warehouse_id:"",
                    value: null,
                    qty:0,
                    sku_items:[]

                });

                //this.addSelectedItem();

            },

            getItemName(selected_item){
                var item = this.items.filter(item => {
                        return selected_item.id == item.id;
                });

                return item[0];
            },

           async getStockTransferDetails(transfer_id) {
                // console.log('Fetching sales order details...');
                // let self = this;
                // this.isLoading = true;
                // axios.get('/getStockTransferDetails/' + transfer_id)
                //   .then(response => {
                //       self.isLoading = false;
                //       self.stock_transfer = response.data;
                //       console.log(self.stock_transfer)

                //       for (const item of self.stock_transfer.items) {
                //           item.margin = self.calculateMargin(item);
                //           item.volume = self.calculateVolumeSold(item);
                //       }

                //       console.log('sales ', self.stock_transfer);
                //   })
                //   .catch(error => {
                //       self.isLoading = false;
                //       console.log(error);
                //   });
                try {
                  const response = await axios.get(`/getStockTransferDetails/${transfer_id}`);
                  const stockTransferDetails = response.data;
                  this.stationName = stockTransferDetails.station_name;

                  this.loading_order.inventory_items = stockTransferDetails.items.map(item => {
                    return {
                        warehouse: stockTransferDetails.warehouse_name,
                        item_name: item.item_name,
                        qty: item.qty,
                        value: { 
                                  id: item.item_id,
                                  qty: item.qty,
                                  item_name: item.item_name,
                          }
                    }
                  });
                } catch (error) {
                      console.error('Error fetching stock transfer details:', error);
                  }
            },
            
            async getSalesOrderDetails(so_id) {
                  try {
                      const response = await axios.get(`/getSalesOrderDetails/${so_id}`);
                      const salesOrderDetails = response.data;

                      console.log('Customer Company Name:', salesOrderDetails.customer_company_name);

                      this.customerCompanyName = salesOrderDetails.customer_company_name;
                    this.loading_order.delivery_site = salesOrderDetails.delivery_site;

                      //this.loading_order.customer = salesOrderDetails.customer_company_name;


                      this.loading_order.inventory_items = salesOrderDetails.items.map(item => {
                          return {
                              warehouse: salesOrderDetails.warehouse_name,
                              item_name: item.item_name,
                              qty: item.qty,
                              value: { 
                                  id: item.item_id,
                                  qty: item.qty,
                                  item_name: item.item_name,
                              }
                          };
                      });
                  } catch (error) {
                      console.error('Error fetching sales order details:', error);
                  }
              }

        },
      watch: {
        selected_sales_order(newValue) {
          if (newValue !== null && newValue !== 0) {
            this.getSalesOrderDetails(newValue);
          }
        },
        selected_stock_transfer(newValue) {
          if (newValue !== null && newValue !== 0) {
            this.getStockTransferDetails(newValue);
          }
        },
        customerCompanyName: function(newValue, oldValue) {
          console.log('customerCompanyName changed:', newValue);
          this.loading_order.customer = newValue;
        },
        stationName: function(newValue, oldValue) {
          console.log('stationName changed:', newValue);
          this.loading_order.station = newValue;
        },
        deliverySite: function(newValue, oldValue) {
          console.log('deliverySite changed:', newValue);
          this.loading_order.delivery_site = newValue;
        }
      },
      components:{
            SweetModal,
            Multiselect,
            Loading
        }
    }
</script>


<!-- todo autopopulate inventory items -->
