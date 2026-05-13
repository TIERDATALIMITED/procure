<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

        <div class="row">
                <div class="col-md-4">
                    <div class="input-group mb-3">
                        <input type="text" autocomplete="off" class="form-control" placeholder="Search Inventory Item" v-model="search_item" name="search"  />
                        <div class="input-group-append">
                            <vue-ladda @click="searchItem" :loading="loading"  data-style="slide-left" button-class="btn btn-success">Search</vue-ladda>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">

                </div>
        </div>
        <table  class="table color-table primary-table table-hover table-bordered">
            <thead>
                <tr>
                    <th >Item Name</th>
                    <th >SKU</th>
                    <th >Available Stock</th>
                    <th>Expiry date</th>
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
                    {{ inventory_item.available_stock }}
                </td>
                <td>
                    {{ inventory_item.expiration_date }}
                </td>

                <td class="center">
                    <a @click="openIssueItemModal(inventory_item)" data-original-title="Issue item"  data-toggle="tooltip" data-placement="top" class="btn btn-warning"> <i style="color:#fff;" class="fa fa-check-circle"></i> </a>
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

        <sweet-modal ref="newIssueEntry" :title="'Issue - '+inventory_item.item_name" >

            <form method="post" v-on:submit.prevent="issueItem" action="#" >

                <input type="hidden" name="_token" :value="csrf" />

                <input type="hidden" name="item_id" :value="inventory_item.item_id" />
                <input type="hidden" name="item_name" :value="inventory_item.item_name" />

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label">User Type:</label> <br/>
                            <select v-model="user_type" class="form-control" name="user_type">
                                <option selected value="guest">Patient</option>
                                <option value="employee">Staff</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <hr/>
                    </div>
                </div>


                <div class="row" v-if="user_type == 'guest'">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label">Age:</label> <br/>
                            <select class="form-control" name="age" v-model="age">
                                <option value="Below 18">Below 18</option>
                                <option value="Above 18">Above 18</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label">Gender:</label> <br/>
                            <select class="form-control" name="gender" v-model="gender">
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row" v-if="user_type == 'guest'">
                    <div class="col-md-12">
                        <hr/>
                    </div>
                </div>

                <div class="row" v-if="user_type == 'guest'">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label">Patient Name</label> <br/>
                            <input  type="text" class="form-control" placeholder="" v-model="patient_name" name="patient_name" id="patient_name" />
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label">Hospital No.</label> <br/>
                            <input  type="text" class="form-control" placeholder="" v-model="hospital_no" name="hospital_no" id="hospital_no" />
                        </div>
                    </div>
                </div>

                <div class="row" v-if="user_type == 'employee'">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label">Select Employee</label> <br/>

                            <select name="employee_id" class="form-control" v-model="employee_id">
                                <option selected value=""> -- Select -- </option>
                                <option v-for="employee in employees" :value="employee.id" > {{ employee.full_name }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row" v-show="user_type != ''">
                    <div class="col-md-12">
                        <hr/>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-5">
                        <div class="form-group row">
                            <label class="control-label">Quantity issued:</label> <br/>
                            <input required type="text" class="form-control" placeholder="" autocomplete="off" v-model="quantity_issued" name="quantity_issued" id="quantity_issued">
                        </div>
                    </div>
                    <div class="col-md-2">

                    </div>
                    <div class="col-md-5">
                        <div class="form-group row">
                            <label class="control-label">Date of issue:</label> <br/>
                            <input autocomplete="off" type="text" class="form-control filter-dates" id="date_issued" v-model="date_issued" placeholder="mm/dd/yyyy" name="date_issued" >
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

    import VueLadda from 'vue-ladda';
    import {SweetModal} from 'sweet-modal-vue';
    import Toastr from 'vue-toastr';
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    require('vue-toastr/src/vue-toastr.scss');

    Vue.use(Toastr);

    Vue.component('vue-ladda', VueLadda);

    export default {
        name: 'department-inventory-items',
        data: () => ({
            patient_name:"",
            age:"",
            gender:"",
            isLoading: false,
            fullPage: true,
            hospital_no:"",
            user_type:"",
            quantity_issued:"",
            date_issued:"",
            employee_id:"",
            inventory_items: [],
            inventory_item: {
                name:""
            },
            loading:false,
            search_item:"",
            employees:[],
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
        mounted(){
            this.getInventoryItems(this.pagination.current_page);
            this.getDepartmentEmployees();
        },
        methods:{
            openIssueItemModal(item){
                this.inventory_item = item;

                this.$refs.newIssueEntry.open();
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

                axios.get('/getDepartmentInventoryItems?page='+page)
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

            getDepartmentEmployees(){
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

            issueItem(){

                let self = this;

                self.$refs.newIssueEntry.close();

                self.isLoading = true;

                axios.post('/issueDepartmentItem',{
                    user_type:self.user_type,
                    item_id: self.inventory_item.item_id,
                    quantity_issued:self.quantity_issued,
                    employee_id:self.employee_id,
                    date_issued:self.date_issued,
                    hospital_no:self.hospital_no,
                    age: self.age,
                    gender: self.gender,
                    patient_name: self.patient_name

                }).then(function (response){

                    self.isLoading = false;

                    if(response.data.status_code == 200){
                        self.$toastr.s("Success");

                        self.getInventoryItems(self.pagination.current_page);
                        self.getDepartmentEmployees();
                    }
                    else{
                        self.$toastr.e(response.data.message);
                    }
                }).catch(function (error) {

                    self.$toastr.e("An error occurred. Please try again.");
                })
            },

            searchItem(){
                var self = this;


                self.loading = true;

                if(self.search_item != 'search_item'){


                    let search_item = "";

                    if(self.search_item.trim() == ""){
                         search_item = "no_term";
                    }
                    else{
                        search_item = self.search_item.trim();
                    }

                    axios.get('/searchDepartmentInventoryItem/'+search_item+"?page="+this.pagination.current_page)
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
