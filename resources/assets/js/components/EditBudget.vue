<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"

                 :is-full-page="fullPage"></loading>

        <form action="#" v-on:submit.prevent="saveBudget" class="form-horizontal" method="post">

            <input type="hidden" name="_token" :value="csrf" />

            <div class="form-body">

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Budget Name</b></label>
                            <div class="col-md-4">
                                <input v-validate="'required'" type="text" class="form-control" placeholder="" name="budget_name" v-model="budget.budget_name" >
                                <span class="label label-danger">{{ errors.first('budget_name') }}</span>
                            </div>
                            <div class="col-md-3">

                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group  row">
                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Budget Allocation </b> </label>
                            <div class="col-md-4">
                                <input v-validate="'required'"  type="number" style="width: 100%;" class="form-control " placeholder="0.0" name="budget_allocation" v-model="budget.allocation">
                                <span class="label label-danger">{{ errors.first('budget_allocation') }}</span>
                            </div>
                            <div class="col-md-2">

                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Cost code</b></label>
                            <div class="col-md-4">
                                <input type="text" class="form-control" placeholder="" name="cost_code" v-model="budget.cost_code" >

                            </div>
                            <div class="col-md-3">

                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Start Date</b></label>
                            <div class="col-md-4">
                                <date-picker  style="width: 100%;" :lang="lang" v-model="budget.start_date" valueType="format" :first-day-of-week="1"></date-picker>

                            </div>
                            <div class="col-md-2">

                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>End Date</b></label>
                            <div class="col-md-4">
                                <date-picker  style="width: 100%;" :lang="lang" v-model="budget.end_date" valueType="format" :first-day-of-week="1"></date-picker>


                            </div>
                            <div class="col-md-2">

                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Department</b></label>
                            <div class="col-md-4">
                                <select  class="form-control" name="department" v-model="budget.department_type">
                                    <option   value="specific"> Specific</option>
                                    <option  value="all"> All </option>

                                </select>

                                <br/>

                                <div v-show="budget.department_type == 'specific'" class="list-group" style="margin-top: 20px;">

                                    <a style="margin-bottom: 0px;padding-bottom: 0px;"  v-for="department in departments"  class="list-group-item list-group-item-action flex-column align-items-start">
                                        <div class="d-flex w-100 justify-content-between">

                                            <v-checkbox
                                                    class="ma-0 pa-0"
                                                    :value="department.department_id"
                                                    v-model="budget.departments"
                                                    :label="department.department_name"
                                            ></v-checkbox>
                                        </div>
                                    </a>
                                </div>

                            </div>
                            <div class="col-md-2">

                            </div>
                        </div>
                    </div>
                </div>


                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Approvers</b></label>
                            <div class="col-md-4">
                                <select  class="form-control" name="approver_type" v-model="budget.approver_type">
                                    <option value="all"> All </option>
                                    <option  value="specific"> Specific</option>
                                </select>

                                <br/>

                                <div v-show="budget.approver_type == 'specific'" class="list-group" style="margin-top: 20px;">

                                    <a style="margin-bottom: 0px;padding-bottom: 0px;"  v-for="user in users"  class="list-group-item list-group-item-action flex-column align-items-start">
                                        <div class="d-flex w-100 justify-content-between">

                                            <v-checkbox
                                                    class="ma-0 pa-0"
                                                    :value="user.id"
                                                    v-model="budget.approvers"
                                                    :label="user.name"
                                            ></v-checkbox>
                                            <span class="pull-right" > {{ user.approval_limit | currency(default_currency.code+" ",  0)   }}</span>
                                        </div>
                                    </a>

                                </div>


                            </div>
                            <div class="col-md-2">

                            </div>
                        </div>
                    </div>
                </div>



                <div class="row">
                    <div class="col-md-12">

                        <div class="form-group row">
                            <label class="control-label text-right col-md-3 col-md-offset-3"><b>Allow budget overruns?</b></label>
                            <div class="col-md-4">
                                <input type="radio" class="form-control" name="budget_overrun" v-model="budget.budget_overrun" value="active" /> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Yes <br/>
                                <input type="radio" class="form-control" name="budget_overrun" v-model="budget.budget_overrun" value="not active" /> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; No
                            </div>
                            <div class="col-md-2">

                            </div>

                        </div>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-12">

                        <div class=" row">
                            <div class="col-md-3">

                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-success ">Submit</button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </form>
    </div>
</template>

<script>

    import Toastr from 'vue-toastr';
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    require('vue-toastr/src/vue-toastr.scss');
    export default {
        name: 'edit-budget-form',
        data: () => ({
            lang: {
                days: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                months: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                pickers: ['next 7 days', 'next 30 days', 'previous 7 days', 'previous 30 days'],
                placeholder: {
                    date: 'Select Date',
                    dateRange: 'Select Date Range'
                }
            },
            isLoading: false,
            fullPage: true,
            departments:[],
            budget:{
                cost_code:"",
                departments:[],
                budget_name:"",
                budget_allocation:"",
                start_date:"",
                end_date:"",
                department_type:"",
                budget_overrun:"",
                approver_type:"all",
                approvers:[],
            },
            users:[],
            default_currency:"",
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getDepartments();

            var url_arr = location.href.split("/");

            this.getBudgetDetails(url_arr[4]);
            this.getCompanyApprovers();
            this.getDefaultCurrency();
        },
        methods:{

            getDefaultCurrency(){
                var self = this;



                axios.get('/defaultCurrency')
                    .then(
                        function(response){

                            let filtered_currency = response.data.currencies.filter(function(currency) {
                                return currency.name == response.data.default_currency;
                            });

                            if(filtered_currency.length > 0){
                                self.default_currency = filtered_currency[0];
                            }


                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;

                            console.log(error);
                        });
            },

            getCompanyApprovers(){
                var self = this;


                axios.get('/getCompanyApprovers')
                    .then(
                        function(response){


                            self.users = response.data;


                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            getBudgetDetails(budget_id){
                var self = this;

                axios.get('/budget/'+budget_id)
                    .then(
                        function(response){

                            console.log(response.data);

                            self.budget = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            startDate(){
                this.budget.start_date = $('#start_date').val();
            },
            endDate(){
                this.budget.end_date = $('#end_date').val();
            },
            getDepartments(){
                var self = this;


                axios.get('/getAllDepartmentsJson')
                    .then(
                        function(response){

                            self.departments = response.data;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            saveBudget(){

                var self = this;

                self.isLoading = true;

                console.log(self.budget);
                console.log('1');

                axios.post('/updateBudget',{
                    budget:self.budget
                }).then(function (response){

                    self.isLoading = false;

                    if(response.data.status_code == 200){
                        // console.log('2');

                        self.$toastr.s("Success");
                        // self.getBudgetDetails(self.budget.id);
                    }


                }).catch(function (error) {

                    self.isLoading = false;
                    console.log(error);

                    self.$toastr.e("An error occurred. Please try again.");
                })
            }
        },
        components:{
            Loading
        }
    }
</script>
