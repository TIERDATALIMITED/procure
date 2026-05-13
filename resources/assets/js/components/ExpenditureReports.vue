<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"

                 :is-full-page="fullPage"></loading>

        <div class="row" id="date_filters">
            <div class="col-md-2">
                <div class="form-group">
                    <label  >
                        <b>Department: </b>
                    </label>
                        <br/>
                    <select class="form-control" name="" v-model="current_department">
                        <option value="all">All</option>
                        <option :value="department.department_id" v-for="department in departments">{{ department.department_name}}</option>
                    </select>

                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <label  >
                        <b>From: </b>
                    </label>

                    <input placeholder="Select Date"  type="text" class="form-control mydatepicker" v-model="from_date" ref="from_date" id="from_date"  autocomplete="off" />

                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <label  >
                        <b>To: </b>
                    </label>

                    <input placeholder="Select Date"  type="text" class="form-control mydatepicker" v-model="to_date" ref="to_date" id="to_date"  autocomplete="off" />

                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <br/>
                    <a style="color:#fff;"  @click="filterReport()" class="btn btn-success"><i class="fa fa-filter"></i> Filter</a>&nbsp;&nbsp;&nbsp;
                    <a style="color:#fff;"  class="btn btn-danger" @click="downloadReport()"><i class="fa fa-download"></i> Download</a> &nbsp;&nbsp;&nbsp;
                </div>
            </div>
        </div>

        <table  class="table color-table primary-table table-hover table-bordered">
            <thead>
            <tr>
                <th >Department</th>
                <th >Item name</th>
                <th >Qty</th>
                <th >Unit Cost</th>
                <th> Total </th>
            </tr>
            </thead>
            <tbody>
                <tr v-for="request in requests"  style="cursor: pointer;"  >
                    <td>
                        {{ request.department_name }}
                    </td>
                    <td>
                        {{ request.item_name }}
                    </td>
                    <td>
                        {{ request.quantity_requested }}
                    </td>
                    <td>
                        {{ request.unit_cost | currency('KES ', 0)  }}
                    </td>
                    <td>
                        {{ request.quantity_requested * request.unit_cost | currency('KES ', 0) }}
                    </td>
            </tr>
            <tr>
                <th colspan="4"><strong><span class="text-right">Total:</span></strong></th>
                <th> {{ total | currency('KES ', 0) }}</th>
            </tr>
            </tbody>
        </table>

    </div>
</template>

<script>

    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';
    import Vue2Filters from 'vue2-filters';
    Vue.use(Vue2Filters);

    export default {
        name: 'expenditure-reports',
        data: () => ({

            total: 0 ,
            isLoading: false,
            fullPage: true,
            requests:[],
            purchase_orders: [],
            purchase_order: {},
            from_date:"",
            to_date:"",
            current_department:"all",
            departments:[],
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getAllDepartmentsPaginated();
            this.getExpenditureReport("no_date","no_date","all");
        },
        methods:{

            getAllDepartmentsPaginated(){
                let self = this;

                axios.get("/getAllDepartmentsJson")
                    .then(function (response) {
                        self.departments = response.data;
                    })
                    .catch(function (error) {

                    })
            },

            exportToExcel(){
                let from_date = this.from_date != "" ? this.from_date.replace("/",'-').replace("/",'-') : "no_date";
                let to_date = this.to_date != "" ? this.to_date.replace("/",'-').replace("/",'-') : "no_date";

                location.replace("/exportDepartmentRequests/"+from_date+"/"+to_date+"/"+this.current_department);
            },

            getExpenditureReport(from_date_pr, to_date_pr, department){
                let self = this;

                self.isLoading = true;

                axios.post('/getExpenditureReport',
                    {
                        from_date: from_date_pr,
                        to_date: to_date_pr,
                        department_id: department,
                        _token: self.csrf
                    }
                )
                    .then(
                        function(response){

                            console.log(response.data);

                            self.isLoading = false;

                            self.requests = response.data;

                            self.getTotal();

                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                        });
            },

            filterReport(){
                this.from_date = $("#from_date").val();
                this.to_date = $("#to_date").val();

                if(this.from_date != ""){

                    if(this.to_date != "") {

                        this.getExpenditureReport(this.from_date, this.to_date, this.current_department);

                    }
                    else{
                        alert("Please select TO date");
                    }
                }
                else{
                    alert("Please select FROM date");
                }
            },
            downloadReport(){

                let from_date = this.from_date != "" ? this.from_date.replace("/",'-').replace("/",'-') : "no_date";
                let to_date = this.to_date != "" ? this.to_date.replace("/",'-').replace("/",'-') : "no_date";

                location.replace("/downloadExpenditureReport/"+from_date+"/"+to_date+"/"+this.current_department);
            },

            getTotal(){
                let self = this;


                self.total = 0;


                this.requests.forEach(function (request) {
                    self.total += request.quantity_requested * request.unit_cost;

                })
            }
        },
        components:{
            Loading
        }
    }
</script>
