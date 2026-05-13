<template>
  <div >

    <loading :active.sync="isLoading"
             :can-cancel="false"
             :is-full-page="fullPage"></loading>

    <div>
      <div class="row" style="margin-top: 10px;">
        <div class="col-md-8">
           <h2>Stock Report</h2>
        </div>
        <div class="col-md-8">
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
    this.getInventoryGroups();
  },
  methods:{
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
    saveAttachments(){

      this.$refs.addStock.close();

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
              self.new_stock.attached_files.push(
                  {
                    fileUrl:response.data.fileUrl,
                    fileName:response.data.fileName,
                    fileSize:response.data.fileSize
                  }
              );

              if(self.myFiles.length == self.new_stock.attached_files.length){
                self.isLoading = false;
                self.updateStock();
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
        this.updateStock()
      }

    },
    updateStock(){


      this.isLoading = true;

      let self = this;

      console.log(this.new_stock);


      axios.post('/addStock', this.new_stock).then(function (response){

        self.isLoading = false;

        if(response.data.status_code == 200){
          self.$toastr.s("Success! Stock updated.");

          self.getInventoryItems();
        }
        else{
          self.error_message = response.data.message;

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
      this.new_stock.item_id = inventory_item.id;
      this.new_stock.current_stock = inventory_item.available_balance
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
