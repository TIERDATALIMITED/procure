<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"

                 :is-full-page="fullPage"></loading>

        <form action="#" v-on:submit.prevent="validateBeforeSubmit" class="form-horizontal" method="post" >

            <div class="form-body">

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3 col-md-offset-3"><strong>Department Name:</strong></label>
                            <div class="col-md-4">
                                <input type="text" class="form-control" placeholder="" v-model="department_details.details.department_name" name="department_name" id="department_name" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3 col-md-offset-3"><strong>Department Email Address:</strong> </label>
                            <div class="col-md-4">
                                <input type="email" class="form-control " placeholder="" v-model="department_details.details.email_address" name="email_address">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3 col-md-offset-3"><strong>Budgets:</strong></label>
                            <div class="col-md-4">

                                <ul style="list-style-type: none;">
                                    <li v-for="budget in budgets">
                                        <label :for="'budget_'+budget.budget_id">
                                            <input :id="'budget_'+budget.budget_id"  type="checkbox" v-model="department_details.department_budgets" :value="budget.budget_id" />  &nbsp;&nbsp;&nbsp; {{ budget.budget_name}}
                                        </label>

                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3 col-md-offset-3"><strong>Employees:</strong></label>
                            <div class="col-md-4">

                                <ul style="list-style-type: none;">
                                    <li v-for="employee in employees">
                                        <label :for="'employee_'+employee.id">
                                            <input :id="'employee_'+employee.id"  type="checkbox" v-model="department_details.department_employees" :value="employee.id" />  &nbsp;&nbsp;&nbsp; {{ employee.full_name}}
                                        </label>

                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
            <hr>
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-12">

                        <vue-ladda :loading="loading"  data-style="slide-left" button-class="btn pull-right btn-sm  btn-info">Update</vue-ladda>

                    </div>
                </div>
            </div>
        </form>

        <sweet-modal ref="successdepartmentinfo" icon="success">
            Department info updated.
        </sweet-modal>

        <sweet-modal ref="errordepartment" icon="error">
            An error occurred. Please try again
        </sweet-modal>
    </div>
</template>

<script>

    //var _ = require('lodash/core');

    import Multiselect from 'vue-multiselect';
    import {SweetModal} from 'sweet-modal-vue';
    import Loading from 'vue-loading-overlay';
    import VueLadda from 'vue-ladda';
    import draggable from 'vuedraggable';
    import 'vue-loading-overlay/dist/vue-loading.css';
    import Toastr from 'vue-toastr';

    require('vue-toastr/src/vue-toastr.scss');

    Vue.use(Toastr);

    export default {
        name: 'edit-department-form',
        data: () => ({
            isLoading: false,
            fullPage: true,
            users:[],
            loading:false,
            department_selected:0,
            department_heads:[],
            department_details:{
                "details": {
                    "department_id": 5602,
                    "department_name": "LANDLORD COSTS",
                    "email_address": ""
                },
                "department_employees": [],
                "department_budgets" :[]
            },
            department_employees:[],
            employees:[],
            budgets:[],
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {


            var url_arr = location.href.split("/");

            this.getDepartmentDetails(url_arr[4]);
            this.getEmployees();
            this.getBudgets();


        },
        methods:{
            getBudgets() {

                var self = this;

                axios.get('/getUnpaginatedBudgets')
                    .then(
                        function (response) {

                            self.budgets = response.data;

                        }
                    )
                    .catch(
                        function (error) {
                            console.log(error);
                        });
            },

            getEmployees(){

                let self = this;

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

            getWarehouses(){
                var self = this;

                axios.get('/getFreeMiniWarehouses')
                    .then(
                        function(response){

                            self.warehouses = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },

            validateBeforeSubmit(){

                this.submitRequest();

            },

            submitRequest(){

                let self = this;

                this.loading = true;

                axios.post('/updateDepartment',this.department_details)
                    .then(
                        function(response){

                            self.loading = false;


                            if(response.data.status_code == 200){

                                self.$toastr.s("Success");

                                self.getDepartmentDetails(self.department_details.details.department_id);

                                //location.replace("/editDepartment/"+self.department_details.details.department_id);

                            }
                            else{


                                self.$refs.errordepartment.open();
                            }




                        }
                    )
                    .catch(
                        function(error){

                            self.loading = false;

                            self.$refs.errordepartment.open();

                        });

            },

            getIRFApprovers(){
                var self = this;

                axios.get('/getIRFApprovers')
                    .then(
                        function(response){

                            self.irf_approvers = response.data;


                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            getPOApprovers(){
                var self = this;

                axios.get('/getPOApprovers')
                    .then(
                        function(response){

                            self.po_approvers = response.data;


                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },

            customLabel (option) {
                return `${option.library} - ${option.language}`
            },

            getDepartmentDetails(department_id){
                var self = this;

                axios.get('/getDepartmentDetails/'+department_id)
                    .then(
                        function(response){
                            self.department_details = response.data;
                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            }
        },

        computed:{

        },

        components:{
            Loading,
            Multiselect,
            SweetModal,
            'vue-ladda': VueLadda,
            draggable,
        },


        watch:{
            department_selected: function (val) {
                this.filtered_employees = this.users.filter( user => user.id !== this.department_selected);
            },
        }
    }
</script>


