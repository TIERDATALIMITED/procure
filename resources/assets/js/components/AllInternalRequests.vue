<template>
    <div >
        <div class="row">
            <div class="col-md-3" >
                <div class="form-group" style="padding: 10px;">
                    <label class="control-label text-right">From (Date):</label> <br/>
                    <input v-model="from_date" type="text" autocomplete="off" class="form-control filter-dates" @blur="setFromDate" ref="from_date" placeholder="" name="from_date" id="from_date" />
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group" style="padding: 10px;">
                    <label class="control-label text-right">To (Date):</label> <br/>
                    <input v-model="to_date" type="text" autocomplete="off" class="form-control filter-dates" @blur="setToDate" ref="to_date" placeholder="" name="to_date" id="to_date" />
                </div>
            </div>

            <div class="col-md-3">

                <br/>
                <vue-ladda @click="searchItem" :loading="loading"  data-style="slide-left" button-class="btn btn-success btn-sm">Filter</vue-ladda>
            </div>
            <div class="col-md-3">
                <a style="margin-top: 30px;" href="/inventoryRequest" class="btn btn-danger float-right"> <i class="fa fa-plus-circle"></i> New Internal request</a>
            </div>
        </div>

        <table ref="internalRequestTbl" id="internalRequestTbl" class="table color-table primary-table table-hover table-bordered">
            <thead>
                <tr>
                    <th >Request No.</th>
                    <th >Date of Request</th>
                    <th >From</th>
                    <th >Items Requested</th>
                    <th >Status</th>
                    <th >Comments</th>
                </tr>
            </thead>
            <tbody>
                <tr style="cursor: pointer;" v-for="irf_request in irf_requests" @click="itemClicked(irf_request.id)">
                    <td>{{ irf_request.id }}</td>
                    <td>{{ irf_request.date_of_request }}</td>
                    <td>{{ irf_request.name }}</td>
                    <td>
                        <ul>
                            <li v-for="inventory_item in irf_request.inventory_items" >{{ inventory_item.item_name }}  <button type="button" class="btn btn-sm btn-outline-info">{{ inventory_item.quantity_requested }} </button></li>
                        </ul>
                    </td>
                    <td>
                        <span class="badge badge-warning" v-if="irf_request.status == 'pending'">{{ irf_request.status }} </span>
                        <span class="badge badge-primary" v-if="irf_request.status == 'approved'">{{ irf_request.status }}</span>
                        <span class="badge badge-danger" v-if="irf_request.status == 'cancelled'">{{ irf_request.status }}</span>
                        <span class="badge badge-success" v-if="irf_request.status == 'issued'">{{ irf_request.status }}</span>
                    </td>
                    <td>
                        {{ irf_request.comments }}
                    </td>

                </tr>
            </tbody>
        </table>

        <nav aria-label="Page navigation example">
            <ul class="pagination">
                <li v-if="pagination.current_page > 1" class="page-item"><a @click.prevent="changePage(pagination.current_page - 1)" class="page-link" href="#">Previous</a></li>
                <li v-for="page in pagesNumber"
                    v-bind:class="[ page == isActived ? 'active' : '']" class="page-item"><a @click.prevent="changePage(page)" class="page-link" href="#">{{ page }}</a></li>
                <li v-if="pagination.current_page < pagination.last_page"  class="page-item"><a  @click.prevent="changePage(pagination.current_page + 1)"class="page-link" href="#">Next</a></li>
            </ul>
        </nav>

    </div>
</template>

<script>

    import VueLadda from 'vue-ladda';
    import Toastr from 'vue-toastr';
    require('vue-toastr/src/vue-toastr.scss');

    Vue.use(Toastr);

    Vue.component('vue-ladda', VueLadda);


    export default {
        name: 'internal-request',
        data: () => ({
            irf_requests: [],
            loading:false,
            from_date:"",
            to_date:"",
            pagination: {
                total: 0,
                per_page: 2,
                from: 1,
                to: 0,
                current_page: 1
            },
            offset: 4,
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            columns: ['Request No', 'Date', 'From','Items Requested','Status'],


        }),
        mounted() {
            this.getIRFRequests(this.pagination.current_page);
        },
        methods:{
            setFromDate(){
                var self = this;

                this.from_date = $(self.$refs.from_date).val();
            },


            setToDate(){
                var self = this;

                this.to_date = $(self.$refs.to_date).val();
            },

            itemClicked(item_id){
                location.replace('/requestDetails/'+item_id)
            },
            getIRFRequests(page){
                var self = this;
                axios.get('/getInternalRequests?page='+page)
                    .then(
                        function(response){

                            self.irf_requests = response.data.data;
                            self.pagination =  response.data.pagination;

                            //$('#internalRequestTbl').DataTable();


                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            changePage: function (page) {
                this.pagination.current_page = page;
                this.getIRFRequests(this.pagination.current_page);
            },
            searchItem(){
                var self = this;


                self.loading = true;

                if( self.to_date != "" && self.from_date != "" ){

                    let from_date = "";
                    let to_date = "";


                    if(self.from_date.trim() == ""){
                        from_date = "no_date";
                    }
                    else{
                        from_date = self.from_date;
                    }

                    if(self.to_date.trim() == ""){
                        to_date = "no_date";
                    }
                    else{
                        to_date = self.to_date;
                    }



                    axios.get('/filterInternalRequests/'+from_date+"/"+to_date+"?page="+this.pagination.current_page)
                        .then(
                            function(response){

                                self.loading = false;

                                self.irf_requests = response.data.data;
                                self.pagination =  response.data.pagination;

                            }
                        )
                        .catch(
                            function(error){

                                self.loading = false;

                            });
                }
                else{
                    self.$toastr.e("Please select a date range");
                }
            }
        },
        components:{

        },
        computed: {
            isActived: function () {
                return this.pagination.current_page;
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
            }
        }
    }
</script>
