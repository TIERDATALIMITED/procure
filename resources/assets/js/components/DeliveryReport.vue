<template>
  <div >

    <loading :active.sync="isLoading"
             :can-cancel="false"
             :is-full-page="fullPage"></loading>

    <div>
      <div class="row" style="margin-top: 10px;">
        <div class="col-md-12">
           <h2>Delivery Report</h2>
        </div>
      </div>

      <div class="row" style="margin-top: 10px;">
        <div class="col-md-4">
          <date-picker   style="width: 100%;" :lang="lang" v-model="start_date" valueType="format" :first-day-of-week="1"></date-picker>
          <date-picker   style="width: 100%;" :lang="lang" v-model="end_date" valueType="format" :first-day-of-week="1"></date-picker>
        </div>
        <div>
          <button class="btn btn-danger" @click="filterInventory"> Filter </button>
        </div>
        <div class="col-md-6">
          <a style="margin-right:20px;" href="/exportInventoryItems" class="btn waves-effect waves-light  btn-success pull-right"><i class="fa fa-copy"></i> Export Data</a> &nbsp;&nbsp;
        </div>
      </div>

      <br/>

      <v-data-table
          :headers="headers"
          :items="inventory_items"
          item-key="id"
          :rows-per-page-items="rowsPerPageItems"
      >
        <template slot="items" slot-scope="props">

          <td>
            {{ props.item.product_code }}
          </td>

          <td>
            {{ props.item.item_name }}
          </td>

          <td>
            {{ props.item.available_balance }}
          </td>
          <td>
            {{ props.item.warehouse }}
          </td>
          <td>
            {{ props.item.pack_size }}
          </td>


        </template>
      </v-data-table>

      <div class="row" style="margin-bottom: 50px;">
        <div class="col-md-12 pull-right">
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





  </div>
</template>

<script>

import VueLadda from 'vue-ladda';
import DatePicker from 'vue2-datepicker';
import 'vue2-datepicker/index.css';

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
    start_date:"all",
    end_date:"all",
    headers: [
      { text: 'Product Code', value: 'credit_limit' , sortable: false},
      { text: 'Product', value: 'name' , sortable: false},
      { text: 'Available Stock', value: 'email' , sortable: false},
      { text: 'Warehouse', value: 'email' , sortable: false},
      { text: 'Pack Size', value: 'email' , sortable: false}

    ],
    rowsPerPageItems: [50, 100, 150, 200],
    inventory_group_id:"",
    inventory_groups:[],
    new_stock:{
      item_id:"",
      quantity:"",
      attached_files:[],
      current_stock:""
    },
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
    myFiles:[],
    error_message:"",
    csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
  }),
  mounted() {
    this.getInventoryItems();
  },
  methods:{
    filterInventory(){
      var self = this;

      axios.get('/filterDeliveredInventory/'+this.start_date+"/"+this.end_date)
          .then(
              function(response){
                self.inventory_items = response.data
              }
          )
          .catch(
              function(error){
                console.log(error);
              });
    },
    getInventoryItems(){
      var self = this;

      axios.get('/getInventoryItems?page='+this.pagination.current_page)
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
    changePage: function (page) {
      this.pagination.current_page = page;
      this.getInventoryItems(this.pagination.current_page);
    }
  },
  components:{
    'vue-ladda': VueLadda,
    SweetModal,
    Loading,
    DatePicker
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
