<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"

                 :is-full-page="fullPage"></loading>

        <div class="row" id="date_filters">
            <div class="col-md-8">

            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <a style="color:#fff;"  class="btn btn-danger pull-right" @click="downloadReport()"><i class="fa fa-download"></i> Export to excel</a> &nbsp;&nbsp;&nbsp;
                </div>
            </div>
        </div>

        <table  class="table color-table primary-table table-hover table-bordered">
            <thead>
            <tr>
                <th >Item name</th>
                <th >SKU</th>
                <th >Available Stock</th>
                <th >Unit Cost</th>
                <th> Total </th>
            </tr>
            </thead>
            <tbody>
                <tr v-for="request in requests"  style="cursor: pointer;"  >
                    <td>
                        {{ request.item_name }}
                    </td>
                    <td>
                        {{ request.product_code }}
                    </td>
                    <td>
                        {{ request.available_balance }}
                    </td>
                    <td>
                        {{ request.currency  }} {{ request.initial_cost  }}
                    </td>
                    <td>
                        {{ request.currency  }} {{ request.total_cost }}
                    </td>
                </tr>
            <tr>
                <th colspan="4"><strong><span class="text-right">Total:</span></strong></th>
                <th> KES {{  total  }}</th>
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
            //this.getAllDepartmentsPaginated();
            this.getAllInventoryItems();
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

            getAllInventoryItems(){
                let self = this;

                self.isLoading = true;

                axios.get('/getAllInventoryItems')
                    .then(
                        function(response){

                            self.isLoading = false;

                            self.requests = response.data.items;
                            self.total = response.data.total_cost;

                            //self.getTotal();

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
                location.replace("/exportStockTake");
            },

            getTotal(){
                let self = this;

                self.total = 0;

                this.requests.forEach(function (request) {
                    self.total += parseFloat(request.total_cost);

                })
            }
        },
        components:{
            Loading
        }
    }
</script>
