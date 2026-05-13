<template>
    <div >

        <hr/>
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
            <div class="col-md-6">

                <br/>
                <div class="row" style="padding: 15px;">
                    <div class="form-group col-md-8">
                        <input type="text" autocomplete="off" class="form-control" placeholder="Search Item" v-model="search_item" name="search"  />
                    </div>

                    <div class="col-md-4">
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
                    <th >Available Stock</th>
                    <th >Reorder Level</th>
                    <th >Date Added</th>
                    <th >Warehouse</th>
                    <th >Actions</th>
                </tr>
            </thead>
            <tbody>
            <tr v-for="inventory_item in inventory_items"  >
                <td>
                    <a style="text-decoration: underline;" :href="'/editPharmacyItem/'+inventory_item.id">{{ inventory_item.item_name }}</a>
                </td>
                <td>
                    {{ inventory_item.product_code }}
                </td>
                <td>
                    {{ inventory_item.opening_stock }}
                </td>
                <td>
                    {{ inventory_item.available_balance }}
                </td>
                <td>
                    {{ inventory_item.reorder_level }}
                </td>
                <td>
                    {{ inventory_item.created_at }}
                </td>
                <td>
                    {{ inventory_item.name }}
                </td>

                <td class="center">
                    <a data-original-title="Edit Details" :href="'/editPharmacyItem/'+inventory_item.id"  data-toggle="tooltip" data-placement="top" class="btn btn-success"> <i style="color:#fff;" class="fa fa-edit"></i> </a>
                    <a @click="issueItem(inventory_item)" data-original-title="Issue item"  data-toggle="tooltip" data-placement="top" class="btn btn-warning"> <i style="color:#fff;" class="fa fa-check-circle"></i> </a>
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

        <sweet-modal ref="newIssueEntry" >

            <div class="row">
                <div class="col-md-12">
                    <strong> Issue  {{ inventory_item.item_name}} </strong>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <hr/>
                </div>
            </div>

            <form method="post" action="/issuePharmacyItem" >

                <input type="hidden" name="_token" :value="csrf" />

                <input type="hidden" name="item_id" :value="inventory_item.id" />
                <input type="hidden" name="item_name" :value="inventory_item.item_name" />


                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label">User Type:</label> <br/>
                            <select v-model="user_type" class="form-control" name="user_type">
                                <option selected value="Guest">Patient</option>
                                <option value="Staff">Staff</option>
                            </select>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-md-12">
                        <hr/>
                    </div>
                </div>

                <div class="row" v-if="user_type == 'Guest'">
                    <div class="col-md-5">
                        <div class="form-group row">
                            <label class="control-label">Hospital No.</label> <br/>
                            <input  type="text" class="form-control" placeholder="" name="hospital_no" id="hospital_no" required />
                        </div>
                    </div>
                    <div class="col-md-2">

                    </div>
                    <div class="col-md-5">

                    </div>
                </div>

                <div class="row" v-if="user_type == 'Staff'">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label">Select Employee</label> <br/>

                            <select name="employee_id" class="form-control">
                                <option selected value=""> -- Select -- </option>
                                <option v-for="employee in employees" :value="employee.id" > {{ employee.full_name }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <hr/>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-5">
                        <div class="form-group row">
                            <label class="control-label">Quantity Issued:</label> <br/>
                            <input required type="text" class="form-control" placeholder="" name="quantity_issued" id="quantity_issued">
                        </div>
                    </div>
                    <div class="col-md-2">

                    </div>
                    <div class="col-md-5">
                        <div class="form-group row">
                            <label class="control-label">Date Issued:</label> <br/>
                            <input type="text" class="form-control mydatepicker" id="date_issued" placeholder="mm/dd/yyyy" name="date_issued" >
                        </div>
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
                            <button type="submit" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Issue Item </button>
                        </div>
                    </div>
                </div>
            </form>


        </sweet-modal>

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
        name: 'purchase-orders',
        data: () => ({
            user_type: "Guest",
            inventory_items: [],
            employees:[],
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
            this.getInventoryItems(this.pagination.current_page);
            this.getEmployees();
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


                axios.get('/getPharmacyInventoryItems?page='+page)
                    .then(
                        function(response){

                            self.inventory_items = response.data.data.data;
                            self.pagination =  response.data.pagination;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },

            getEmployees(){
                var self = this;

                axios.get('/getEmployees')
                    .then(
                        function(response){

                            self.employees = response.data;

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

                    axios.get('/searchPharmacyItem/'+search_item+"/"+from_date+"/"+to_date+"?page="+this.pagination.current_page)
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
                    self.$toastr.e("Select dates or enter search item");
                }
            },
            changePage: function (page) {
                this.pagination.current_page = page;
                this.getInventoryItems(this.pagination.current_page);
            },

            issueItem(item){
                this.inventory_item = item;

                this.$refs.newIssueEntry.open();
            }
        },
        components:{
            SweetModal,
            'vue-ladda': VueLadda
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
