<template>
    <div >

        <div class="row">
            <div class="col-md-12">
                <a data-toggle="tooltip" data-placement="top" v-on:click.stop.prevent="exportToExcel()" data-original-title="Export to excel" style="margin-right:30px;"  href="" class="btn waves-effect waves-light btn-info pull-right"><i class="fa fa-file-excel-o"></i> &nbsp;&nbsp; Export to excel </a>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <hr/>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3" >
                <div class="form-group" style="padding: 10px;">
                    <label class="control-label text-right">From (Date):</label> <br/>
                    <input v-model="from_date" type="text" autocomplete="off" class="form-control filter-dates" @blur="setFromDate" ref="from_date" placeholder="" name="from_date" id="from_date" />
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group" style="padding: 10px;">
                    <label class="control-label text-right">To (Date):</label> <br/>
                    <input v-model="to_date" type="text" autocomplete="off" class="form-control filter-dates" @blur="setToDate" ref="to_date" placeholder="" name="to_date" id="to_date" />
                </div>
            </div>
            <div class="col-md-2">

            </div>
            <div class="col-md-4">
                <br/>
                <div class="input-group mb-3">
                    <input type="text" autocomplete="off" class="form-control" placeholder="Search Item" v-model="search_item" name="search"  />
                    <div class="input-group-append">
                        <vue-ladda @click="searchItem" :loading="loading"  data-style="slide-left" button-class="btn-sm btn btn-success">Search</vue-ladda>
                    </div>
                </div>

            </div>
        </div>

        <table  class="table color-table primary-table table-hover table-bordered">
            <thead>
                <tr>
                    <th >SKU</th>
                    <th >Item Name</th>
                    <th >Quantity Issued</th>
                    <th >Employee Name / Hospital No.</th>
                    <th >Date of issue</th>
                </tr>
            </thead>
            <tbody>
            <tr v-for="inventory_item in inventory_items"  >
                <td>
                    {{ inventory_item.product_code}}
                </td>
                <td>
                    {{ inventory_item.item_name  }}
                </td>
                <td>
                    {{ inventory_item.quantity_issued }}
                </td>
                <td>

                    <span v-if="inventory_item.issue_type == 'guest'"> {{ inventory_item.hospital_no }}</span>
                    <span v-else> {{ inventory_item.name }}</span>

                </td>
                <td>
                    {{ inventory_item.date_of_issue }}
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
</template>

<script>
    import {SweetModal} from 'sweet-modal-vue';

    import VueLadda from 'vue-ladda';

    import Toastr from 'vue-toastr';

    require('vue-toastr/src/vue-toastr.scss');

    Vue.use(Toastr);

    Vue.component('vue-ladda', VueLadda);


    export default {
        name: 'department-issues-orders',
        data: () => ({
            inventory_items: [],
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
        },
        methods:{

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

                axios.get('/getDepartmentItemsIssued?page='+page)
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

            exportToExcel(){
                location.replace("exportDepartmentIssuesToExcel");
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

                    axios.get('/searchDepartmentItemIssued/'+search_item+"/"+from_date+"/"+to_date+"?page="+this.pagination.current_page)
                        .then(
                            function(response){

                                self.loading = false;

                                self.inventory_items = response.data.data ;
                                self.pagination =  response.data.pagination;

                            }
                        )
                        .catch(
                            function(error){

                                self.loading = false;

                            });
                }
                else{
                    self.$toastr.e("Select dates or enter search item");
                }
            },

            issueItem(item){
                this.inventory_item = item;

                this.$refs.newIssueEntry.open();
            }
        },
        components:{
            SweetModal,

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
        }
    }
</script>
