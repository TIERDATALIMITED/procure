<template>
    <div >
        <loading :active.sync="isLoading"
                 :can-cancel="false"

                 :is-full-page="fullPage"></loading>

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
                <a style="text-decoration: underline;" :href="'/prequalification/'+props.item.id" > {{ props.item.name }} </a>
              </td>
              <td>
                {{ props.item.start_date }} - {{ props.item.closing_date  }}
              </td>
              <td>
                KES. {{ props.item.fees }}
              </td>
              <td>
                <span class="badge badge-success" v-if="props.item.status == 'paid'">Paid</span>
                <span class="badge badge-warning" v-else> Not Paid </span>
              </td>
              <td>
                <span class="badge badge-success" v-if="props.item.submission_status == 'submitted'">Submitted</span>
                <span class="badge badge-warning" v-else>Not Submitted</span>
              </td>
              <td>
                <div class="btn-group">
                  <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Action
                  </button>
                  <div class="dropdown-menu">
                    <a  :href="'/prequalification/'+props.item.id" class="dropdown-item">Apply</a>
                  </div>
                </div>
              </td>
            </template>
          </v-data-table>
      </v-card>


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
            isLoading: false,
            fullPage: true,
            rowsPerPageItems: [50, 100, 150, 200],

            headers_supplier_prequalification: [
                { text: 'Name', value: 'name' , sortable: false},
                { text: 'Duration', value: 'duration' , sortable: false},
                { text: 'Fees per category', value: 'fees' , sortable: false},
                { text: 'Payment Status', value: 'status' , sortable: false},
                { text: 'Submission Status', value: 'submission_status' , sortable: false},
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

            this.getSupplierPrequalifications();
            this.getCurrentCompany();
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
