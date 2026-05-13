<template>
    <div data-app>
        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

        <div class="row">
            <div class="col-md-12">
                <a style="margin-bottom:20px;color:#fff;" @click="openCreateCompanyModal()"  class="btn waves-effect waves-light btn-success pull-right"> <i class="fa fa-plus-circle"></i> Add Account</a>
            </div>
        </div>

        <v-card>
            <v-data-table
                    :headers="headers"
                    :items="accounts"
                    item-key="id"
                    :rows-per-page-items="rowsPerPageItems"
            >
                <template slot="items" slot-scope="props">

                    <td>
                        <a :href="'/super/companies/'+props.item.id">{{ props.item.company_name }}</a>
                    </td>
                    <td>
                        {{ props.item.name }}
                    </td>
                    <td>
                        {{ props.item.phone_number }}
                    </td>
                    <td>{{ props.item.email_address}}</td>

                    <td>
                        <span v-if="props.item.status == 'not active' " class="label label-danger">{{ props.item.order_status }}</span>
                        <span v-if="props.item.status == 'active'" class="label label-success">{{ props.item.status }}</span>
                    </td>

                    <td>
                        {{ props.item.no_of_licences }}
                    </td>

                    <td>
                        {{ props.item.expiry_date }}
                    </td>

                    <td>
                        <div class="btn-group">
                            <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Action
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" @click="openEditModal(props.item)">Edit</a>
                                <a class="dropdown-item">Delete</a>
                            </div>
                        </div>
                    </td>
                </template>
            </v-data-table>
        </v-card>
        <sweet-modal ref="addAccount" title="Add account"  >
            <form action="#" class="form-horizontal" v-on:submit.prevent="validateBeforeSubmit" method="post">
                <input type="hidden" name="_token" :value="csrf" />
                <div class="form-body">
                    <div class="ribbon-wrapper card" style="background-color: #f2f2f2;">
                        <div class="ribbon ribbon-danger"><strong>Account details</strong></div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Representative Name:</label> <br/>
                                    <div >
                                        <input autocomplete="off" v-model="account_details.name" v-validate="'required'" type="text" class="form-control" placeholder=""   />

                                        <span class="label label-danger">{{ errors.first('company_name') }}</span>

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Phone number:</label> <br/>
                                    <div >
                                        <input autocomplete="off" v-model="account_details.phone_number" v-validate="'required'" type="text" class="form-control" placeholder=""   />

                                        <span class="label label-danger">{{ errors.first('domain') }}</span>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Email address:</label> <br/>
                                    <div >
                                        <input autocomplete="off" v-model="account_details.email_address" v-validate="'required'" type="text" class="form-control" placeholder=""   />

                                        <span class="label label-danger">{{ errors.first('company_name') }}</span>

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Account Expiry date:</label> <br/>
                                    <div >
                                        <date-picker style="width: 100%;" :lang="lang" v-model="account_details.expiry_date" valueType="format" :first-day-of-week="1"></date-picker>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Company Name:</label> <br/>
                                    <div >
                                        <input autocomplete="off" v-model="account_details.company_name" v-validate="'required'" type="text" class="form-control" placeholder=""   />

                                        <span class="label label-danger">{{ errors.first('company_name') }}</span>

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">No. of licenses:</label> <br/>
                                    <div >
                                        <input autocomplete="off" v-model="account_details.no_of_licences" v-validate="'required'" type="text" class="form-control" placeholder=""   />

                                        <span class="label label-danger">{{ errors.first('company_name') }}</span>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Sign in method:</label> <br/>
                                    <div >

                                        <input v-model="account_details.sign_in_method" value="username password" name="account_details" type="radio"     /> &nbsp;&nbsp; Username & Password <br/>
                                        <input v-model="account_details.sign_in_method" value="active directory" name="account_details" type="radio"    /> &nbsp;&nbsp; Active Directory

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Modules:</label> <br/>
                                    <div >
                                        <ul style="list-style-type: none">
                                            <li v-for="module in modules">
                                                <input   type="checkbox" v-model="selected_modules" name="modules" :value="module" /> {{ module }}
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="ribbon-wrapper card" style="background-color: #f2f2f2;">

                        <div class="ribbon ribbon-success"><strong>SMTP Settings</strong></div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <strong>Email provider</strong> <br/>
                                    <label for="outlook">
                                        <input id="outlook" type="radio" value="outlook" name="email_provider" v-model="account_details.smtp_email_provider" /> &nbsp;&nbsp;&nbsp;&nbsp; Outlook
                                    </label>
                                    <label for="gmail">
                                        <input id="gmail" type="radio" value="gmail" name="email_provider" v-model="account_details.smtp_email_provider" />  &nbsp;&nbsp;&nbsp;&nbsp; G-mail
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><strong>Host:</strong></label><br/>
                                    <input type="text" class="form-control" v-model="account_details.smtp_host" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><strong>Port:</strong></label><br/>
                                    <input type="number" class="form-control" v-model="account_details.smtp_port" />
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><strong>Email:</strong></label><br/>
                                    <input type="email" class="form-control" v-model="account_details.smtp_email" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><strong>Password:</strong></label><br/>
                                    <input type="password" class="form-control" v-model="account_details.smtp_password" />
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
                <hr>
                <div class="form-actions">
                    <div class="row">
                        <div class="col-md-12">

                            <button type="submit"   class="btn btn-success pull-right">Save</button>

                        </div>
                    </div>
                </div>
            </form>
        </sweet-modal>
        <sweet-modal ref="editAccount" title="Edit account"  >
            <form action="#" class="form-horizontal" v-on:submit.prevent="validateBeforeSubmitEdit" method="post">
                <input type="hidden" name="_token" :value="csrf" />
                <div class="form-body">
                    <div class="ribbon-wrapper card" style="background-color: #f2f2f2;">
                        <div class="ribbon ribbon-danger"><strong>Account details</strong></div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Representative Name:</label> <br/>
                                    <div >
                                        <input autocomplete="off" v-model="account_details.name" v-validate="'required'" type="text" class="form-control" placeholder=""   />

                                        <span class="label label-danger">{{ errors.first('company_name') }}</span>

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Phone number:</label> <br/>
                                    <div >
                                        <input autocomplete="off" v-model="account_details.phone_number" v-validate="'required'" type="text" class="form-control" placeholder=""   />

                                        <span class="label label-danger">{{ errors.first('domain') }}</span>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Email address:</label> <br/>
                                    <div >
                                        <input autocomplete="off" v-model="account_details.email_address" v-validate="'required'" type="text" class="form-control" placeholder=""   />

                                        <span class="label label-danger">{{ errors.first('company_name') }}</span>

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Account Expiry date:</label> <br/>
                                    <div >
                                        <date-picker style="width: 100%;" :lang="lang" v-model="account_details.expiry_date" valueType="format" :first-day-of-week="1"></date-picker>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Company Name:</label> <br/>
                                    <div >
                                        <input autocomplete="off" v-model="account_details.company_name" v-validate="'required'" type="text" class="form-control" placeholder=""   />

                                        <span class="label label-danger">{{ errors.first('company_name') }}</span>

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">No. of licenses:</label> <br/>
                                    <div >
                                        <input autocomplete="off" v-model="account_details.no_of_licences" v-validate="'required'" type="text" class="form-control" placeholder=""   />

                                        <span class="label label-danger">{{ errors.first('company_name') }}</span>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Sign in method:</label> <br/>
                                    <div >
                                        <input v-model="account_details.sign_in_method" value="username password" name="account_details" type="radio"  placeholder=""   /> &nbsp;&nbsp;&nbsp;&nbsp; Username & Password <br/>
                                        <input v-model="account_details.sign_in_method" value="active directory" name="account_details" type="radio"  placeholder=""   /> &nbsp;&nbsp;&nbsp;&nbsp; Active Directory

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Account status:</label> <br/>
                                    <div >
                                        <input v-model="account_details.status" value="active" name="status" type="radio"  placeholder=""   /> &nbsp;&nbsp;&nbsp;&nbsp; Active <br/>
                                        <input v-model="account_details.status" value="not active" name="status" type="radio"  placeholder=""   /> &nbsp;&nbsp;&nbsp;&nbsp; No active

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Modules:</label> <br/>
                                    <div >
                                        <ul style="list-style-type: none">
                                            <li v-for="module in modules">
                                                <input v-model="selected_modules"  type="checkbox"  name="modules" :value="module" /> {{ module }}
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>



                    </div>
                    <div class="ribbon-wrapper card" style="background-color: #f2f2f2;">
                        <div class="ribbon ribbon-success"><strong>SMTP Settings</strong></div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <strong>Email provider</strong> <br/>
                                    <label for="outlook_edit">
                                        <input id="outlook_edit" type="radio" value="outlook" name="email_provider_edit" v-model="account_details.smtp_email_provider" /> &nbsp;&nbsp;&nbsp;&nbsp; Outlook
                                    </label>
                                    <label for="gmail_edit">
                                        <input id="gmail_edit" type="radio" value="gmail" name="email_provider_edit" v-model="account_details.smtp_email_provider" /> &nbsp;&nbsp;&nbsp;&nbsp; G-mail
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><strong>Host:</strong></label><br/>
                                    <input type="text" class="form-control" v-model="account_details.smtp_host" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><strong>Port:</strong></label><br/>
                                    <input type="number" class="form-control" v-model="account_details.smtp_port" />
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><strong>Email:</strong></label><br/>
                                    <input type="email" class="form-control" v-model="account_details.smtp_email" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><strong>Password:</strong></label><br/>
                                    <input type="password" class="form-control" v-model="account_details.smtp_password" />
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
                <hr>
                <div class="form-actions">
                    <div class="row">
                        <div class="col-md-12">

                            <button type="submit"   class="btn btn-success pull-right">Save</button>

                        </div>
                    </div>
                </div>
            </form>
        </sweet-modal>
    </div>
</template>

<script>
    import {SweetModal} from 'sweet-modal-vue';
    import VeeValidate from 'vee-validate';
    import Toastr from 'vue-toastr';
    import Vuetify from 'vuetify';
    import 'vuetify/dist/vuetify.min.css';
    import DatePicker from 'vue2-datepicker';

    require('vue-toastr/src/vue-toastr.scss');
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';
    import 'vue2-datepicker/index.css';

    Vue.use(Toastr);
    Vue.use(VeeValidate);

    Vue.use(Vuetify);

    export default {
        name: 'accounts',
        data: () => ({
            selected_modules:[],
            modules:["Purchase order","Inventory","Shift Management"],
            rowsPerPageItems: [50, 100, 150, 200],
            headers: [
                { text: 'Company', value: 'phone_number', sortable: false },
                { text: 'Rep name', value: 'name' , sortable: false},
                { text: 'Phone number', value: 'phone_number', sortable: false },
                { text: 'Email', value: 'email', sortable: false },
                { text: 'Status', value: 'status' , sortable: false},
                { text: 'No. of licences', value: 'licences' , sortable: false},
                { text: 'expiry', value: 'expiry' , sortable: false},
                { text: 'Options', value: 'options' , sortable: false}
            ],
            account_details:{
                name:"",
                phone_number:"",
                email_address:"",
                status:"",
                expiry_date:"",
                company_name:"",
                no_of_licences:"",
                sign_in_method:"active directory",
                smtp_email_provider:"",
                smtp_host:"",
                smtp_port:"",
                smtp_email:"",
                smtp_password:""
            },
            lang: {
                days: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                months: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                pickers: ['next 7 days', 'next 30 days', 'previous 7 days', 'previous 30 days'],
                placeholder: {
                    date: 'Select Date',
                    dateRange: 'Select Date Range'
                }
            },
            accounts:[],
            isLoading: false,
            fullPage: true,
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted(){
            this.getAccounts();
        },
        methods:{
            openDeleteModal(company){
                this.company_details = company;
                this.$refs.deleteCompany.open();
            },

            openEditModal(account){
                this.account_details = account;

                this.selected_modules = account.modules;

                this.$refs.editAccount.open();
            },

            openCreateCompanyModal(){
                this.$refs.addAccount.open();
            },

            confirmDelete(){
                let self = this;

                this.$refs.deleteCompany.close();

                this.isLoading = true;
                axios.post("/super/deleteCompany",this.company_details).then(function (response){

                    self.isLoading = false;

                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                        self.getCompanies();
                    }
                    else{
                        self.$toastr.e(response.data.message);
                    }
                })
                    .catch(function (error) {
                        self.isLoading = false;
                        self.$toastr.e("An error occurred. please try again");
                    })
            },

            createAccount(){
                let self = this;

                this.$refs.addAccount.close();

                this.account_details.modules = this.selected_modules;

                this.isLoading = true;
                axios.post("/super/saveAccount",this.account_details).then(function (response){

                    self.isLoading = false;

                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                        self.getAccounts();
                    }
                    else{
                        self.$toastr.e(response.data.message);
                    }
                })
                    .catch(function (error) {
                        self.isLoading = false;
                        self.$toastr.e("An error occurred. please try again");
                    });
            },

            getAccounts(){
                let self = this;

                this.isLoading = true;

                axios.get("/super/accounts")
                    .then(function (response) {
                        self.isLoading = false;
                        self.accounts = response.data;
                    })
                    .catch(function (error) {
                        self.isLoading = false;
                    });
            },
            editCompanyDetails(company){
                this.company_details = company;

                this.$refs.editCompany.open();

            },
            validateBeforeSubmit(){
                var self = this;

                this.$validator.validateAll().then((result) => {
                    if (result){
                        self.createAccount();
                    }

                    //alert('Correct them errors!');
                });
            },
            updateAccount(){
                let self = this;

                this.$refs.editAccount.close();

                this.account_details.modules = this.selected_modules


                this.isLoading = true;
                axios.post("/super/updateAccount",this.account_details).then(function (response){

                    self.isLoading = false;

                    if(response.data.status_code == 200){

                        self.$toastr.s("Account update");

                        self.getAccounts();
                    }
                    else{
                        self.$toastr.e(response.data.message);
                    }
                })
                    .catch(function (error) {
                        self.isLoading = false;
                        self.$toastr.e("An error occurred. please try again");
                    });
            },
            validateBeforeSubmitEdit(){
                this.updateAccount();


            }

        },
        components:{
            SweetModal,
            Loading,
            DatePicker
        }
    }
</script>
