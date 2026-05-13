<template>
    <div >


        <loading :active.sync="isLoading"
                 :can-cancel="false"

                 :is-full-page="fullPage"></loading>

        <ul class="nav nav-pills" role="tablist">
            <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#active" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Active </span></a> </li>
            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#archived" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Archived</span></a> </li>
            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#pending_approval" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Pending Approvals</span></a> </li>
            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#supplier_prequalification" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Supplier Pre-qualification</span></a> </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane active" id="active" role="tabpanel">
                <div class="p-20">

                    <div class="row">
                        <div class="col-md-4">
                            <div class="input-group mb-3">
                                <input @keyup.enter="searchSupplier" type="text" autocomplete="off" class="form-control" placeholder="Search by name" v-model="search_term" name="search"  />
                                <div class="input-group-append">
                                    <button style="background-color: #3e59b0;" @click="searchSupplier" class="btn btn-info" type="button"> <i style="font-size: 15px;" class="fa fa-search fa-2x"></i> </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">

                        </div>
                        <div class="col-md-2" style="margin-top: 10px;">
<!--                            <a href="/createSupplier" class="btn waves-effect waves-light btn-sm btn-danger">Add New Supplier</a>-->
                             <a href="/exportSuppliers" class="btn waves-effect waves-light btn-sm btn-success">Export Suppliers</a>

                        </div>
                    </div>

                    <v-card>
                        <v-data-table
                                v-model="selected"
                                :headers="headers"
                                :items="suppliers"
                                item-key="id"
                                select-all
                                :rows-per-page-items="rowsPerPageItems"
                        >
                            <template slot="items" slot-scope="props">
                                <td>
                                    <v-checkbox
                                            v-model="props.selected"
                                            primary
                                            hide-details
                                    ></v-checkbox>
                                </td>
                                <td>
                                    <a style="text-decoration: underline;" :href="'/supplierProfile/'+props.item.id">{{ props.item.supplier_name }}</a>
                                </td>

                                <td>{{ props.item.email_address }}</td>

                                <td>
                                    <ul v-if="props.item.departments.length > 0">
                                        <li v-for="department in props.item.departments">{{ department.department_name}}</li>
                                    </ul>
                                    <h5 v-else>All</h5>
                                </td>

                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Action
                                        </button>
                                        <div class="dropdown-menu">
                                            <a :href="'/editSupplier/'+props.item.id"  class="dropdown-item">Edit</a>
                                            <a href="#" @click="enrollAsUser(props.item)"  class="dropdown-item">Enroll as user</a>
                                            <a @click="deleteSupplier(props.item)" class="dropdown-item">Archive</a>
                                            <a :href="'/viewSupplierDocuments/'+props.item.id"  v-if="permissions.includes('company admin')" class="dropdown-item">View Supplier Documents</a>
                                        </div>
                                    </div>
                                </td>
                            </template>
                        </v-data-table>
                    </v-card>
                    <nav style="margin-top: 20px;">
                        <ul class="pagination justify-content-center">
                            <li v-if="pagination.current_page > 1" class="page-item"><a @click.prevent="changePage(pagination.current_page - 1)" class="page-link" href="#">Previous</a></li>
                            <li v-for="page in pagesNumber"
                                v-bind:class="[ page == isActived ? 'active' : '']" class="page-item"><a @click.prevent="changePage(page)" class="page-link" href="#">{{ page }}</a></li>
                            <li v-if="pagination.current_page < pagination.last_page"  class="page-item"><a  @click.prevent="changePage(pagination.current_page + 1)"class="page-link" href="#">Next</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
            <div class="tab-pane  p-20" id="archived" role="tabpanel">
                <v-card>
                    <v-data-table
                            v-model="selected"
                            :headers="headers"
                            :items="archivedSuppliers"
                            item-key="id"
                            select-all
                            :rows-per-page-items="rowsPerPageItems"
                    >
                        <template slot="items" slot-scope="props">
                            <td>
                                <v-checkbox
                                        v-model="props.selected"
                                        primary
                                        hide-details
                                ></v-checkbox>
                            </td>
                            <td>
                                <a style="text-decoration: underline;" :href="'/editSupplier/'+props.item.id">{{ props.item.supplier_name }}</a>
                            </td>


                            <td>
                                <ul v-if="props.item.departments.length > 0">
                                    <li v-for="department in props.item.departments">{{ department.department_name}}</li>
                                </ul>
                                <h5 v-else>All</h5>
                            </td>

                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Action
                                    </button>
                                    <div class="dropdown-menu">
                                        <a :href="'/editSupplier/'+props.item.id"  class="dropdown-item">Edit</a>
                                        <a @click="openRestoreSupplierModal(props.item)" class="dropdown-item">De-archive</a>
                                    </div>
                                </div>
                            </td>
                        </template>
                    </v-data-table>
                </v-card>
                <nav style="margin-top: 20px;">
                    <ul class="pagination justify-content-center">
                        <li v-if="paginationArchived.current_page > 1" class="page-item"><a @click.prevent="changePageArchived(paginationArchived.current_page - 1)" class="page-link" href="#">Previous</a></li>
                        <li v-for="page in pagesNumberArchived" v-bind:class="[ page == isActivedArchived ? 'active' : '']" class="page-item"><a @click.prevent="changePageArchived(page)" class="page-link" href="#">{{ page }}</a></li>
                        <li v-if="paginationArchived.current_page < paginationArchived.last_page"  class="page-item"><a  @click.prevent="changePageArchived(paginationArchived.current_page + 1)"class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>
            <div class="tab-pane  p-20" id="pending_approval" role="tabpanel">
                <v-card>
                    <v-data-table
                            v-model="selected"
                            :headers="headers_pending_suppliers"
                            :items="pending_suppliers"
                            item-key="id"
                            select-all
                            :rows-per-page-items="rowsPerPageItems"
                    >
                        <template slot="items" slot-scope="props">
                            <td>
                                <v-checkbox
                                        v-model="props.selected"
                                        primary
                                        hide-details
                                ></v-checkbox>
                            </td>
                            <td>
                                <a style="text-decoration: underline;" :href="'/supplier/'+props.item.id">{{ props.item.supplier_name }}</a>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Action
                                    </button>
                                    <div class="dropdown-menu">
                                        <a :href="'/supplier/'+props.item.id"  class="dropdown-item">View</a>
                                        <a @click="openApproveSupplierModal(props.item)" class="dropdown-item">Approve</a>
                                        <a @click="openDeclineSupplierModal(props.item)" class="dropdown-item">Decline</a>
                                    </div>
                                </div>
                            </td>
                        </template>
                    </v-data-table>
                </v-card>
                <nav style="margin-top: 20px;">
                    <ul class="pagination justify-content-center">
                        <li v-if="paginationArchived.current_page > 1" class="page-item"><a @click.prevent="changePageArchived(paginationArchived.current_page - 1)" class="page-link" href="#">Previous</a></li>
                        <li v-for="page in pagesNumberArchived" v-bind:class="[ page == isActivedArchived ? 'active' : '']" class="page-item"><a @click.prevent="changePageArchived(page)" class="page-link" href="#">{{ page }}</a></li>
                        <li v-if="paginationArchived.current_page < paginationArchived.last_page"  class="page-item"><a  @click.prevent="changePageArchived(paginationArchived.current_page + 1)"class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>
            <div class="tab-pane  p-20" id="supplier_prequalification" role="tabpanel">

                <div class="row">

                    <div class="col-md-10">

                    </div>
                    <div class="col-md-2" style="margin-top: 10px;">
                        <a href="/createSupplierPRQ" class="btn waves-effect waves-light btn-block btn-danger">Add New</a>
                    </div>
                </div>

                <br/>
                
                <v-card>
                    <v-data-table
                            v-model="selected"
                            :headers="headers_supplier_prequalification"
                            :items="pre_qualification_notices"
                            item-key="id"
                            :rows-per-page-items="rowsPerPageItems"
                    >
                        <template slot="items" slot-scope="props">
                            <td>
                                <a style="text-decoration: underline;" :href="'/prequalificationDetails/'+props.item.id">{{ props.item.name }}</a>
                            </td>
                            <td>
                               {{ props.item.start_date }} - {{ props.item.closing_date  }}
                            </td>
                            <td>
                               KES. {{ props.item.fees }}
                            </td>
                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Action
                                    </button>
                                    <div class="dropdown-menu">
                                      <a :href="'/editSupplierPRQ/'+props.item.id" class="dropdown-item">Edit</a>
                                        <a href="#" class="dropdown-item">Delete</a>


                                    </div>
                                </div>
                            </td>
                        </template>
                    </v-data-table>
                </v-card>
                <nav style="margin-top: 20px;">
                    <ul class="pagination justify-content-center">
                        <li v-if="paginationArchived.current_page > 1" class="page-item"><a @click.prevent="changePageArchived(paginationArchived.current_page - 1)" class="page-link" href="#">Previous</a></li>
                        <li v-for="page in pagesNumberArchived" v-bind:class="[ page == isActivedArchived ? 'active' : '']" class="page-item"><a @click.prevent="changePageArchived(page)" class="page-link" href="#">{{ page }}</a></li>
                        <li v-if="paginationArchived.current_page < paginationArchived.last_page"  class="page-item"><a  @click.prevent="changePageArchived(paginationArchived.current_page + 1)"class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>
        </div>


        <sweet-modal ref="deletesupplierentry" icon="warning" >

            <div class="row">
                <div class="col-md-12">
                    Add '{{ supplier.supplier_name }}' to archive, confirm?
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
                        <button v-on:click="confirmDelete" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue </button>
                    </div>
                </div>
            </div>


        </sweet-modal>

        <sweet-modal ref="confirmSupplierApproval"  icon="warning" >

            <div class="row">
                <div class="col-md-12">
                    Confirm '{{ supplier.supplier_name }}'  addition to supplier's database?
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
                        <button v-on:click="confirmApproval" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue </button>
                    </div>
                </div>
            </div>

        </sweet-modal>

        <sweet-modal ref="confirmSupplierEnrollment"  icon="warning" >

            <div class="row">
                <div class="col-md-12">
                    Please confirm '{{ supplier.supplier_name }}' enrollment as a user to the system ?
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
                        <button v-on:click="confirmSupplierEnrollment" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Continue </button>
                    </div>
                </div>
            </div>

        </sweet-modal>

        <sweet-modal ref="declineSupplierApproval"  v-on:submit.prevent="declineSupplierApproval"  title="Decline supplier addition" >

            <form method="post" >
                <div class="row">
                    <div class="col-md-12">

                        <div class="form-group">
                            <label>Add comments</label> <br/>
                        <textarea style="width: 100%;" rows="8" class="form-control" v-model="comments" required>

                        </textarea>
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
                            <button type="submit" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Submit </button>
                        </div>
                    </div>
                </div>
            </form>

        </sweet-modal>

        <sweet-modal ref="restoreSupplier" icon="warning" >

            <div class="row">
                <div class="col-md-12">
                    Restore back <strong> '{{ supplier.supplier_name}}' </strong>?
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
                        <button v-on:click="confirmRestoreSupplier" style="border: none;background-color: #00c4f6;" class="btn btn-success" > Confirm </button>
                    </div>
                </div>
            </div>

        </sweet-modal>

        <sweet-modal ref="successRestoreSupplier" icon="success">
            Supplier restored successfully.
        </sweet-modal>

        <sweet-modal ref="successApprovedSupplier" icon="success">
            Supplier approved.
        </sweet-modal>

        <sweet-modal ref="successdeletedsupplierentry" icon="success">
            Supplier archived
        </sweet-modal>

        <sweet-modal ref="errorMessage" icon="danger">
            {{ errorMessage }}
        </sweet-modal>
    </div>
</template>

<script>
    import {SweetModal} from 'sweet-modal-vue'
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    export default {
        name: 'suppliers',
        data: () => ({
            errorMessage:"",
            comments:"",
            selected:[],
            permissions:[],
            isLoading: false,
            fullPage: true,
            rowsPerPageItems: [50, 100, 150, 200],
            headers: [
                { text: 'Supplier Name', value: 'name' , sortable: false},
                { text: 'Email Address', value: 'email_address' , sortable: false},
                { text: 'Department', value: 'licences' , sortable: false},
                { text: 'Options', value: 'options' , sortable: false}
            ],
            headers_pending_suppliers: [
                { text: 'Supplier Name', value: 'name' , sortable: false},
                { text: 'Options', value: 'options' , sortable: false}
            ],
            headers_supplier_prequalification: [
                { text: 'Name', value: 'name' , sortable: false},
                { text: 'Duration', value: 'duration' , sortable: false},
                { text: 'Fees per category', value: 'fees' , sortable: false},
                { text: 'Options', value: 'options' , sortable: false}
            ],
            pre_qualification_notices:[],
            suppliers: [],
            archivedSuppliers:[],
            pending_suppliers:[],
            supplier: {},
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
            search_term:"",
            company:{
                id:""
            },
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getSuppliers(this.pagination.current_page);
            this.getArchivedSuppliers(this.paginationArchived.current_page);
            this.getPendingSuppliers();
            this.getSupplierPrequalifications();
            this.getCurrentCompany();
            this.getPermissions();
        },
        methods:{
            getCurrentCompany(){
                let self = this;


                axios.get('/getCurrentCompany')
                    .then(
                        function(response){

                            self.company = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            getSupplierPrequalifications(){

                let self = this;

                this.isLoading = true;

                axios.get('/getSupplierPrequalifications')
                    .then(
                        function(response){

                            self.isLoading = false;

                            self.pre_qualification_notices = response.data;


                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            enrollAsUser(supplier){
                this.supplier = supplier;
                this.$refs.confirmSupplierEnrollment.open();
            },
            confirmSupplierEnrollment(){
               let self = this;

                this.isLoading = true;

                this.$refs.confirmSupplierEnrollment.close();


                let user = {
                    phone_number:"N/A",
                    landing_page:"Purchase Requests",
                    first_name:this.supplier.supplier_name,
                    last_name:"N/A",
                    email_address:this.supplier.email_address,
                    password:"password",
                    roles:["Supplier"],
                    approval_limit:0,
                    departments:[],
                    department_type:"all"
                };

                axios.post('/createEmployee', user).then(function (response) {

                    self.isLoading = false;

                    if(response.data.status_code == 200){
                        self.$toastr.s("Success! Supplier enrolled successfully.");
                    }
                    else{
                        self.$toastr.e(response.data.message);
                    }

                })
                    .catch(function (error) {

                        self.isLoading = false;

                        self.$toastr.e("An error occurred. Please try again later");

                        console.log(error);
                    });
            },
            searchSupplier(){
                let self = this;

                this.isLoading = true;

                axios.get('/searchSupplier/'+this.search_term+"?page=1")
                    .then(function (response){

                        self.isLoading = false;

                        self.suppliers = response.data.data;
                        self.pagination =  response.data.pagination;


                })
                    .catch(function (error) {
                        self.$refs.errordeleteduserentry.open();
                    });
            },
            openRestoreSupplierModal(supplier){
                this.supplier = supplier;
                this.$refs.restoreSupplier.open();
            },
            openApproveSupplierModal(supplier){
                this.supplier = supplier;
                this.$refs.confirmSupplierApproval.open();
            },
            openDeclineSupplierModal(supplier){
                this.supplier = supplier;
                this.$refs.declineSupplierApproval.open();
            },
            confirmRestoreSupplier(){

                var self = this;

                this.$refs.restoreSupplier.close();

                axios.post('/restoreSupplier', this.supplier).then(function (response){


                    if(response.data.status_code == 200){

                        self.$refs.successRestoreSupplier.open();

                        location.replace("/allSuppliers");

                    }
                    else{
                        self.$refs.errordeleteduserentry.open();
                    }



                })
                    .catch(function (error) {
                        self.$refs.errordeleteduserentry.open();
                    });
            },
            changePage: function (page) {
                this.pagination.current_page = page;
                this.getSuppliers(this.pagination.current_page);
            },
            changePageArchived: function (page) {
                this.paginationArchived.current_page = page;
                this.getArchivedSuppliers(this.paginationArchived.current_page);
            },
            confirmDelete(){
                let self = this;

                this.isLoading = true;

                this.$refs.deletesupplierentry.close();

                axios.post('/deleteSupplier', {
                    supplier_id: this.supplier.id
                }).then(function (response) {

                        self.isLoading = false;

                        if(response.data.statusCode == 200){
                            self.$refs.successdeletedsupplierentry.open();

                            location.replace("/allSuppliers");
                        }

                    })
                    .catch(function (error) {

                        self.isLoading = false;

                        console.log(error);
                    });

            },
            confirmApproval(){
                let self = this;

                this.isLoading = true;

                this.$refs.confirmSupplierApproval.close();

                axios.post('/approveSupplier', this.supplier).then(function (response) {



                    self.isLoading = false;

                    if(response.data.status_code == 200){
                        self.$refs.successApprovedSupplier.open();

                        location.replace("/allSuppliers");
                    }
                    else{
                        self.errorMessage = response.data.message;
                        self.$refs.errorMessage.open();
                    }

                })
                    .catch(function (error) {

                        self.isLoading = false;

                        console.log(error);
                    });

            },

            declineSupplierApproval(){
                let self = this;

                this.isLoading = true;

                this.$refs.declineSupplierApproval.close();

                this.supplier.comments = this.comments;

                axios.post('/declineSupplier', this.supplier).then(function (response) {

                    self.isLoading = false;

                    if(response.data.statusCode == 200){
                        self.$refs.successdeletedsupplierentry.open();

                        location.replace("/allSuppliers");
                    }

                })
                    .catch(function (error) {

                        self.isLoading = false;

                        console.log(error);
                    });
            },
            getSuppliers(page){
                let self = this;

                this.isLoading = true;

                axios.get('/getSuppliersJson?page='+page)
                    .then(
                        function(response){

                            self.isLoading = false;

                            self.suppliers = response.data.data;
                            self.pagination =  response.data.pagination;


                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            getPendingSuppliers(){
                let self = this;

                this.isLoading = true;

                axios.get('/getPendingSuppliersJson')
                    .then(
                        function(response){

                            self.isLoading = false;

                            self.pending_suppliers = response.data;


                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            getArchivedSuppliers(page){
                var self = this;

                axios.get('/getArchivedSuppliers?page='+page)
                    .then(
                        function(response){

                            self.archivedSuppliers = response.data.data;
                            self.paginationArchived =  response.data.pagination;



                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            deleteSupplier(supplier){
                this.$refs.deletesupplierentry.open();

                this.supplier = supplier;
            },
            getPermissions(){
                let self = this;

                //this.isLoading = true;

                axios.get('/getUserPermissions')
                    .then(function (response){

                        self.isLoading = false;

                        self.permissions = response.data.permissions;

                        self.modules = response.data.modules;




                        self.view_landing_page = response.data.view_landing_page;

                    })
                    .catch(function (error) {
                        self.loading = false;
                        self.$toastr.e("An error occurred. Please try again");
                    });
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
