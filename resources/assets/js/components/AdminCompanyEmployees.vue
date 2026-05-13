<template>
    <div>
        <loading :active.sync="isLoading" :can-cancel="false" :is-full-page="fullPage"></loading>

        <ul class="nav nav-pills" role="tablist">
            <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#active" role="tab"><span
                        class="hidden-sm-up"><i class="ti-home"></i></span> <span class="hidden-xs-down">Active</span></a>
            </li>
            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#archived" role="tab"><span
                        class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Archived</span></a>
            </li>
            <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#license" role="tab"><span
                        class="hidden-sm-up"><i class="ti-user"></i></span> <span class="hidden-xs-down">Licensed
                        Users</span></a> </li>
        </ul>
        <!-- Tab panes -->
        <div class="tab-content">
            <div class="tab-pane active" id="active" role="tabpanel">
                <div class="p-20">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="input-group mb-3">
                                <input @keyup.enter="searchItem" type="text" autocomplete="off" class="form-control"
                                    placeholder="Search by name" v-model="search_item" name="search" />
                                <div class="input-group-append">
                                    <button style="background-color: #3e59b0;" @click="searchItem" class="btn btn-info"
                                        type="button"> <i style="font-size: 15px;" class="fa fa-search fa-2x"></i> </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8" style="margin-top: 10px;">
                            <!-- <a href="/createEmployee" class="btn waves-effect waves-light float-right btn-danger"><i class="fa fa-plus-circle"></i> Add New Employee</a> -->
                            <a href="/exportEmployees"
                                class="btn waves-effect waves-light float-right btn-success ml-5 mr-5"><i
                                    class="fa fa-file-excel-o"></i> Export</a>
                        </div>
                    </div>
                    <v-card>
                        <v-data-table :headers="headers" :items="users" item-key="id"
                            :rows-per-page-items="rowsPerPageItems">
                            <template slot="items" slot-scope="props">

                                <td>
                                    <a style="text-decoration: underline;" :href="'/editEmployee/' + props.item.id">{{
                                        props.item.full_name }}</a>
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
                                        <li v-for="department in props.item.departments">{{ department.department_name }}
                                        </li>
                                    </ul>
                                    <h5 v-else>All</h5>
                                </td>
                                <td>
                                    {{ props.item.approval_limit }}
                                </td>
                                <!--                                <td>
                                    {{ props.item.sign_in_method }}
                                </td>-->
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-primary dropdown-toggle btn-sm"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Action
                                        </button>
                                        <div class="dropdown-menu">
                                            <!-- <a :href="'/editEmployee/'+props.item.id"  class="dropdown-item">Edit</a> -->
                                            <a @click="openUpdateExpiryModal(props.item)" class="dropdown-item">Update
                                                expiry</a>
                                            <a @click="openResetPasswordModal(props.item)" class="dropdown-item">Reset
                                                password</a>
                                            <!-- <a @click="deleteUser(props.item)" class="dropdown-item">Archive</a> -->
                                        </div>
                                    </div>
                                </td>
                            </template>
                        </v-data-table>
                    </v-card>
                    <nav style="margin-top: 20px;">
                        <ul class="pagination justify-content-center">
                            <li v-if="pagination.current_page > 1" class="page-item"><a
                                    @click.prevent="changePage(pagination.current_page - 1)" class="page-link"
                                    href="#">Previous</a></li>
                            <li v-for="page in pagesNumber" v-bind:class="[page == isActived ? 'active' : '']"
                                class="page-item"><a @click.prevent="changePage(page)" class="page-link" href="#">{{ page
                                }}</a></li>
                            <li v-if="pagination.current_page < pagination.last_page" class="page-item"><a
                                    @click.prevent="changePage(pagination.current_page + 1)" class="page-link"
                                    href="#">Next</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
            <div class="tab-pane  p-20" id="archived" role="tabpanel">
                <v-card>
                    <v-data-table :headers="headers_archived" :items="users_archived" item-key="id"
                        :rows-per-page-items="rowsPerPageItems">
                        <template slot="items" slot-scope="props">
                            <td>
                                <a style="text-decoration: underline;" :href="'/editEmployee/' + props.item.id">{{
                                    props.item.full_name }}</a>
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
                                    <li v-for="department in props.item.departments">{{ department.department_name }}</li>
                                </ul>
                                <h5 v-else>All</h5>
                            </td>
                            <td>
                                {{ props.item.approval_limit }}
                            </td>
                            <!-- <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Action
                                    </button>
                                    <div class="dropdown-menu">
                                        <a @click="restoreUserModal(props.item)" class="dropdown-item">Restore</a>
                                    </div>
                                </div>
                            </td> -->

                        </template>
                    </v-data-table>
                </v-card>
                <nav style="margin-top: 20px;">
                    <ul class="pagination justify-content-center">
                        <li v-if="paginationArchived.current_page > 1" class="page-item"><a
                                @click.prevent="changePageArchived(paginationArchived.current_page - 1)" class="page-link"
                                href="#">Previous</a></li>
                        <li v-for="page in pagesNumberArchived" v-bind:class="[page == isActivedArchived ? 'active' : '']"
                            class="page-item"><a @click.prevent="changePageArchived(page)" class="page-link" href="#">{{
                                page }}</a></li>
                        <li v-if="paginationArchived.current_page < paginationArchived.last_page" class="page-item"><a
                                @click.prevent="changePageArchived(paginationArchived.current_page + 1)" class="page-link"
                                href="#">Next</a></li>
                    </ul>
                </nav>
            </div>
            <div class="tab-pane p-20" id="license" role="tabpanel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="col-md-8" style="margin-top: 10px;">
                        <a href="/admin/createAdminLicensedUser"
                            class="btn waves-effect waves-light float-right btn-success ml-5 mr-5">
                            <i class="fa fa-file-plus-o"></i> Add New License User
                        </a>
                    </div>
                </div>
                <v-card>
                    <v-data-table :headers="headers_license" :items="licensed_users" item-key="id"
                        :rows-per-page-items="rowsPerPageItems">
                        <template slot="items" slot-scope="props">
                            <td>
                                {{ props.item.full_name }}
                            </td>
                            <td>
                                {{ props.item.email_address }}
                            </td>
                            <td>
                                {{ props.item.phone_number }}
                            </td>
                            <td>
                                {{ props.item.status }}
                            </td>   
                            <td>
                                {{ props.item.created_at }}
                            </td>
                            <td>
                                {{ props.item.expiry }}
                            </td> 
                            <td>
                                {{ props.item.user_type }}
                            </td>                        
                        </template>
                    </v-data-table>
                </v-card>
                <nav style="margin-top: 20px;">
                    <ul class="pagination justify-content-center">
                        <li v-if="paginationLicensedUsers.current_page > 1" class="page-item"><a
                                @click.prevent="changePageLicensedUsers(paginationLicensedUsers.current_page - 1)" class="page-link"
                                href="#">Previous</a></li>
                        <li v-for="page in pagesNumberLicensed" v-bind:class="[page == isActivedLicensed ? 'active' : '']"
                            class="page-item"><a @click.prevent="changePageLicensedUsers(page)" class="page-link" href="#">{{
                                page }}</a></li>
                        <li v-if="paginationLicensedUsers.current_page < paginationLicensedUsers.last_page" class="page-item"><a
                                @click.prevent="changePageLicensedUsers(paginationLicensedUsers.current_page + 1)" class="page-link"
                                href="#">Next</a></li>
                    </ul>
                </nav>
            </div>

        </div>







        <sweet-modal ref="deleteuserentry" icon="warning">


            <div class="row">
                <div class="col-md-12">
                    Delete <strong> {{ user.full_name }} </strong> from the system, confirm?
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <hr />
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button v-on:click="confirmDelete" style="border: none;background-color: #00c4f6;"
                            class="btn btn-success">Delete Employee </button>
                    </div>
                </div>
            </div>


        </sweet-modal>

        <sweet-modal ref="accountExpiry">




        </sweet-modal>

        <v-dialog v-model="accountExpiry" persistent max-width="600px">

            <div style="background-color: #fff;" class="p-5">
                <div class="row mb-4">
                    <div class="col-md-12">
                        <h3>Update expiry</h3>
                    </div>
                </div>

                <div class="row">
                    <label class="control-label text-right col-md-3 col-md-offset-3"><b>Expiry Date</b></label>
                    <div class="col-md-4">
                        <date-picker style="width: 100%;z-index: 1000;" :lang="lang" v-model="expiry_date"
                            valueType="format" :first-day-of-week="1"></date-picker>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <hr />
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div style="text-align: center;">
                            <button v-on:click="confirmExpiryUpdate" style="border: none;background-color: #00c4f6;"
                                class="btn btn-success">Confirm </button>
                        </div>
                    </div>
                </div>
            </div>

        </v-dialog>
        <sweet-modal ref="resetPassword" icon="warning">

            <div class="row">
                <div class="col-md-12">
                    Reset password for <strong> {{ user.full_name }} </strong>?
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <hr />
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button v-on:click="confirmResetPassword" style="border: none;background-color: #00c4f6;"
                            class="btn btn-success"> Confirm </button>
                    </div>
                </div>
            </div>

        </sweet-modal>
        <sweet-modal ref="restoreUser" icon="warning">

            <div class="row">
                <div class="col-md-12">
                    Restore back <strong> {{ user.full_name }}'s account </strong>?
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <hr />
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div style="text-align: center;">
                        <button v-on:click="confirmRestoreUser" style="border: none;background-color: #00c4f6;"
                            class="btn btn-success"> Confirm </button>
                    </div>
                </div>
            </div>

        </sweet-modal>
        <sweet-modal ref="successdeleteduserentry" icon="success">
            Employee deleted from system.
        </sweet-modal>
        <sweet-modal ref="successPasswordReset" icon="success">
            Password reset was successful.
        </sweet-modal>
        <sweet-modal ref="successRestoreUser" icon="success">
            Employee restored successfully.
        </sweet-modal>
        <sweet-modal ref="errordeleteduserentry" icon="error">
            An error occurred. Please try again
        </sweet-modal>
    </div>
</template>

<script>
import { SweetModal } from 'sweet-modal-vue';
import Loading from 'vue-loading-overlay';
import 'vue-loading-overlay/dist/vue-loading.css';
import DatePicker from 'vue2-datepicker';
import 'vue2-datepicker/index.css';

export default {
    name: 'employees',
    data: () => ({
        accountExpiry: false,
        expiry_date: "",
        lang: {
            days: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
            months: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            pickers: ['next 7 days', 'next 30 days', 'previous 7 days', 'previous 30 days'],
            placeholder: {
                date: 'Select Date',
                dateRange: 'Select Date Range'
            }
        },
        users: [],
        users_archived: [],
        licensed_users: [],
        headers: [
            { text: 'Name', value: 'name', sortable: false },
            { text: 'Email', value: 'email', sortable: false },
            { text: 'Role', value: 'role', sortable: false },
            { text: 'Department', value: 'department', sortable: false },
            { text: 'Approval limit', value: 'approval_limit', sortable: false },
            { text: 'Options', value: 'options', sortable: false }
        ],
        headers_archived: [
            { text: 'Name', value: 'name', sortable: false },
            { text: 'Email', value: 'email', sortable: false },
            { text: 'Role', value: 'role', sortable: false },
            { text: 'Department', value: 'department', sortable: false },
            { text: 'Approval limit', value: 'approval_limit', sortable: false },
            // { text: 'Options', value: 'options' , sortable: false}
        ],
        headers_license: [
            { text: 'Name', value: 'name', sortable: false },
            { text: 'Email', value: 'email', sortable: false },
            { text: 'Phone Number', value: 'phone_number', sortable: false },
            { text: 'Status', value: 'status', sortable: false },
            { text: 'Date Created', value: 'created_at', sortable: false },
            { text: 'Expiry', value: 'expiry', sortable: false },
            { text: 'User Type', value: 'user_type', sortable: false },
            // { text: 'Approval limit', value: 'approval_limit' , sortable: false},
            // { text: 'Options', value: 'options' , sortable: false}
        ],
        selected: [],
        isLoading: false,
        fullPage: true,
        rowsPerPageItems: [50, 100, 150, 200],
        user: {},
        username: "",
        search_item: "",
        loading: false,
        pagination: {
            total: 0,
            per_page: 2,
            from: 1,
            to: 0,
            current_page: 1
        },
        paginationArchived: {
            total: 0,
            per_page: 2,
            from: 1,
            to: 0,
            current_page: 1
        },
        paginationLicensedUsers: {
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
        this.getEmployeesAdmin(this.pagination.current_page);
        this.getArchivedEmployeesAdmin(this.pagination.current_page);
        this.getAdminLicensedUsersPaginated(this.pagination.current_page);
        // this.getEmployees(this.pagination.current_page);
        // this.getArchivedEmployees(this.paginationArchived.current_page)
    },
    methods: {
        restoreUserModal(user) {
            this.user = user;
            this.$refs.restoreUser.open();
        },

        openUpdateExpiryModal(user) {
            this.user = user;
            this.accountExpiry = true;
            //this.$refs.accountExpiry.open();
        },
        openResetPasswordModal(user) {
            this.user = user;
            this.$refs.resetPassword.open();
        },

        openaddlicensedusermodal() {
            this.$refs.addlicenseduser.open();
        },

        searchItem() {
            var self = this;





            if (self.search_item != 'search_item') {

                self.isLoading = true;


                let search_item = "";

                if (self.search_item.trim() == "") {
                    search_item = "no_term";
                }
                else {
                    search_item = self.search_item.trim();
                }

                axios.get('/searchEmployee/' + search_item + "?page=" + this.pagination.current_page)
                    .then(
                        function (response) {

                            console.log(response.data);

                            self.isLoading = false;

                            self.users = response.data.data;
                            //self.pagination =  response.data.pagination;

                        }
                    )
                    .catch(
                        function (error) {

                            self.isLoading = false;

                        });
            }
            else {
                self.$toastr.e("Select dates or enter search items");
            }
        },
        changePage: function (page) {
            this.pagination.current_page = page;
            this.getEmployeesAdmin(this.pagination.current_page);
        },
        changePageArchived: function (page) {
            this.paginationArchived.current_page = page;
            this.getArchivedEmployeesAdmin(this.paginationArchived.current_page);
        },
        changePageLicensedUsers: function (page) {
            this.paginationLicensedUsers.current_page = page;
            this.getAdminLicensedUsersPaginated(this.paginationLicensedUsers.current_page);
        },

        confirmExpiryUpdate() {
            var self = this;

            this.accountExpiry = false;

            this.isLoading = true;



            axios.post('/updateAccountExpiry', {
                email: this.user.email_address,
                expiry: this.expiry_date
            }).then(function (response) {
                self.isLoading = false;

                if (response.data.status_code == 200) {
                    self.$toastr.s("Success");
                    //location.replace("/employees");
                }
                else {
                    self.$toastr.e(response.data.message);
                }

            })
                .catch(function (error) {
                    console.log(error);
                    self.$refs.errordeleteduserentry.open();
                });

        },
        confirmDelete() {
            var self = this;

            this.$refs.deleteuserentry.close();

            axios.post('/deleteEmployee', {
                user_id: self.user.id
            }).then(function (response) {


                if (response.data.status_code == 200) {
                    self.$refs.successdeleteduserentry.open();
                    location.replace("/employees");
                }
                else {
                    self.$refs.errordeleteduserentry.open();
                }



            })
                .catch(function (error) {
                    console.log(error);
                    self.$refs.errordeleteduserentry.open();
                });

        },
        confirmResetPassword() {

            var self = this;

            this.$refs.resetPassword.close();

            axios.post('/admin/resetEmployeePasswordAdmin', this.user).then(function (response) {


                if (response.data.status_code == 200) {

                    self.$refs.successPasswordReset.open();
                }
                else {
                    self.$refs.errordeleteduserentry.open();
                }



            })
                .catch(function (error) {
                    self.$refs.errordeleteduserentry.open();
                });
        },
        confirmRestoreUser() {

            var self = this;

            this.$refs.restoreUser.close();

            axios.post('/restoreUser', this.user).then(function (response) {


                if (response.data.status_code == 200) {

                    self.$refs.successRestoreUser.open();

                    location.replace("/employees");

                }
                else {
                    self.$refs.errordeleteduserentry.open();
                }



            })
                .catch(function (error) {
                    self.$refs.errordeleteduserentry.open();
                });
        },
        getEmployeesAdmin(page) {
            var self = this;

            axios.get('/admin/getEmployeesAdmin?page=' + page)
                .then(
                    function (response) {

                        self.users = response.data.data;
                        self.pagination = response.data.pagination;

                    }
                )
                .catch(
                    function (error) {
                        console.log(error);
                    });
        },

        getAdminLicensedUsersPaginated(page) {
            var self = this;

            axios.get('/admin/getAdminLicensedUsersPaginated?page=' + page)
                .then(
                    function (response) {

                        self.licensed_users = response.data.data;
                        self.pagination = response.data.pagination;

                    }
                )
                .catch(
                    function (error) {
                        console.log(error);
                    });
        },
        getArchivedEmployeesAdmin(page) {
            var self = this;

            axios.get('/admin/getArchivedEmployeesAdmin?page=' + page)
                .then(
                    function (response) {

                        self.users_archived = response.data.data;
                        self.paginationArchived = response.data.pagination;

                    }
                )
                .catch(
                    function (error) {
                        console.log(error);
                    });
        },
        deleteUser(user) {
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
        isActivedLicensed: function () {
            return this.paginationLicensedUsers.current_page;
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
        },
        pagesNumberLicensed: function () {
            if (!this.paginationLicensedUsers.to) {
                return [];
            }
            var from = this.paginationLicensedUsers.current_page - this.offset;
            if (from < 1) {
                from = 1;
            }
            var to = from + (this.offset * 2);
            if (to >= this.paginationLicensedUsers.last_page) {
                to = this.paginationLicensedUsers.last_page;
            }
            var pagesArray = [];
            while (from <= to) {
                pagesArray.push(from);
                from++;
            }
            return pagesArray;
        }
    },
    components: {
        SweetModal,
        Loading,
        DatePicker
    }
}
</script>
<style type="text/css">
.v-datatable__actions {
    display: none;
}

.v-datatable thead {
    background-color: #3e59b0;
}

table.v-table thead th {
    color: #fff;
    font-weight: 700;
    font-size: 1em;
}

.nav-pills .nav-link.active,
.nav-pills .show>.nav-link {
    background-color: #3e59b0;
    color: #fff;
}

.nav-pills .nav-link {
    border-radius: 0px;
}

.nav-pills ul li a {
    color: #fff;
}

.theme--light.v-table thead th {
    color: #fff;
}
</style>
