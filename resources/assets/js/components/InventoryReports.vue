<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"

                 :is-full-page="fullPage"></loading>

      <div class="row">

        <div class="col-md-12">
          <h3>Inventory Reports</h3>
          <ul>
            <li><a style="text-decoration: underline;" href="/dailyStockReport">Daily Stock Movement Report</a></li>
            <li><a style="text-decoration: underline;" href="/voidedStockReport">Voided Stock Report</a></li>
            <li><a style="text-decoration: underline;" href="/stockReport">Stock Report</a></li>
            <li><a style="text-decoration: underline;" href="/low_inventory_items">Low Inventory Reports</a></li>
            <li><a style="text-decoration: underline;" href="/deliveryReport">Delivery Reports</a></li>
          </ul>
        </div>

      </div>




    </div>
</template>

<script>

    import {SweetModal} from 'sweet-modal-vue';
    import VueLadda from 'vue-ladda';
    import Toastr from 'vue-toastr';
    import Multiselect from 'vue-multiselect';

    require('vue-toastr/src/vue-toastr.scss');
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    Vue.component('vue-ladda', VueLadda);
    Vue.use(Toastr);

    export default {
        name: 'irfs',
        data: () => ({
          rowsPerPageItems: [50, 100, 150, 200],
            headers: [
              { text: 'Date', value: 'date' , sortable: false},
              { text: 'Customer', value: 'customer' , sortable: false},
              { text: 'Prepared By', value: 'raised_by' , sortable: false},
              { text: 'Products', value: 'items' , sortable: false},
              { text: 'Status', value: 'status' , sortable: false},
              { text: 'Type', value: 'type' , sortable: false},
              { text: 'Update', value: 'options' , sortable: false}
            ],
            comments:"",
            items_selected:"",
            show_actions:false,
            irf_requests: [],
            selected_items:[],
            filtered_irf_requests:[],
            departments:[],
            department:"",
            item:{},
            loading:false,
            isLoading: false,
            fullPage: true,
            allSelected: false,
            error_message:"",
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
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getIRFRequests(this.pagination.current_page);
            this.getAllDepartments();
        },
        methods:{

            validateBeforeSubmit(){
                this.$refs.reject_request.close();

                let self = this;

                this.isLoading = true;

                axios.post("/rejectDepartmentRequest",{
                    comments: this.comments,
                    request_id: this.item.id
                })
                    .then(
                    function(response){

                        self.isLoading = false;

                       if(response.data.status_code == 200){
                           self.$refs.successitemsIssued.open();
                           location.replace("/inventory_requests");
                       }
                       else{
                           this.error_message = response.data.message;
                           self.$refs.errorRequest.open();
                       }


                    }
                )
                    .catch(
                        function(error){

                            self.isLoading = false;
                            console.log(error);
                        });;


            },
            rejectRequest(item){
                this.item = item;
                this.$refs.reject_request.open();
            },
            filterByDates(){
                this.from_date = $("#from_date").val();
                this.to_date = $("#to_date").val();

                if(this.from_date != ""){

                    if(this.to_date != "") {
                        this.getRequestsByDates(this.from_date, this.to_date,this.pagination.current_page);
                    }
                    else{
                        alert("Please select a date range!");
                    }
                }
                else{
                    alert("Please select a date range!");
                }
            },
            getRequestsByDates(from_date_pr, to_date_pr,page){

                let self = this;

                this.isLoading = true;

                axios.get('/getRequestsByDates/'+from_date_pr+"/"+to_date_pr+"?page="+page)
                    .then(
                        function(response){

                            self.isLoading = false;

                            self.filtered_irf_requests = self.irf_requests = response.data.data;
                            self.pagination =  response.data.pagination;


                        }
                    )
                    .catch(
                        function(error){

                            self.isLoading = false;
                            console.log(error);
                        });
            },
            nameWithLang ({ department_name }){
                return `${department_name}`
            },
            selectAll(){

                if(!this.allSelected){
                    this.selected_items = this.getIRFByStatus();

                    this.allSelected = true;
                }
                else{
                    this.allSelected = false;
                    this.selected_items = [];
                }

            },
            getIRFByStatus(){
                return this.filtered_irf_requests.filter(function (irf) {
                    return irf.status.match(/approved/g) !== null && irf.status.match(/approved/g).length > 0;
                })
            },
            checkIfIssued(irf_request){

            },

            filterByDepartments(){
                this.isLoading = true;

                var self = this;
                axios.get('/getItemsRequestsByDepartment/'+this.department.department_id)
                    .then(
                        function(response){

                            self.isLoading = false;

                            self.filtered_irf_requests = self.irf_requests = response.data.data;
                            self.pagination =  response.data.pagination;

                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;

                            console.log(error);
                        });
            },

            getAllDepartments(){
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

            openCommentsModal(action_type){

            },

            filterRequests(filter_type){
                this.isLoading = true;
                //filter from database
                var self = this;
                axios.get('/getItemsRequests/'+filter_type+"?page=1")
                    .then(
                        function(response){
                            self.isLoading = false;

                            self.filtered_irf_requests = self.irf_requests = response.data.data;
                            self.pagination =  response.data.pagination;

                        }
                    )
                    .catch(
                        function(error){
                            self.isLoading = false;
                            console.log(error);
                        });

            },
            setFromDate(){
                var self = this;

                this.from_date = $(self.$refs.from_date).val();
            },


            setToDate(){
                var self = this;

                this.to_date = $(self.$refs.to_date).val();
            },
            confirmIssue(){

                this.$refs.issue_entry.close();

                this.isLoading = true;

                var  self = this;

                axios.post('/issueItemsIrf', {
                    item_id: self.item.id
                }).then(function (response){


                    if(response.data.status_code == 200){

                        location.replace("/deliveryNote/"+self.item.id);
                    }
                    else{
                        self.$refs.erroritemsIssued.open();
                    }

                })
                    .catch(function (error) {

                        self.$refs.loading.close();

                        self.$refs.erroritemsIssued.open();
                    });
            },

            getIRFRequests(page){
                var self = this;
                axios.get('/getItemsRequests/all?page='+page)
                    .then(
                        function(response){

                            self.filtered_irf_requests = self.irf_requests = response.data.data;
                            self.pagination =  response.data.pagination;

                        }
                    )
                    .catch(
                        function(error){
                            console.log(error);
                        });
            },
            issueItems(irf_request){
                this.$refs.issue_entry.open();
                this.item = irf_request;

            },
            filterItem(){
                var self = this;


                self.loading = true;

                if(self.to_date != "" && self.from_date != ""){

                    let from_date = "";
                    let to_date = "";
                    let search_item = "";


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



                    axios.get('/searchInventoryItem/'+from_date+"/"+to_date+"?page="+this.pagination.current_page)
                        .then(
                            function(response){

                                self.loading = false;

                                self.inventory_items = response.data.data.data ;
                                self.pagination =  response.data.pagination;

                            }
                        )
                        .catch(
                            function(error){

                                self.loading = false;

                            });
                }
                else{
                    self.$toastr.e("Please select dates");
                }
            },
            changePage: function (page) {
                this.pagination.current_page = page;
                this.getIRFRequests(this.pagination.current_page);
            }
        },
        watch:{
            department(){
                this.filterByDepartments();
            },
            selected_items(){
                if(this.selected_items.length > 0){
                    this.show_actions = true;
                }
                else{
                    this.show_actions = false;
                }
            }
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
        },
        components:{
            SweetModal,
            Loading,
            Multiselect,
            'vue-ladda': VueLadda
        }
    }
</script>
