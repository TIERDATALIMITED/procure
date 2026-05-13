<template>
    <div >
        <loading :active.sync="isLoading"
                 :can-cancel="false"

                 :is-full-page="fullPage"></loading>

      <ul class="nav nav-pills " role="tablist">

        <li class="nav-item"> <a style="font-weight: 700;font-size:1.2em;" class="nav-link" href="/inventory" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Inventory items</span></a> </li>
        <li class="nav-item"> <a style="font-weight: 700;font-size:1.2em;" class="nav-link "   href="customers" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Customers</span></a> </li>
        <li class="nav-item"> <a style="font-weight: 700;font-size:1.2em;"   class="nav-link" href="/inventory_requests" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Loading Orders</span></a> </li>
        <li class="nav-item"> <a style="font-weight: 700;font-size:1.2em;" class="nav-link active" data-toggle="tab"  href="#invoice" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Invoice</span></a> </li>
        <li class="nav-item"> <a style="font-weight: 700;font-size:1.2em;" class="nav-link"  href="/low_inventory_items" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Low inventory items</span></a> </li>
      </ul>
        <!-- Tab panes -->
        <div class="tab-content">
            <div class="tab-pane active" id="invoice" role="tabpanel">
                <div class="p-20">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="input-group mb-3">
                                <input @keyup.enter="searchItem" type="text" autocomplete="off" class="form-control" placeholder="Search by name" v-model="search_item" name="search"  />
                                <div class="input-group-append">
                                    <button style="background-color: #3e59b0;" @click="searchItem" class="btn btn-info" type="button"> <i style="font-size: 15px;" class="fa fa-search fa-2x"></i> </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8" style="margin-top: 10px;">
                            <a href="#" class="btn waves-effect waves-light float-right btn-danger" @click="openCustomerModal"><i class="fa fa-plus-circle"></i> Add New </a>

                        </div>
                    </div>
                    <v-card>
                        <v-data-table
                                :headers="headers"
                                :items="users"
                                item-key="id"
                                :rows-per-page-items="rowsPerPageItems"
                        >
                            <template slot="items" slot-scope="props">

                                <td>
                                    <a style="text-decoration: underline;" :href="'/editEmployee/'+props.item.id">{{ props.item.full_name }}</a>
                                </td>
                                <td>
                                    {{ props.item.email_address }}
                                </td>
                                <td>
                                    <ul v-if="props.item.roles.length > 0">
                                        <li v-for="role in props.item.roles"> {{ role.role }} </li>
                                    </ul>

                                    <div v-else>
                                        Super admin
                                    </div>
                                </td>


                                <td>
                                    <ul v-if="props.item.departments.length > 0">
                                        <li v-for="department in props.item.departments">{{ department.department_name}}</li>
                                    </ul>
                                    <h5 v-else>All</h5>
                                </td>
                                <td>
                                    {{ props.item.approval_limit }}
                                </td>
                                <td>
                                    {{ props.item.sign_in_method }}
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Action
                                        </button>
                                        <div class="dropdown-menu">
                                            <a href="#"  class="dropdown-item">Edit</a>

                                        </div>
                                    </div>
                                </td>
                            </template>
                        </v-data-table>
                    </v-card>

                </div>
            </div>


        </div>

        <sweet-modal ref="customer" title="Add customer" >
            <div class="row">
                <div class="col-md-12">
                   <div class="form-group mb-2">
                     <label>Name of company:</label> <br/>
                     <input type="text" class="form-control"  />
                   </div>
                  <div class="form-group mb-2">
                    <label>Phone Number:</label> <br/>
                    <input type="text" class="form-control"  />
                  </div>
                  <div class="form-group mb-2">
                    <label>Signed Account Opening Form:</label> <br/>
                    <input type="file" class="form-control"  />
                  </div>
                  <div class="form-group mb-2">
                    <label>Certificate of incorporation:</label> <br/>
                    <input type="file" class="form-control"  />
                  </div>
                  <div class="form-group mb-2">
                    <label>Company's list of directors:</label> <br/>
                    <textarea class="form-control" style="width: 100%" rows="6">

                    </textarea>
                  </div>
                  <div class="form-group mb-2">
                    <label>Credit Limit:</label> <br/>
                    <input type="text" class="form-control"  />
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
                        <button style="border: none;background-color: #00c4f6;" class="btn btn-success" >Submit </button>
                    </div>
                </div>
            </div>


        </sweet-modal>

    </div>
</template>

<script>
    import {SweetModal} from 'sweet-modal-vue';
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    export default {
        name: 'employees',
        data: () => ({
            users: [],
            users_archived:[],
            headers: [
                { text: 'Invoice #', value: 'name' , sortable: false},
                { text: 'Invoice Amount', value: 'email' , sortable: false},
                { text: 'Amount Paid', value: 'email' , sortable: false},
                { text: 'Balance', value: 'role' , sortable: false},
                { text: 'Invoice Date', value: 'role' , sortable: false},
                { text: 'Customer', value: 'role' , sortable: false},
                { text: 'Due Date', value: 'role' , sortable: false},
                { text: 'Status', value: 'status' , sortable: false},
                { text: 'Options', value: 'options' , sortable: false}
            ],
            selected:[],
            isLoading: false,
            fullPage: true,
            rowsPerPageItems: [50, 100, 150, 200],
            user: {},
            username: "",
            search_item:"",
            loading:false,
            pagination: {
                total: 0,
                per_page: 2,
                from: 1,
                to: 0,
                current_page: 1
            },
            paginationArchived:{
                total: 0,
                per_page: 2,
                from: 1,
                to: 0,
                current_page: 1
            },
            offset: 4,
            offsetArchived: 4,
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            //this.getEmployees(this.pagination.current_page);
            //this.getArchivedEmployees(this.paginationArchived.current_page)
        },
        methods:{
            openCustomerModal(){
                this.$refs.customer.open();
            },
            openResetPasswordModal(user){
                this.user = user;
                this.$refs.resetPassword.open();
            },
            searchItem(){
                var self = this;





                if(self.search_item != 'search_item'){

                    self.isLoading = true;


                    let search_item = "";

                    if(self.search_item.trim() == ""){
                        search_item = "no_term";
                    }
                    else{
                        search_item = self.search_item.trim();
                    }

                    axios.get('/searchEmployee/'+search_item+"?page="+this.pagination.current_page)
                        .then(
                            function(response){

                                console.log(response.data);

                                self.isLoading = false;

                                self.users = response.data.data ;
                                //self.pagination =  response.data.pagination;

                            }
                        )
                        .catch(
                            function(error){

                                self.isLoading = false;

                            });
                }
                else{
                    self.$toastr.e("Select dates or enter search items");
                }
            },
            changePage: function (page) {
                this.pagination.current_page = page;
                this.getEmployees(this.pagination.current_page);
            },
            changePageArchived: function (page) {
                this.paginationArchived.current_page = page;
                this.getArchivedEmployees(this.paginationArchived.current_page);
            },
            confirmDelete(){
                var self = this;

                this.$refs.deleteuserentry.close();

                axios.post('/deleteEmployee', {
                    user_id: self.user.id
                }).then(function (response){


                        if(response.data.status_code == 200){
                            self.$refs.successdeleteduserentry.open();
                            location.replace("/employees");
                        }
                        else{
                            self.$refs.errordeleteduserentry.open();
                        }



                    })
                    .catch(function (error) {
                        console.log(error);
                        self.$refs.errordeleteduserentry.open();
                    });

            },
            confirmResetPassword(){

                var self = this;

                this.$refs.resetPassword.close();

                axios.post('/resetEmployeePassword', this.user).then(function (response){


                    if(response.data.status_code == 200){

                        self.$refs.successPasswordReset.open();
                    }
                    else{
                        self.$refs.errordeleteduserentry.open();
                    }



                })
                    .catch(function (error) {
                        self.$refs.errordeleteduserentry.open();
                    });
            },
            confirmRestoreUser(){

                var self = this;

                this.$refs.restoreUser.close();

                axios.post('/restoreUser', this.user).then(function (response){


                    if(response.data.status_code == 200){

                        self.$refs.successRestoreUser.open();

                        location.replace("/employees");

                    }
                    else{
                        self.$refs.errordeleteduserentry.open();
                    }



                })
                    .catch(function (error) {
                        self.$refs.errordeleteduserentry.open();
                    });
            },
            getEmployees(page){
                var self = this;

                axios.get('/getEmployeesPaginated?page='+page)
                    .then(
                        function(response){

                            self.users = response.data.data;
                            self.pagination =  response.data.pagination;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            getArchivedEmployees(page){
                var self = this;

                axios.get('/getArchivedEmployees?page='+page)
                    .then(
                        function(response){

                            self.users_archived = response.data.data;
                            self.paginationArchived =  response.data.pagination;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            deleteUser(user){
                this.$refs.deleteuserentry.open();

                this.user = user;

            }
        },
        computed: {
            isActived: function () {
                return this.pagination.current_page;
            },
            isActivedArchived: function () {
                return this.paginationArchived.current_page;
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
            },
            pagesNumberArchived: function () {
                if (!this.paginationArchived.to) {
                    return [];
                }
                var from = this.paginationArchived.current_page - this.offsetArchived;
                if (from < 1) {
                    from = 1;
                }
                var to = from + (this.offset * 2);
                if (to >= this.paginationArchived.last_page) {
                    to = this.paginationArchived.last_page;
                }
                var pagesArray = [];
                while (from <= to) {
                    pagesArray.push(from);
                    from++;
                }
                return pagesArray;
            }
        },
        components:{
            SweetModal,
            Loading
        }
    }
</script>
<style type="text/css">
    .v-datatable__actions{
        display:none;
    }
    .v-datatable thead{
        background-color: #3e59b0;
    }

    table.v-table thead th{
        color:#fff;
        font-weight: 700;
        font-size: 1em;
    }

    .nav-pills .nav-link.active, .nav-pills .show>.nav-link{
        background-color:#3e59b0;
        color:#fff;
    }

    .nav-pills .nav-link{
        border-radius: 0px;
    }

    .nav-pills ul li a{
        color:#fff;
    }

    .theme--light.v-table thead th{
        color:#fff;
    }

</style>
