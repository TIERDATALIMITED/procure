<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

        <div>
            <ul class="nav nav-pills " role="tablist">
                <li class="nav-item"> <a style="font-weight: 700;font-size:1.2em;" class="nav-link active" data-toggle="tab" href="#inventory_items" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Inventory items</span></a> </li>
                <li class="nav-item"> <a style="font-weight: 700;font-size:1.2em;" class="nav-link "  href="/customers" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Customers</span></a> </li>
                <li class="nav-item"> <a style="font-weight: 700;font-size:1.2em;"  class="nav-link" href="/inventory_requests" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Loading Orders</span></a> </li>
              <li class="nav-item"> <a style="font-weight: 700;font-size:1.2em;" class="nav-link "  href="/invoice" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Invoice</span></a> </li>
                <li class="nav-item"> <a style="font-weight: 700;font-size:1.2em;" class="nav-link"  href="/low_inventory_items" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Low inventory items</span></a> </li>



            </ul>

            <hr/>

            <div class="tab-content">
                <div class="tab-pane active" id="inventory_items" role="tabpanel">

                    <div class="row" style="margin-top: 10px;">
                        <div class="col-md-12" >

                            <a style="margin-right:20px;" href="/exportInventoryItems" class="btn waves-effect waves-light  btn-success pull-right"><i class="fa fa-copy"></i> Export Data</a> &nbsp;&nbsp;
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <select class="form-control" v-model="inventory_group_id" style="margin-bottom: 20px; margin-top: 30px;" @change="filterInventoryGroup()">
                                <option value="">Filter By Inventory Group</option>
                                <option  v-for="inventory_group in inventory_groups" :value="inventory_group.id" > {{ inventory_group.name }} </option>
                            </select>
                        </div>

                        <div class="col-md-4"></div>

                        <div class="col-md-4">

                            <br/>


                            <div class="input-group pull-right">
                                <input type="text" autocomplete="off" class="form-control" placeholder="Search Inventory Item" v-model="search_item" name="search"  />
                                <div class="input-group-append">
                                    <vue-ladda @click="searchItem" :loading="loading"  data-style="slide-left" button-class="btn btn-success">Search</vue-ladda>
                                </div>
                            </div>
                        </div>
                    </div>
                    <table  class="table color-table primary-table table-hover table-bordered">
                        <thead>
                        <tr>

                            <th >Item Name</th>
                            <th >SKU</th>
                            <th >Opening Stock</th>
                            <th >Book Stock</th>
                            <th >Physical Stock</th>
                            <th >Initial Cost</th>
                            <th >Reorder Level</th>
                            <th >Date Added</th>
                            <!--<th >Warehouse</th>-->
                            <th >Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="inventory_item in inventory_items"  >

                            <td>
                                <a :href="'editInventoryItem/'+inventory_item.id" style="text-decoration: underline;" >{{ inventory_item.item_name }}</a>
                            </td>
                            <td>
                                {{ inventory_item.product_code }}
                            </td>
                            <td>
                                {{ inventory_item.opening_stock }}
                            </td>
                            <td>
                              {{ inventory_item.opening_stock }}
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-info">{{ inventory_item.available_balance }}</button>
                            </td>
                            <td>{{ inventory_item.currency }} {{ inventory_item.initial_cost }} </td>
                            <td>
                                {{ inventory_item.reorder_level }}
                            </td>
                            <td>
                                {{ inventory_item.created_at }}
                            </td>
                            <!--<td>
                                {{ inventory_item.name }}
                            </td>-->

                            <td class="center">
                                <a :href="'editInventoryItem/'+inventory_item.id" data-original-title="Edit Details"  data-toggle="tooltip" data-placement="top" class="btn btn-success btn-sm"> <i class="fa fa-edit"></i> </a>
                                <button type="button" @click="addStock(inventory_item)" data-original-title="Update Stock"  data-toggle="tooltip" data-placement="top" class="btn btn-primary btn-sm"> <i class="fa fa-refresh"></i> </button>
                                <button type="button" @click="deleteItem(inventory_item)" data-original-title="Edit Details"  data-toggle="tooltip" data-placement="top" class="btn btn-danger btn-sm"> <i class="fa fa-trash"></i> </button>
                                 <button type="button"  data-original-title="Repackage"  data-toggle="tooltip" data-placement="top" class="btn btn-warning btn-sm"> <i class="fa fa-angular"></i> </button>
                            </td>
                        </tr>
                        </tbody>
                    </table>

                    <nav aria-label="Page navigation example">
                        <ul class="pagination">
                            <li v-if="pagination.current_page > 1" class="page-item"><a @click.prevent="changePage(pagination.current_page - 1)" class="page-link" href="#">Previous</a></li>
                            <li v-for="page in pagesNumber"
                                v-bind:class="[ page == isActived ? 'active' : '']" class="page-item"><a @click.prevent="changePage(page)" class="page-link" href="#">{{ page }}</a></li>
                            <li v-if="pagination.current_page < pagination.last_page"  class="page-item"><a  @click.prevent="changePage(pagination.current_page + 1)"class="page-link" href="#">Next</a></li>
                        </ul>
                    </nav>
                </div>

            </div>
        </div>



        <sweet-modal ref="addStock"  title="Update Stock" >

            <form method="post" action="#" v-on:submit.prevent="validateBeforeSubmit" >
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Item Name:</label>
                            <div class="col-md-9">
                                <input v-model="inventory_item.item_name" v-validate="'required'" type="text" class="form-control" placeholder="" name="item_name" id="item_name"  readonly  />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Available Stock:</label>
                            <div class="col-md-9">
                                <input v-model="inventory_item.available_balance"  type="text" class="form-control" placeholder="" name="available_stock" id="available_stock" readonly  />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">New Stock:</label>
                            <div class="col-md-9">
                                <input v-model="new_stock" required type="number" class="form-control" placeholder="" name="full_names_edit" id="full_names_edit"  />

                            </div>
                        </div>
                    </div>
                </div>
              <div class="row">
                <div class="col-md-12">
                  <div class="form-group row">
                    <label class="control-label text-right col-md-3">Attach Memo:</label>
                    <div class="col-md-9">
                      <input  required type="file" class="form-control"  />

                    </div>
                  </div>
                </div>
              </div>
                <hr/>
                <div class="row">
                    <div class="col-md-12">
                        <div style="text-align: center;">
                            <button type="submit" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Confirm </button>
                        </div>
                    </div>
                </div>
            </form>
        </sweet-modal>

        <sweet-modal ref="deleteinventoryentry" icon="warning" >


            <div class="row">
                <div class="col-md-12">
                    Delete <strong> {{ inventory_item.item_name}} </strong> from the system, confirm?
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <hr/>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button v-on:click="confirmDelete" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Confirm </button>
                    </div>
                </div>
            </div>
        </sweet-modal>
        <sweet-modal ref="successinventoryentry" icon="success">
            Success
        </sweet-modal>
        <sweet-modal ref="errorinventoryentry" icon="error">
            An error occurred. Please try again
        </sweet-modal>


    </div>
</template>

<script>

    import VueLadda from 'vue-ladda';

    import Toastr from 'vue-toastr';

    import {SweetModal} from 'sweet-modal-vue';

    require('vue-toastr/src/vue-toastr.scss');

    Vue.use(Toastr);

    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    Vue.component('vue-ladda', VueLadda);

    export default {
        name: 'inventory-items',
        data: () => ({
            inventory_group_id:"",
            inventory_groups:[],
            new_stock:1,
            isLoading: false,
            fullPage: true,
            inventory_items: [],
            inventory_item: {
                item_name:"",
                available_balance:"",
            },
            loading:false,
            search_item:"",
            from_date:"",
            to_date:"",
            pagination: {
                total: 0,
                per_page: 2,
                from: 1,
                to: 0,
                current_page: 1
            },
            offset: 4,
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getInventoryItems(this.pagination.current_page);
            this.getInventoryGroups();
        },
        methods:{
            filterInventoryGroup(){

                if(this.inventory_group_id != ""){

                    let self = this;

                    this.isLoading = true;

                    axios.get("/filterInventoryGroup/"+this.inventory_group_id)
                        .then(function (response) {
                            self.isLoading = false;
                            self.inventory_items = response.data;
                        })
                        .catch(function (error) {
                            self.isLoading = false;
                        });
                }
            },
            getInventoryGroups(){
                var self = this;

                axios.get('/getInventoryGroups')
                    .then(
                        function(response){

                            self.inventory_groups = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            validateBeforeSubmit(){
                this.$refs.addStock.close();

                this.isLoading = true;

                let self = this;

                axios.post('/addStock', {
                    item_id: self.inventory_item.id,
                    new_stock: self.new_stock,
                    current_stock: self.inventory_item.available_balance
                }).then(function (response){

                    console.log(response);

                    self.isLoading = false;

                    if(response.data.status_code == 200){
                        self.$refs.successinventoryentry.open();
                        location.replace("/inventory");
                    }
                    else{
                        self.$refs.errorinventoryentry.open();
                    }

                })
                    .catch(function (error) {

                        console.log(error);

                        self.isLoading = false;

                        self.$refs.errordeleteduserentry.open();
                    });

            },
            addStock(inventory_item){
                this.inventory_item = inventory_item;
                this.$refs.addStock.open();
            },
            confirmDelete(){
                var self = this;

                this.$refs.deleteinventoryentry.close();

                axios.post('/deleteInventoryItem', {
                    item_id: self.inventory_item.id
                }).then(function (response){

                    if(response.data.statusCode == 200){
                        self.$refs.successinventoryentry.open();
                        location.replace("/inventory");
                    }
                    else{
                        self.$refs.errorinventoryentry.open();
                    }

                })
                    .catch(function (error) {
                        self.$refs.errordeleteduserentry.open();
                    });

            },
            deleteItem(inventory_item){
                this.inventory_item = inventory_item;

                this.$refs.deleteinventoryentry.open();
            },

            setFromDate(){
                var self = this;

                this.from_date = $(self.$refs.from_date).val();
            },


            setToDate(){
                var self = this;

                this.to_date = $(self.$refs.to_date).val();
            },

            getInventoryItems(page){
                var self = this;

                axios.get('/getInventoryItems?page='+page)
                    .then(
                        function(response){

                            self.inventory_items = response.data.data;
                            self.pagination =  response.data.pagination;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },

            searchItem(){
                var self = this;


                self.loading = true;

                if(self.search_item != 'search_item' || (self.to_date != "" && self.from_date != "")){

                    let from_date = "";
                    let to_date = "";
                    let search_item = "";


                    if(self.from_date.trim() == ""){
                         from_date = "no_date";
                    }
                    else{
                        from_date = self.from_date;
                    }

                    if(self.to_date.trim() == ""){
                         to_date = "no_date";
                    }
                    else{
                        to_date = self.to_date;
                    }

                    if(self.search_item.trim() == ""){
                         search_item = "no_term";
                    }
                    else{
                        search_item = self.search_item.trim();
                    }

                    axios.get('/searchInventoryItem/'+search_item+"/"+from_date+"/"+to_date+"?page="+this.pagination.current_page)
                        .then(
                            function(response){

                                self.loading = false;

                                self.inventory_items = response.data.data.data ;
                                self.pagination =  response.data.pagination;

                            }
                        )
                        .catch(
                            function(error){

                                self.loading = false;

                            });
                }
                else{
                    self.$toastr.e("Select dates or enter search items");
                }
            },
            changePage: function (page) {
                this.pagination.current_page = page;
                this.getInventoryItems(this.pagination.current_page);
            }
        },
        components:{
            'vue-ladda': VueLadda,
            SweetModal,
            Loading
        },

        computed: {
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
        },
    }
</script>
