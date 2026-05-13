<template>
    <div >

      <loading :active.sync="isLoading"
               :can-cancel="false"
               :is-full-page="fullPage"></loading>

      <form action="#" v-on:submit.prevent="createNewItem" class="form-horizontal" method="post">
        <div class="card mb-5">
          <div class="card-header bg-info">
            <h4 class="m-b-0 text-white">Product Details</h4>
          </div>
          <div class="card-body">
              <div class="form-body">

                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group row">
                      <label class="control-label text-right col-md-3">Product Name:</label>
                      <div class="col-md-9">
                        <input required type="text" class="form-control" placeholder="" v-model="inventory.inventory_item" id="inventory_item">

                      </div>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group row">
                      <label class="control-label text-right col-md-3">Inventory group:</label>
                      <div class="col-md-9">
                        <select class="form-control" v-model="inventory.inventory_group" >
                          <option value="">-- Select Inventory group --</option>
                          <option v-for="inventory_group in inventory_groups" :value="inventory_group.id"> {{ inventory_group.name }}</option>
                        </select>
                      </div>
                    </div>
                  </div>

                </div>
                <!--/row-->
                <div class="row">
<!--                  <div class="col-md-6">
                    <div class="form-group row">
                      <label class="control-label text-right col-md-3">Has SKUs:</label>
                      <div class="col-md-9">
                        <label for="has_skus_yes">
                          <input name="has_skus" type="radio" class="form-check-inline" value="yes"  v-model="inventory.has_skus" id="has_skus_yes" /> Yes
                        </label>
                        <label for="has_skus_no">
                          <input name="has_skus" type="radio" class="form-check-inline" value="no"  v-model="inventory.has_skus" id="has_skus_no" /> No
                        </label>
                      </div>
                    </div>
                  </div>-->
                  <div class="col-md-6">
                    <div class="form-group row">
                      <label class="control-label text-right col-md-3">Warehouse:</label>
                      <div class="col-md-9">
                        <select  class="form-control custom-select" v-model="inventory.warehouse" id="warehouse">
                          <option value="">-- Select Warehouse --</option>
                          <option v-for="warehouse in warehouses" :value="warehouse.id"> {{ warehouse.name }}</option>
                        </select>
                      </div>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group row">
                      <label class="control-label text-right col-md-3">Pack Size:</label>
                      <div class="col-md-9">
                        <input required type="text" class="form-control" placeholder="" v-model="inventory.pack_size" id="pack_size">
                      </div>
                    </div>
                  </div>


                </div>
                <div class="row" v-if="inventory.has_skus == 'no'">

                  <div class="col-md-6" >
                    <div class="form-group row">
                      <label class="control-label text-right col-md-3">Reorder Level:</label>
                      <div class="col-md-9">
                        <input required type="text" class="form-control" placeholder="" v-model="inventory.reorder_level" id="reorder_level">

                      </div>
                    </div>
                  </div>

                  <div class="col-md-6" >
                    <div class="form-group row">
                      <label class="control-label text-right col-md-3">Opening Stock:</label>
                      <div class="col-md-9">
                        <input required type="text" class="form-control" placeholder="" v-model="inventory.opening_stock" id="opening_stock">
                      </div>
                    </div>
                  </div>

                </div>

                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group row">
                      <label class="control-label text-right col-md-3">Unit of Measure:</label>
                      <div class="col-md-9">
                        <select class="form-control" v-model="inventory.uom">
                          <option :value="uom.id" v-for="uom in uoms">{{ uom.name }}</option>
                        </select>
                      </div>
                    </div>
                    <div class="form-group row" v-if="inventory.has_skus == 'no'">
                      <label class="control-label text-right col-md-3">Product Code:</label>
                      <div class="col-md-9">
                        <input class="form-control" v-model="inventory.product_code" />
                      </div>
                    </div>
                    <div class="form-group row" v-if="inventory.has_skus == 'no'">
                      <label class="control-label text-right col-md-3">Cost (USD):</label>
                      <div class="col-md-9">
                        <input class="form-control" v-model="inventory.cost" />
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group row">
                      <label class="control-label text-right col-md-3">Description:</label>
                      <div class="col-md-9">
                        <textarea class="form-control" rows="5" v-model="inventory.description" id="description"></textarea>
                      </div>
                    </div>
                  </div>

                </div>

                <div class="row mt-2">
                  <div class="col-md-4"></div>
                  <div class="col-md-4">
                    <label><strong>Attach LPO / Invoice</strong></label> <br/>

                    <file-pond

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

                <!--<div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Brand:</label>
                            <div class="col-md-9">
                                <select required class="form-control custom-select" name="brand" id="brand">
                                    <option value="">&#45;&#45; Select  &#45;&#45;</option>
                                    <option v-for="brand in brands" :value="brand.id"> {{ brand.brand_name }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Category:</label>
                            <div class="col-md-9">
                                <select required class="form-control custom-select" name="category" id="category">
                                    <option value="">&#45;&#45; Select  &#45;&#45;</option>
                                    <option v-for="category in categories" :value="category.id"> {{ category.category_name }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>-->
              </div>
          </div>
        </div>

        <div class="card " v-if="inventory.has_skus == 'yes'">
            <div class="card-header bg-info">
              <h4 class="m-b-0 text-white">SKUs</h4>
            </div>
            <div class="card-body">
              <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Material No</th>
                        <th>Item Name</th>
                        <th>Qty</th>
                    </tr>
                </thead>
                <tbody>
                <tr v-for="(sku,index) in inventory.skus" >
                  <td>
                    <div style="width: 100%;" class="form-group">
                      <input v-model="sku.product_code" type="text" class="form-control" />
                    </div>
                  </td>
                  <td>
                    <div style="width: 100%;" class="form-group">
                      <input v-model="sku.name" type="text" class="form-control" />
                    </div>
                  </td>
                  <td>
                    <div style="width: 100%;" class="form-group">
                      <input v-model="sku.qty" type="text" class="form-control" />
                    </div>
                  </td>

                  <td style="padding: 10px;">
                    <button  v-on:click="deleteRow(index)" type="button" class="btn btn-danger btn-circle btn-lg"><i class="fa fa-times"></i> </button>
                  </td>
                </tr>
                </tbody>
              </table>

              <div class="row">
                <div class="col-md-12">
                  <button class="btn btn-info float-right" type="button" v-on:click="addNewRow"> Add an Item </button>
                </div>
              </div>

            </div>
        </div>
        <hr>
        <div class="form-actions">
          <div class="row">
            <div class="col-md-12">
              <button type="submit" class="btn btn-success pull-right">Submit</button>

            </div>
          </div>
        </div>

      </form>
    </div>
</template>

<script>

import Loading from 'vue-loading-overlay';
import 'vue-loading-overlay/dist/vue-loading.css';
import {SweetModal} from "sweet-modal-vue";
import Multiselect from "vue-multiselect";
import DatePicker from "vue2-datepicker";

    export default {
        name: 'create-inventory-item-form',
        data: () => ({
            warehouses:[],
            inventory_groups:[],
            selected_currency:"KES",

            categories:[],
            brands:[],
            uoms:[],
          isLoading: false,
          fullPage: true,
          myFiles:[],
            inventory:{
              product_code:"",
              cost:"",
              inventory_item:"",
              inventory_group:"",
              opening_stock:"",
              reorder_level:"",
              warehouse:"",
              uom:"",
              has_skus:"no",
              skus:[],

              pack_size:""
            },
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getWarehouses();
            this.getInventoryGroups();
            this.getCategories();
            this.getBrands();
            this.getUoMs();
        },
        methods:{

          createNewItem(){
            let self = this;

            this.isLoading = true;

            axios.post('/createNewItem', this.inventory).then(function (response){

              self.isLoading = false;

              if(response.data.status_code == 200){

                self.$toastr.s("Success");

                location.replace("/inventory");

              }
              else{
                self.$toastr.e(response.data.message);

              }

            })
                .catch(function (error) {

                  self.isLoading = false;

                  self.$toastr.e("An error occurred. Please try again");
                });
          },

          deleteRow(index) {
            this.inventory.skus.splice(index, 1);
          },

          addNewRow(){

            this.inventory.skus.push({
              product_code:"",
              name: null,
              qty:0,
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
            getCategories(){
                var self = this;

                axios.get('/getCategories')
                    .then(
                        function(response){


                            self.categories = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            getBrands(){
                var self = this;

                axios.get('/getBrands')
                    .then(
                        function(response){


                            self.brands = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
        },
      components: {
        Loading
      },
    }
</script>
