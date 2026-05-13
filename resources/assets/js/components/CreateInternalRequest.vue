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



              <div class="form-group row mb-3" v-if="loading_order.order_type == 'loading order'">
                <label class="control-label text-right col-md-3"><strong>Customer: </strong></label>
                <div class="col-md-6">
                  <select class="form-control" v-model="loading_order.customer">
                    <option value="0"> -- Select -- </option>
                    <option :value="customer.id" v-for="customer in customers"> {{ customer.company_name }} </option>
                  </select>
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
                                  <th>Product</th>
                                  <th>Warehouse</th>
                                  <th>Quantity</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(inventory_item,index) in loading_order.inventory_items" :id="row_id">
                                    <td>
                                        <div style="width: 100%;" class="form-group">
                                            <multiselect  v-model="inventory_item.value" :options="items" :custom-label="nameWithLang" placeholder="Search item" label="item_name" track-by="item_name"></multiselect>

                                             <br/>

                                             <div v-if="inventory_item.value">
                                               <div class="row" v-if="inventory_item.value.has_skus == 'yes'">
                                                 <div class="col-md-12">
                                                   <table class="table table-bordered">
                                                     <tr>
                                                       <th>SKU</th>
                                                       <th>Quantity</th>
                                                     </tr>
                                                     <tr v-for="inventory_item_sku in inventory_item.sku_items">
                                                       <td>
                                                         <select class="form-control" v-model="inventory_item_sku.id">
                                                           <option :value="sku.id" v-for="sku in inventory_item.value.skus">{{ sku.name }}</option>
                                                         </select>
                                                       </td>
                                                       <td>
                                                         <input type="number"  class="form-control input-lg"  v-model="inventory_item_sku.qty"   required />
                                                       </td>
                                                     </tr>
                                                   </table>

                                                   <button class="btn btn-success" type="button" v-on:click="addNewSKU(index)"> Add an Item </button>

                                                 </div>
                                               </div>

                                             </div>
                                        </div>
                                    </td>
                                    <td>
                                       <div v-if="inventory_item.value">
                                         {{ inventory_item.value.name }}
                                       </div>
                                    </td>
                                    <td>
                                            <div v-if="inventory_item.value" class="form-group " style="margin-left: 10px;">
                                                <input v-if="inventory_item.value.has_skus != 'yes'" type="number"   class="form-control input-lg" placeholder="0.0"  v-model="inventory_item.qty"  name="item_qtys[]" required />
                                            </div>
                                    </td>
                                    <td style="padding: 10px;">
                                        <button  v-on:click="deleteRow(index)" type="button" class="btn btn-danger btn-circle btn-lg float-right"><i class="fa fa-times"></i> </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-2">

                    </div>

                    <!--/span-->
                </div>

                <div class="row">
                    <div class="col-md-2">

                    </div>
                    <div class="col-md-6">
                        <button class="btn btn-info" type="button" v-on:click="addNewRow"> Add Product </button>
                    </div>
                    <div class="col-md-2">

                    </div>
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
            Sales Order Created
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
            loading_order:{
              station:"",
              order_type:"loading order",
              delivery_type:"",
              driver_name:"",
              driver_id_number:"",
              driver_phone_number:"",
              type_of_sale:"",
              truck_no:"",
              lpo_url:"",
              customer:"",
              inventory_items:[],
              comments:"",
              files:[]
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
        },
        methods:{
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

            checkQuantity(index, item_id, qty){
                var self = this;

                if(typeof  index != undefined && typeof  item_id != undefined){

                    self.isLoading = true;

                    axios.post('/checkInventoryItemExistence',{
                        item_id: item_id,
                        quantity: qty
                    })
                        .then(
                            function(response){

                                self.isLoading = false;

                                if(response.data.status_code != 200){

                                    if(response.data.available_balance < 1){
                                        self.deleteRow(index);
                                    }
                                    else{
                                        self.inventory_items[index].qty = response.data.available_balance;

                                        self.$forceUpdate();
                                    }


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

                var self = this;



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
            }
        },
        components:{
            SweetModal,
            Multiselect,
            Loading
        }
    }
</script>
