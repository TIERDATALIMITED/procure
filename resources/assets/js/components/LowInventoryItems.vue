<template>
    <div >

        <table  class="table color-table primary-table table-hover table-bordered">
            <thead>
            <tr>

                <th >Item Name</th>
                <th >SKU</th>
                <th >Opening Stock</th>
                <th >Available Stock</th>
                <th >Reorder Level</th>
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
                    <button type="button" class="btn btn-sm btn-outline-info">{{ inventory_item.available_balance }}</button>
                </td>
                <td>
                    {{ inventory_item.reorder_level }}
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
            Employee deleted from system.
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

    Vue.component('vue-ladda', VueLadda);

    export default {
        name: 'inventory-items',
        data: () => ({

            inventory_items: [],
            inventory_item: {},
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
            this.getLowInventoryItems(this.pagination.current_page);
        },
        methods:{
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

            getLowInventoryItems(page){
                var self = this;

                axios.get('/getLowInventoryItems?page='+page)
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
            SweetModal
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
