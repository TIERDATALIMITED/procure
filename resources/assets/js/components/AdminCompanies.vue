<template>
    <div>
        <loading :active.sync="isLoading" :can-cancel="false" :is-full-page="fullPage"></loading>

        <div class="row">
            <div class="col-md-12">
                <a @click="addNewCompany" style="margin-bottom: 10px;color: #fff;" class="btn btn-danger pull-right"> Add
                    New Company</a>
            </div>
        </div>

        <v-card>
            <v-data-table :headers="headers" :items="companies" item-key="id" :rows-per-page-items="rowsPerPageItems">
                <template slot="items" slot-scope="props">
                    <td>
                        <a target="_blank" :href="'/switch/' + props.item.id">{{ props.item.company_name }}</a>
                    </td>
                    <td>
                        {{ props.item.no_of_employees }}
                    </td>

                    <td>
                        <span v-if="props.item.account_status == 'active'" class="label label-success"> Active </span>
                        <span v-else class="label label-danger"> Disabled </span>
                    </td>
                    <td class="center">
                        <button v-if="props.item.account_status == 'active'" @click="openDisableAccountModal(props.item)"
                            class="btn waves-effect waves-light btn-sm btn-danger"> Disable Account </button>

                        <button v-else @click="openActivateAccountModal(props.item)"
                            class="btn waves-effect waves-light btn-sm btn-success"> Activate Account </button>


                    </td>
                    <td>
                        <button @click="getCompanyEmployees(props.item.id)"
                            class="btn waves-effect waves-light btn-sm btn-info"> View Users </button>
                    </td>
                </template>
            </v-data-table>
        </v-card>
        <sweet-modal ref="activateAccount" :title="'Activate ' + company.company_name">
            <form action="#" class="form-horizontal" v-on:submit.prevent="activateCompany" method="post">
                <input type="hidden" name="_token" :value="csrf" />

                <div class="row">
                    <div class="col-md-12">
                        Please confirm company activation?
                    </div>
                </div>
                <hr>
                <div class="form-actions">
                    <div class="row">
                        <div class="col-md-12">

                            <button type="submit" class="btn btn-success pull-right">Confirm</button>

                        </div>
                    </div>
                </div>
            </form>
        </sweet-modal>
        <sweet-modal ref="disableAccount" :title="'Disable ' + company.company_name">
            <form action="#" class="form-horizontal" v-on:submit.prevent="disableCompany" method="post">
                <input type="hidden" name="_token" :value="csrf" />

                <div class="row">
                    <div class="col-md-12">
                        Are you sure you wish to continue with this action?
                    </div>
                </div>
                <hr>
                <div class="form-actions">
                    <div class="row">
                        <div class="col-md-12">

                            <button type="submit" class="btn btn-success pull-right">Confirm</button>

                        </div>
                    </div>
                </div>
            </form>
        </sweet-modal>
        <sweet-modal ref="createCompany" title="Create New Company">
            <form action="#" class="form-horizontal" v-on:submit.prevent="validateBeforeSubmit" method="post">
                <input type="hidden" name="_token" :value="csrf" />
                <div class="form-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="control-label">Company Name:</label> <br />
                                <div>
                                    <input autocomplete="off" v-model="company_name" v-validate="'required'"
                                        name="company_name" type="text" class="form-control" placeholder="" />
                                    <span class="label label-danger">{{ errors.first('company_name') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <hr>
                <div class="form-actions">
                    <div class="row">
                        <div class="col-md-12">

                            <button type="submit" class="btn btn-success pull-right">Save</button>

                        </div>
                    </div>
                </div>
            </form>
        </sweet-modal>
    </div>
</template>

<script>
import { SweetModal } from 'sweet-modal-vue';
import VeeValidate from 'vee-validate';

import Toastr from 'vue-toastr';

require('vue-toastr/src/vue-toastr.scss');
import Loading from 'vue-loading-overlay';
import 'vue-loading-overlay/dist/vue-loading.css';
Vue.use(Toastr);
Vue.use(VeeValidate);

export default {
    name: 'companies',
    data: () => ({
        total_pages: 0,
        current_page: 1,
        rowsPerPageItems: [50, 100, 150, 200],
        headers: [
            { text: 'Company', value: 'phone_number', sortable: false },
            { text: 'No. of users', value: 'name', sortable: false },
            { text: 'Status', value: 'status', sortable: false },
            { text: 'Options', value: 'options', sortable: false },
            {text: 'Users', value: 'users', sortable: false}
        ],

        company_details: {
            name: "",

        },
        company: {},
        companies: [],
        company_id: "",
        isLoading: false,
        fullPage: true,
        company_name: "",
        csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    }),
    mounted() {
        this.getCompanies();
    },
    methods: {
        addNewCompany() {
            this.$refs.createCompany.open();
        },

        disableCompany() {
            let self = this;

            this.$refs.disableAccount.close();

            this.isLoading = true;

            axios.post("/admin/disableCompany", this.company).then(function (response) {
                self.isLoading = false;

                if (response.data.status_code == 200) {
                    self.$toastr.s("Success");

                    self.getCompanies();
                }
                else {
                    self.$toastr.e(response.data.message);
                }
            }).catch(function (error) {
                self.isLoading = false;
                self.$toastr.e("An error occurred. please try again");
            });
        },

        activateCompany() {
            let self = this;

            this.$refs.activateAccount.close();

            this.isLoading = true;

            axios.post("/admin/activateCompany", this.company).then(function (response) {
                self.isLoading = false;

                if (response.data.status_code == 200) {
                    self.$toastr.s("Success");

                    self.getCompanies();
                }
                else {
                    self.$toastr.e(response.data.message);
                }
            }).catch(function (error) {
                self.isLoading = false;
                self.$toastr.e("An error occurred. please try again");
            });
        },

        openDisableAccountModal(company) {
            this.company = company;


            this.$refs.disableAccount.open();
        },

        openActivateAccountModal(company) {
            this.company = company;


            this.$refs.activateAccount.open();
        },


        validateBeforeSubmit() {
            let self = this;

            this.$refs.createCompany.close();

            this.isLoading = true;
            axios.post("/createNewCompany", { company_name: this.company_name })
                .then(function (response) {

                    self.isLoading = false;
                    if (response.data.status_code == 200) {
                        self.$toastr.s("Success");
                    }
                    else {
                        self.$toastr.e(response.data.message);
                    }
                })
                .catch(function (error) {
                    self.isLoading = false;
                    self.$toastr.e("An error occurred. please try again");
                });
        },

        getCompanies() {


            let self = this;

            this.isLoading = true;

            axios.get("/admin/getCompaniesByAccount")
                .then(function (response) {
                    self.isLoading = false;
                    self.companies = response.data;
                })
                .catch(function (error) {
                    self.isLoading = false;
                });
        },

        // getCompanyEmployees(companyId) {
        //     this.isLoading = true;
        //     // localStorage.setItem('company_id', companyId);
        //     axios.get(`/admin/getEmployeesAdminPage/${companyId}`)
        //         .then(response => {
        //             this.isLoading = false;
        //             if (response.data.status_code === 200) {
        //                 // this.employees = response.data.data;
        //                 this.$toastr.s("Success");
        //                 console.log(response.data.data);
        //                 //localStorage.setItem('company_id', companyId); // store company_id to local storage
        //             } else {
        //                 this.$toastr.e(response.data.message);
        //             }
        //         })
        //         .catch(error => {
        //             this.isLoading = false;
        //             this.$toastr.e(error);
        //             console.error(error);
        //         });
        // },
        getCompanyEmployees(companyId) {
            this.isLoading = true;
            // Redirect to the appropriate route with the companyId
            window.location.href = `/admin/getEmployeesAdminPage/${companyId}`;
        },


    },
    components: {
        SweetModal,
        Loading
    }
}
</script>
