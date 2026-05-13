<template>
    <div >

        <form action="/createDepartment" v-on:submit.prevent="validateBeforeSubmit" class="form-horizontal" method="post" >

            <input type="hidden" name="_token" :value="csrf" />

            <div class="form-body">

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Department Name</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" placeholder="" v-model="department_name" name="department_name" id="department_name" required>

                            </div>
                        </div>
                    </div>
                    <!--/span-->
                    <div class="col-md-6">
                        <div class="form-group  row">
                            <label class="control-label text-right col-md-3">Department Code</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control " v-model="dept_code" placeholder="" name="dept_code" id="dept_code" required />

                            </div>
                        </div>
                    </div>
                    <!--/span-->
                </div>
                <!--/row-->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Department Email Address</label>
                            <div class="col-md-9">
                                <input type="email" class="form-control " v-model="email_address" placeholder="" name="email_address" >
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Department Head</label>
                            <div class="col-md-9">
                                <select v-model="department_selected"  class="form-control" name="department_head" id="department_head" >
                                    <option value=""> -- Select -- </option>
                                    <option v-for="user in department_heads" :value="user.id"> {{ user.name}} </option>
                                </select>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Employees</label>
                            <div class="col-md-9">
                                <!--<select class="form-control custom-select" multiple  name="employees[]" id="employees" required>
                                    <option  > {{ employee.full_name}} </option>
                                </select>-->

                                <multiselect :multiple="true"  v-model="selected_users" :options="users"  placeholder="Search employee"  label="name" track-by="name"></multiselect>


                            </div>
                        </div>
                    </div>
                    <!--<div class="col-md-6">
                        <div class="form-group row">
                            <label class="control-label text-right col-md-3">Warehouse</label>
                            <div class="col-md-9">
                                <select v-model="warehouse"  class="form-control" name="warehouse" id="warehouse" required>
                                    <option value=""> &#45;&#45; Select &#45;&#45; </option>
                                    <option v-for="warehouse in warehouses" :value="warehouse.id"> {{ warehouse.name}} </option>
                                </select>
                            </div>
                        </div>
                    </div>-->
                </div>

               <!-- <hr>

                <div style="background-color: #ebf0fa;padding:20px;">
                    <div class="row">

                        <div class="col-md-6">

                            <div class="text-center">
                                <h3>External Requisition Approvals</h3>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <br/>
                                    <div v-for="irf_approver in irf_approvers " class="form-group row">
                                        <div  class="custom-control custom-checkbox ">

                                            <input type="checkbox" class="custom-control-input" :id="'irf_'+irf_approver.id" name="irf_approvals[]" :value="irf_approver" v-model="irf_approvals">
                                            <label class="custom-control-label" :for="'irf_'+irf_approver.id">{{ irf_approver.name }}</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group row">
                                        <div class="text-center">
                                            <h5>Approvers List (first to last)</h5>
                                        </div>
                                        <hr/>

                                        <draggable v-model="irf_approvals" class="dragArea" :options="{group:'people'}">

                                            <li style="cursor: grab;" class="list-group-item" v-for="element in irf_approvals" :key="element.id">
                                                <i class="fa fa-arrows-alt" aria-hidden="true"></i> <strong>{{element.name}}</strong> - {{ element.role }}
                                            </li>
                                        </draggable>
                                    </div>
                                </div>

                            </div>

                        </div>
                        <div class="col-md-6">
                            <div class="text-center">
                                <h3>Purchase Order Approvals</h3>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <br/>
                                    <div v-for="po_approver in po_approvers " class="form-group row">
                                        <div  class="custom-control custom-checkbox ">

                                            <input type="checkbox" class="custom-control-input" :id="'po_'+po_approver.id" name="po_approvals[]" :value="po_approver" v-model="po_approvals">
                                            <label class="custom-control-label" :for="'po_'+po_approver.id">{{ po_approver.name }}</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group row ">
                                        <div class="text-center">
                                            <h5>Approvers List (first to last)</h5>
                                        </div>
                                        <hr/>

                                        <draggable v-model="po_approvals" class="dragArea" :options="{group:'people'}">

                                            <li style="cursor: grab;" class="list-group-item" v-for="element in po_approvals" :key="element.id">
                                                <i class="fa fa-arrows-alt" aria-hidden="true"></i> <strong>{{element.name}}</strong> - {{ element.role }}
                                            </li>
                                        </draggable>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>-->


            </div>


            <hr/>
            <div class="form-actions">
                <div class="row">
                    <div class="col-md-12">

                        <vue-ladda :loading="loading"  data-style="slide-left" button-class="btn pull-right btn-sm  btn-info">Submit</vue-ladda>


                    </div>
                </div>
            </div>
        </form>

        <sweet-modal ref="successdepartmentinfo" icon="success">
            New department created.
        </sweet-modal>

        <sweet-modal ref="errordepartment" icon="error">
            {{ error_message }}
        </sweet-modal>
    </div>
</template>

<script>

    //var _ = require('lodash/core');

    import Multiselect from 'vue-multiselect';
    import {SweetModal} from 'sweet-modal-vue';
    import VueLadda from 'vue-ladda';
    import draggable from 'vuedraggable'




    export default {
        name: 'create-department-form',
        data: () => ({
            users:[],
            department_name:"",
            warehouse:"",
            dept_code:"",
            email_address:"",
            selected_users:[],
            department_selected:0,
            department_heads:[],
            error_message:"",
            irf_approvers:[],
            po_approvers:[],
            po_approvals:[],
            irf_approvals:[],
            loading:false,
            filtered_employees: [],
            warehouses:[],
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getAllUsers();
            this.getWarehouses();
            this.getIRFApprovers();
            this.getPOApprovers();
        },

        methods:{

            add: function() {
                this.list.push({
                    name: 'Juan'
                });
            },
            replace: function() {
                this.list = [{
                    name: 'Edgard'
                }]
            },
            validateBeforeSubmit(){

                this.submitRequest();

            },

            submitRequest(){

                var self = this;

                let employees = self.selected_users.map(function (value, index, array) {

                    return  value.id;

                });


                this.loading = true;

                axios.post('/createDepartment',{
                    department_head:self.department_selected,
                    department_name: self.department_name,
                    dept_code:self.dept_code,
                    email_address: self.email_address,
                    department_employees:employees,
                    warehouse:self.warehouse,
                    irf_approvals: self.irf_approvals,
                    po_approvals: self.po_approvals,

                })
                    .then(
                        function(response){

                            self.loading = false;


                            if(response.data.status_code == 200){

                                self.$refs.successdepartmentinfo.open();

                                location.replace("/allDepartments");

                            }
                            else{
                                self.error_message = response.data.message;

                                self.$refs.errordepartment.open();
                            }




                        }
                    )
                    .catch(
                        function(error){
                            self.loading = false;

                            self.$refs.errordepartment.open();

                            console.log(error);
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
            getAllUsers(){
                var self = this;

                axios.get('/getUEmployees')
                    .then(
                        function(response){


                            self.users = response.data;
                            self.department_heads = response.data;
                            self.filtered_employees = response.data;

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
            }
        },

        components:{
            Multiselect,
            SweetModal,
            'vue-ladda': VueLadda,
            draggable,

        },

        watch:{
            department_selected: function (val) {
                this.filtered_employees = this.users.filter( user => user.id !== this.department_selected);
            }

        }
    }
</script>
