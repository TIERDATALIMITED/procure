<template>
    <div >
        <div class="row">
            <div class="col-md-4">
                <div class="input-group mb-3">
                    <input type="text" autocomplete="off" class="form-control" placeholder="Search by department name" v-model="search_item" name="search"  />
                    <div class="input-group-append">
                        <button style="background-color: #3e59b0;" @click="searchItem" class="btn btn-info" type="button"> <i style="font-size: 15px;" class="fa fa-search fa-2x"></i> </button>
                    </div>
                </div>
            </div>
            <div class="col-md-8" style="margin-top: 10px;">
                <a href="/createDepartment" class="btn waves-effect waves-light pull-right btn-danger"><i class="fa fa-plus-circle"></i> Add New Department</a>
            </div>
        </div>


        <ul class="nav nav-pills" role="tablist">
            <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#active" role="tab"><span class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Active</span></a> </li>
            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#archived" role="tab"><span class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Archived</span></a> </li>
        </ul>
        <!-- Tab panes -->
        <div class="tab-content">
            <div class="tab-pane active p-20" id="active" role="tabpanel">

                <v-card>
                    <v-data-table

                            :headers="headers"
                            :items="departments"
                            item-key="id"
                            :rows-per-page-items="rowsPerPageItems"
                    >
                        <template slot="items" slot-scope="props">
                            <td>
                                {{ props.item.department_id }}
                            </td>
                            <td>
                                <a style="text-decoration: underline;" :href="'editDepartment/'+props.item.department_id">{{ props.item.department_name }}</a>
                            </td>

                            <td>
                                <ul v-if="props.item.department_employees.length > 0">
                                    <li v-for="department_employee in props.item.department_employees"> {{ department_employee.name }} </li>
                                </ul>
                            </td>

                            <td class="center">
                                <a :href="'editDepartment/'+props.item.department_id" data-original-title="Edit Details"  data-toggle="tooltip" data-placement="top" class="btn btn-success"> <i class="fa fa-edit"></i> </a>
                                <button  style="margin-top: 5px;" v-on:click="deleteDepartment(props.item)"  data-toggle="tooltip" data-placement="top"  class="btn btn-info"> <i class="fa fa-trash"></i> </button>
                            </td>
                        </template>
                    </v-data-table>
                </v-card>

                <nav  style="margin-top: 20px;">
                    <ul class="pagination justify-content-center">
                        <li v-if="pagination.current_page > 1" class="page-item"><a @click.prevent="changePage(pagination.current_page - 1)" class="page-link" href="#">Previous</a></li>
                        <li v-for="page in pagesNumber"
                            v-bind:class="[ page == isActived ? 'active' : '']" class="page-item"><a @click.prevent="changePage(page)" class="page-link" href="#">{{ page }}</a></li>
                        <li v-if="pagination.current_page < pagination.last_page"  class="page-item"><a  @click.prevent="changePage(pagination.current_page + 1)"class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>

            </div>
            <div class="tab-pane  p-20" id="archived" role="tabpanel">
                <v-card>
                    <v-data-table
                            v-model="selected"
                            :headers="headers"
                            :items="archivedDepartments"
                            item-key="id"
                            select-all
                            :rows-per-page-items="rowsPerPageItems"
                    >
                        <template slot="items" slot-scope="props">

                            <td>
                                {{ props.item.department_id }}
                            </td>

                            <td>
                                <a style="text-decoration: underline;" :href="'editDepartment/'+props.item.department_id">{{ props.item.department_name }}</a>
                            </td>

                            <td>
                                <ul v-if="props.item.department_employees.length > 0">
                                    <li v-for="department_employee in props.item.department_employees"> {{ department_employee.name }} </li>
                                </ul>
                            </td>

                            <td class="center">
                                <a :href="'editDepartment/'+props.item.department_id" data-original-title="Edit Details"  data-toggle="tooltip" data-placement="top" class="btn btn-success"> <i class="fa fa-edit"></i> </a>
                                <button  style="margin-top: 5px;" v-on:click="deleteDepartment(props.item)"  data-toggle="tooltip" data-placement="top"  class="btn btn-info"> <i class="fa fa-trash"></i> </button>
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






        <sweet-modal ref="deletedepartmententry" icon="warning" >


            <div class="row">
                <div class="col-md-12">
                    Delete <strong> {{ department.department_name}} department </strong> from the system, confirm?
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
                        <button v-on:click="confirmDelete" style="border: none;background-color: #00c4f6;" class="btn btn-success" >Delete Department </button>
                    </div>
                </div>
            </div>


        </sweet-modal>

        <sweet-modal ref="successdeleteddepartmententry" icon="success">
            Department deleted from system.
        </sweet-modal>

        <sweet-modal ref="errordeleteddepartmententry" icon="error">
            An error occurred. Please try again
        </sweet-modal>
    </div>
</template>

<script>
    import {SweetModal} from 'sweet-modal-vue';

    export default {
        name: 'employees',
        data: () => ({
            departments: [],
            archivedDepartments:[],
            department: {},
            department_name: "",
            search_item:"",
            loading:false,
            selected:[],
            rowsPerPageItems: [50, 100, 150, 200],
            headers: [
                { text: 'Department ID', value: 'id', sortable: false },
                { text: 'Department Name', value: 'allocation', sortable: false },
                { text: 'Employees', value: 'requested', sortable: false },
                { text: 'Options', value: 'options' , sortable: false}
            ],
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
            budget_summaries:{
                paid:0,
                approved:0,
                requested:0,
                balance:0
            },
            offset: 4,
            offsetArchived: 4,
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getAllDepartments(this.pagination.current_page);
            this.getArchivedDepartments(this.paginationArchived.current_page);
        },
        methods:{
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

                    axios.get('/searchDepartment/'+search_item+"?page="+this.pagination.current_page)
                        .then(
                            function(response){

                                self.loading = false;

                                self.departments = response.data.data ;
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
                this.getAllDepartments(this.pagination.current_page);
            },
            changePageArchived: function (page) {
                this.paginationArchived.current_page = page;
                this.getArchivedDepartments(this.paginationArchived.current_page);
            },
            confirmDelete(){
                var self = this;

                this.$refs.deletedepartmententry.close();

                axios.post('/deleteDepartment', {
                    department_id: self.department.department_id
                }).then(function (response){

                        if(response.data.statusCode == 200){
                            self.$refs.successdeleteddepartmententry.open();
                            location.replace("/allDepartments");
                        }
                        else{
                            self.$refs.errordeleteddepartmententry.open();
                        }

                    })
                    .catch(function (error) {
                        self.$refs.errordeleteddepartmententry.open();
                    });

            },
            getArchivedDepartments(page){
                var self = this;

                this.isLoading = true;

                axios.get('/getArchivedDepartmentsPaginated?page='+page)
                    .then(
                        function(response){

                            self.isLoading = false;

                            self.archivedDepartments = response.data.data ;
                            self.pagination =  response.data.pagination;

                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            console.log(error);
                        });
            },
            getAllDepartments(page){
                var self = this;

                this.isLoading = true;

                axios.get('/getAllDepartmentsPaginated?page='+page)
                    .then(
                        function(response){

                            self.isLoading = false;
                            self.departments = response.data.data;
                            self.pagination =  response.data.pagination;


                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            console.log(error);
                        });
            },
            deleteDepartment(department){
                this.$refs.deletedepartmententry.open();

                this.department = department;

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
            SweetModal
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
