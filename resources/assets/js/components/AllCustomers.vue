<template>
    <div >
        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

            <div class="row">
              <div class="col-md-4">
                <div class="input-group mb-3">
                  <input @keyup.enter="searchItem" type="text" autocomplete="off" class="form-control" placeholder="Search by name" v-model="search_item" name="search"  />
                  <div class="input-group-append">
                    <button style="background-color: #3e59b0;" @click="searchItem" class="btn btn-info" type="button"> <i style="font-size: 15px;" class="fa fa-search fa-2x"></i> </button>
                  </div>
                </div>
              </div>
              <!-- <div class="col-md-8" style="margin-top: 10px;">
                <a href="#" class="btn waves-effect waves-light float-right btn-danger" @click="openCustomerModal"><i class="fa fa-plus-circle"></i> Add New </a>

              </div> -->
              <div class="col-md-8" style="margin-top: 10px;">
                  <a v-if="permissions.includes('Inventory')"  href="#" class="btn waves-effect waves-light float-right btn-danger" @click="openCustomerModal">
                      <i class="fa fa-plus-circle"></i> Add New
                  </a>
              </div>
            </div>
            <v-card>
              <v-data-table
                  :headers="headers"
                  :items="customers"
                  item-key="id"
                  :rows-per-page-items="rowsPerPageItems"
              >
                <template slot="items" slot-scope="props">
                  <td>
                    {{ props.item.acc_number }}
                  </td>
                  <td>
                    <a style="text-decoration: underline;" href="#">{{ props.item.company_name }}</a>
                  </td>
                  <td>
                    {{ props.item.email_address }}
                  </td>
                  <td>
                    {{ props.item.name_of_customer }}
                  </td>
                  <td>
                    {{ props.item.credit_limit }}
                  </td>
                  <td>
                    {{ props.item.credit_days }}
                  </td>
                  <td>
                    <div class="btn-group">
                      <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Action
                      </button>
                      <div class="dropdown-menu">
                        <a href="#" @click="openEditCustomerModal(props.item)"  class="dropdown-item">Edit</a>

                      </div>
                    </div>
                  </td>
                </template>
              </v-data-table>
            </v-card>

        <sweet-modal ref="customer" title="Add customer" >
          <form action="#" class="form-horizontal" method="post" v-on:submit.prevent="addCustomer" >
            <div class="row">
                <div class="col-md-12">
                   <div class="form-group mb-2">
                     <label>Name of company:</label> <br/>
                     <input  type="text" class="form-control" v-model="customer.company_name"  name="company name" />

                   </div>
                  <div class="form-group mb-2">
                    <label>Name of contact person:</label> <br/>
                    <input type="text" class="form-control" v-model="customer.name_of_customer"  />
                  </div>
                  <div class="form-group mb-2">
                    <label>Email:</label> <br/>
                    <input type="text" class="form-control" v-model="customer.email_address" name="email address" />

                  </div>
                  <div class="form-group mb-2">
                    <label>Phone Number:</label> <br/>
                    <input  type="text" class="form-control" v-model="customer.phone_number" name="phone number" />
                  </div>
                  <div class="form-group mb-2">
                    <label>Acc Number:</label> <br/>
                    <input  type="text" class="form-control" v-model="customer.acc_number" name="acc_number" />
                  </div>

                  <div class="form-group mb-2">
                    <label>Credit Limit:</label> <br/>
                    <input type="text" class="form-control" v-model="customer.credit_limit" name="credit limit" />

                  </div>
                  <div class="form-group mb-2">
                    <label>Credit Period (Days):</label> <br/>
                    <input type="text" class="form-control" v-model="customer.credit_days" name="credit_days" />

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
          </form>


        </sweet-modal>

        <sweet-modal ref="editCustomer" title="Edit customer" >
        <form action="#" class="form-horizontal" method="post" v-on:submit.prevent="editCustomer" >
          <div class="row">
            <div class="col-md-12">
              <div class="form-group mb-2">
                <label>Name of company:</label> <br/>
                <input  type="text" class="form-control" v-model="customer.company_name"  name="company name" />

              </div>
              <div class="form-group mb-2">
                <label>Name of contact person:</label> <br/>
                <input type="text" class="form-control" v-model="customer.name_of_customer"  />
              </div>
              <div class="form-group mb-2">
                <label>Email:</label> <br/>
                <input type="text" class="form-control" v-model="customer.email_address" name="email address" />

              </div>
              <div class="form-group mb-2">
                <label>Phone Number:</label> <br/>
                <input  type="text" class="form-control" v-model="customer.phone_number" name="phone number" />
              </div>
              <div class="form-group mb-2">
                <label>Acc Number:</label> <br/>
                <input  type="text" class="form-control" v-model="customer.acc_number" name="acc_number" />
              </div>

              <div class="form-group mb-2">
                <label>Credit Limit:</label> <br/>
                <input type="text" class="form-control" v-model="customer.credit_limit" name="credit limit" />

              </div>
              <div class="form-group mb-2">
                <label>Credit Period (Days):</label> <br/>
                <input type="text" class="form-control" v-model="customer.credit_days" name="credit_days" />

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
        </form>


      </sweet-modal>

    </div>
</template>

<script>
    import {SweetModal} from 'sweet-modal-vue';
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    export default {
        name: 'customers',
        data: () => ({
            // role: '',
            permissions: [],
            customers: [],
            customer:{
              company_name:"",
              name_of_customer:"",
              phone_number:"",
              email_address:"",
              credit_limit:"",
              list_of_directors:"",
              account_opening_form:"",
              certificate_of_incorporation:"",
              acc_number:"",
              credit_days:""
            },
            certificate_of_incorporation: "",
            account_opening_form: "",
            headers: [
                { text: 'Acc Number', value: 'name' , sortable: false},
                { text: 'Company Name', value: 'name' , sortable: false},
                { text: 'Email', value: 'email' , sortable: false},
                { text: 'Contact Person', value: 'contact_person' , sortable: false},
                { text: 'Credit Limit(KES)', value: 'credit_limit' , sortable: false},
                { text: 'Credit Period(Days)', value: 'credit_period' , sortable: false},
                { text: 'Options', value: 'options' , sortable: false}
            ],
            selected:[],
            isLoading: false,
            fullPage: true,
            rowsPerPageItems: [50, 100, 150, 200],

            search_item:"",
            loading:false,

            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getCustomers();
            //this.getEmployees(this.pagination.current_page);
            //this.getArchivedEmployees(this.paginationArchived.current_page)

            this.role = localStorage.getItem("permissions");
        },
        created() {
            // this.role = localStorage.getItem("permissions");

            // console.log(this.role);

            const storedPermissions = localStorage.getItem("permissions");
            if (storedPermissions) {
                this.permissions = storedPermissions.split(',');
            }
            console.log(this.permissions);
        },
        methods:{
            openEditCustomerModal(customer){
              this.customer = customer;
              this.$refs.editCustomer.open();
            },

            searchItem(){

              let self = this;

              this.isLoading = true;

              axios.get("/searchCustomer/"+this.search_item).then(function (response){
                self.isLoading = false;
                self.customers = response.data;
              })
                  .catch(function (error) {
                    self.isLoading = false;
                    self.$toastr.e("An error occurred. please try again");
                  });
            },
            openCustomerModal(){
                this.$refs.customer.open();
            },
            handleCertificateOfIncorporationUpload(){
              this.certificate_of_incorporation = this.$refs.certificate_of_incorporation.files[0];
            },

            handleAccountOpeningFormUpload(){
              this.account_opening_form = this.$refs.account_opening_form.files[0];
            },

            getCustomers(){
                var self = this;

                axios.get('/getCustomers')
                    .then(
                        function(response){
                            self.customers = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },

          validateBeforeSubmit(){

            this.uploadCertificateOfIncorporation();
          },

          uploadCertificateOfIncorporation(){

            this.$refs.customer.close();

            let self = this;

            if(this.certificate_of_incorporation != ""){

              this.isLoading = true;

              let formData = new FormData();
              formData.append('po_file', this.certificate_of_incorporation);


              axios.post("/uploadFile", formData, {
                headers: {
                  'Content-Type': 'multipart/form-data'
                }
              }).then((response) => {

                self.isLoading = false;

                if(response.data.statusCode == 200){

                  self.customer.certificate_of_incorporation = response.data.fileUrl;

                  self.uploadAccountOpeningForm();
                }
                else{
                  self.isLoading = false;
                  self.$toastr.e("An error occurred. Please try again");
                }
              })
                  .catch(error => {
                    self.isLoading = false;
                    self.$toastr.e("An error occurred. Please try again");
                  })
            }
            else{
              self.uploadAccountOpeningForm();
            }

          },
          uploadAccountOpeningForm(){

            let self = this;

            if(this.account_opening_form != ""){

              this.isLoading = true;

              let formData = new FormData();
              formData.append('po_file', this.account_opening_form);


              axios.post("/uploadFile", formData, {
                headers: {
                  'Content-Type': 'multipart/form-data'
                }
              }).then((response) => {

                self.isLoading = false;

                if(response.data.statusCode == 200){

                  self.customer.account_opening_form = response.data.fileUrl;

                  self.addCustomer();
                }
                else{
                  self.isLoading = false;
                  self.$toastr.e("An error occurred. Please try again");
                }
              })
                  .catch(error => {
                    self.isLoading = false;
                    self.$toastr.e("An error occurred. Please try again");
                  })
            }
            else{
              self.addCustomer();
            }

          },

          editCustomer(){
            let self = this;

            this.$refs.editCustomer.close();

            this.isLoading = true;

            axios.post("/editCustomer",this.customer).then(function (response){
              self.isLoading = false;

              if(response.data.status_code == 200){
                self.$toastr.s("Success");
                self.getCustomers();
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

          addCustomer(){
            let self = this;

            this.$refs.customer.close();

            this.isLoading = true;

            axios.post("/createCustomer",this.customer).then(function (response){

              self.isLoading = false;

              if(response.data.status_code == 200){
                self.$toastr.s("Success");
                self.getCustomers();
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

        },
        computed: {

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
