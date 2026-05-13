<template>
    <div >
        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

        <v-card>
            <v-data-table
                    :headers="headers"
                    :items="companies"
                    item-key="id"
                    :rows-per-page-items="rowsPerPageItems"
            >
                <template slot="items" slot-scope="props">
                    <td>
                        <a href="#">{{ props.item.name }}</a>
                    </td>
                    <td>
                        {{ props.item.database_name }}
                    </td>


                    <td class="center">

                      <button  data-original-title="Start migration" @click="openExtendLicenseModal(props.item)"  data-toggle="tooltip" data-placement="top" class="btn waves-effect waves-light btn-sm btn-primary"> Update expiry </button>
                        <!--
                        <button style="margin-top: 5px;"  data-original-title="Delete Company" @click="openDeleteModal(company)"  data-toggle="tooltip" data-placement="top"  class="btn waves-effect waves-light btn-sm btn-danger"> <i class="fa fa-trash"></i> </button>
                        <a   data-original-title="Create permissions" @click="createPermissions(company.database_name)"  style="color:#fff;" data-toggle="tooltip" data-placement="top" class="btn btn-primary bt-sm"> <i class="fa fa-undo"></i> </a>
                        <a href="#" style="margin-top: 5px;" @click="refreshPermissions(company.database_name)" data-original-title="Refresh permissions"   data-toggle="tooltip" data-placement="top"  class="btn btn-sm btn-secondary"> <i class="fa fa-refresh"></i> </a>
                        <a href="#" style="margin-top: 5px;" @click="runMigrations(company.database_name)" data-original-title="Run migrations"   data-toggle="tooltip" data-placement="top"  class="btn btn-sm btn-warning"> <i class="fa fa-refresh"></i> </a>-->
                    </td>
                </template>
            </v-data-table>
        </v-card>

        <sweet-modal ref="executeMigration" :title="'Migration '+company_details.name"  >
            <form action="#" class="form-horizontal" v-on:submit.prevent="validateBeforeSubmit" method="post">
                <input type="hidden" name="_token" :value="csrf" />

                <div class="row">
                    <div class="col-md-12">
                        Page <input  class="form-control" type="number" v-model="current_page"> of {{ total_pages }}
                    </div>
                </div>
                <hr>
                <div class="form-actions">
                    <div class="row">
                        <div class="col-md-12">

                            <button type="submit"   class="btn btn-success pull-right">Execute</button>

                        </div>
                    </div>
                </div>
            </form>
        </sweet-modal>

      <sweet-modal ref="extendLicense" :title="'Extend license for '+license.name"  >
        <form action="#" class="form-horizontal" v-on:submit.prevent="updateCompanyLicense" method="post">
          <input type="hidden" name="_token" :value="csrf" />

          <div class="row">
            <div class="col-md-12">
              <date-picker   style="width: 100%;" :lang="lang" v-model="license.expiry_date" valueType="format" :first-day-of-week="1"></date-picker>
            </div>
          </div>
          <hr>
          <div class="form-actions">
            <div class="row">
              <div class="col-md-12">

                <button type="submit"   class="btn btn-success pull-right">Execute</button>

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
    import DatePicker from 'vue2-datepicker';
    import 'vue2-datepicker/index.css';

    import Toastr from 'vue-toastr';

    require('vue-toastr/src/vue-toastr.scss');
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';
    Vue.use(Toastr);
    Vue.use(VeeValidate);

    export default {
        name: 'companies',
        data: () => ({
            license:{
              company_id:"",
              expiry_date:"",
              name:""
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
            total_pages: 0,
            current_page:1,
            rowsPerPageItems: [50, 100, 150, 200],
            headers: [
                { text: 'Company', value: 'phone_number', sortable: false },
                { text: 'Database name', value: 'name' , sortable: false},
                { text: 'Options', value: 'options' , sortable: false}
            ],

            company_details:{
                name:"",

            },
            companies:[],
            company_id: "",
            isLoading: false,
            fullPage: true,
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            var url_arr = location.href.split("/");


            this.company_id = url_arr[5];

            this.getCompanies(this.company_id);
        },
        methods:{

          openExtendLicenseModal(company){
            this.license.company_id = company.id;
            this.license.name = company.name;
            this.$refs.extendLicense.open();
          },

            downloadFiles(database_name){
                let self = this;
                this.isLoading = true;
                axios.get("/downloadFilesAutomated/"+database_name).then(function (response) {
                    self.isLoading = false;

                    if(response.data.status_code == 200){
                        self.$toastr.s("Success");

                    }
                    else{
                        self.$toastr.e(response.data.message);
                    }
                }).catch(function (error) {
                    self.isLoading = false;
                    self.$toastr.e("An error occurred. please try again");
                });
            },
            getCompanyTotalPages(company){
                this.company_details = company;

                let self = this;
                this.isLoading = true;
                axios.post("/getTotalPages", {company_id: company.id}).then(function (response) {
                    self.isLoading = false;

                    if(response.data.statusCode == 200){

                        self.total_pages = response.data.pages;

                        self.$refs.executeMigration.open();
                    }
                    else{
                        self.$toastr.e(response.data.message);
                    }
                }).catch(function (error) {
                    self.isLoading = false;
                    self.$toastr.e("An error occurred. please try again");
                });
            },
            refreshPermissions(db_name){
                let self = this;
                this.isLoading = true;
                axios.get("/admin/refreshPermissions/"+db_name).then(function (response) {
                    self.isLoading = false;

                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                        self.getCompanies();
                    }
                    else{
                        self.$toastr.e(response.data.message);
                    }
                }).catch(function (error) {
                    self.isLoading = false;
                    self.$toastr.e("An error occurred. please try again");
                });
            },
            createPermissions(db_name){
                let self = this;
                this.isLoading = true;
                axios.get("/super/createPermissions/"+db_name).then(function (response) {
                    self.isLoading = false;

                    if(response.data.status_code == 200){

                        self.$toastr.s("Success");

                        self.getCompanies();
                    }
                    else{
                        self.$toastr.e(response.data.message);
                    }
                }).catch(function (error) {
                    console.log(error);
                    self.isLoading = false;
                    self.$toastr.e("An error occurred. please try again");
                });
            },
            openDeleteModal(company){
                this.company_details = company;
                this.$refs.deleteCompany.open();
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
            updateCompany(){
                let self = this;


                this.$refs.editCompany.close();
                this.isLoading = true;

                axios.post('/super/updateCompany', this.company_details)
                    .then(function (response) {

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
                    });
            },

            getCompanies(account_id){


                let self = this;

                this.isLoading = true;

                axios.get("/super/getCompaniesByAccount/"+account_id)
                    .then(function (response) {
                        self.isLoading = false;
                        self.companies = response.data;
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
                        self.runMigrations();
                    }

                    //alert('Correct them errors!');
                });
            },

            updateCompanyLicense(){
              let self = this;
              this.isLoading = true;
              this.$refs.extendLicense.close();

              axios.post("/super/updateCompanyLicenseExpiry", this.license).then(function (response) {

                self.isLoading = false;

                if(response.data.status_code == 200){
                  self.$toastr.s("Success");
                }
                else{
                  self.$toastr.e(response.data.message);
                }
              }).catch(function (error) {
                self.isLoading = false;
                self.$toastr.e("An error occurred. please try again");
              });
            },
            runMigrations(){
                let self = this;
                this.isLoading = true;
                this.$refs.executeMigration.close();

                axios.post("/runAutomatedMigration", {company_id: this.company_details.id, current_page: this.current_page}).then(function (response) {
                    self.isLoading = false;

                    if(response.data.statusCode == 200){

                        self.$toastr.s("Success");

                        self.current_page = response.data.current_page;

                        self.$refs.executeMigration.open();
                    }
                    else{

                        if(response.data.message == "Page number exceeded"){
                            self.current_page = 1;

                            self.$toastr.e("Proceed to the next company.");

                            self.markAsCompleted(self.company_details);

                        }
                        else{
                            self.$toastr.e(response.data.message);
                        }


                    }
                }).catch(function (error) {
                    self.isLoading = false;
                    self.$toastr.e("An error occurred. please try again");
                });
            }

        },
        components:{
            SweetModal,
            Loading,
            DatePicker
        }
    }
</script>
