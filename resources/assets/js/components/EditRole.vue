<template>
    <div >

        <loading :active.sync="isLoading"
                 :can-cancel="false"
                 :is-full-page="fullPage"></loading>

        <div class="container">
            <form action="#" class="form-horizontal" v-on:submit.prevent="validateBeforeSubmit" method="post">

                <input type="hidden" name="_token" :value="csrf" />

                <div class="form-body">
                    <div class="row mb-5">
                        <div class="col-md-6">
                            <div class="form-group">
                              <label class="control-label"><strong>Role Name: </strong></label><br/>
                                <input v-model="role_name" v-validate="'required'" type="text" class="form-control" placeholder="" name="role_name" id="role_name"  />

                                <span class="label label-danger">{{ errors.first('role_name') }}</span>

                            </div>
                        </div>
                    </div>

                    <table class="table table-bordered">
                        <tr>
                            <th>Permission</th>
                            <th>View</th>
                            <th>View(Own)</th>
                            <th>Create</th>
                            <th>Edit</th>
                            <th>Delete</th>
                            <th>Approve</th>
                        </tr>
                        <tr v-for="permission in permissions">
                            <td>{{ permission.name }}</td>
                            <td><input type="checkbox" v-show="permission.view" class="form-control" name="view_role[]" v-model="role_permissions" :value="'View '+permission.name" /></td>
                            <td><input type="checkbox" v-show="permission.view_own" class="form-control" name="view_own_role[]" v-model="role_permissions" :value="'View Own '+permission.name" /></td>
                            <td><input type="checkbox" v-show="permission.create" class="form-control" name="create_role[]" v-model="role_permissions" :value="'Create '+permission.name" /></td>
                            <td><input type="checkbox" v-show="permission.edit" class="form-control" name="edit_role[]" v-model="role_permissions" :value="'Edit '+permission.name" /></td>
                            <td><input type="checkbox" v-show="permission.del" class="form-control" name="delete_role[]" v-model="role_permissions" :value="'Delete '+permission.name" /></td>
                            <td><input type="checkbox" v-show="permission.approve" class="form-control" name="approve_role[]" v-model="role_permissions" :value="'Approve '+permission.name" /></td>
                        </tr>
                    </table>

                </div>
                <hr>
                <div class="form-actions">
                    <div class="row">
                        <div class="col-md-12">

                            <vue-ladda :loading="loading"  data-style="slide-left" button-class="btn btn-success pull-right">Save</vue-ladda>


                        </div>
                    </div>
                </div>
            </form>
        </div>

    </div>
</template>

<script>

    import VeeValidate from 'vee-validate';
    import VueLadda from 'vue-ladda';
    import Toastr from 'vue-toastr';
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';


    require('vue-toastr/src/vue-toastr.scss');

    Vue.use(Toastr);
    Vue.use(VeeValidate);
    Vue.component('vue-ladda', VueLadda);

    export default {
        name: 'create-role-form',
        data: () => ({
            update: false,
            database: {},
            isLoading: false,
            fullPage: true,
            role_name:"",
            previous_role:"",
            role_permissions:[],
            companies:[],
            permissions:[
                {
                    name: "Purchase Orders",
                    view: true,
                    view_own: true,
                    create: true,
                    edit: true,
                    del: true,
                    approve:true
                },
                {
                    name: "Request For Quotation",
                    view: true,
                    view_own: false,
                    create: true,
                    edit: true,
                    del: true,
                    approve:true
                },
                {
                    name: "Inventory Requests",
                    view: true,
                    view_own: false,
                    create: true,
                    edit: true,
                    del: true,
                    approve:true
                },
                {
                    name: "Employees",
                    view: true,
                    view_own: false,
                    create: true,
                    edit: true,
                    del: true,
                    approve:false
                },
                {
                    name: "Suppliers",
                    view: true,
                    view_own: false,
                    create: true,
                    edit: true,
                    del: true,
                    approve:true
                },
                {
                    name: "Budgets",
                    view: true,
                    view_own: false,
                    create: true,
                    edit: true,
                    del: true,
                    approve:false
                },
                {
                    name: "Tax",
                    view: true,
                    view_own: false,
                    create: true,
                    edit: true,
                    del: true,
                    approve:false
                },
                {
                    name: "Company Settings",
                    view: true,
                    view_own: false,
                    create: true,
                    edit: true,
                    del: true,
                    approve:false
                }
            ],
            loading:false,
            role_id:"",
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
          let url_arr = location.href.split("/");

          this.role_id = url_arr[4];

          console.log(this.role_id);

          this.getRoleAndPermissions();
        },
        methods:{

          getRoleAndPermissions(){
            var self = this;


            axios.get('/getRoleAndPermissions/'+this.role_id)
                .then(function (response) {
                    console.log(response.data);
                    self.role_permissions = response.data.permissions;
                    self.role_name = response.data.role_name;
                })
                .catch(function (error) {
                  self.loading = false;

                  console.log(error);

                  self.$toastr.e("An error occurred. please try again");
                });
          },
            editRole(){
                var self = this;

                this.isLoading = true;

                axios.post('/editRole', {
                    role: self.role_name,
                    permissions: self.role_permissions,

                })
                    .then(function (response) {


                        self.isLoading = false;

                        if(response.data.status_code == 200){

                          self.$toastr.s("Role updated");

                          location.replace("/settings");


                        }
                        else{
                            self.$toastr.e(response.data.message);
                        }
                    })
                    .catch(function (error) {
                        self.loading = false;

                        console.log(error);

                        self.$toastr.e("An error occurred. please try again");
                    });
            },

            validateBeforeSubmit(){
                var self = this;

                this.$validator.validateAll().then((result) => {
                    if (result){
                        self.editRole();
                    }

                    //alert('Correct them errors!');
                });
            }
        },

        components:{
            'vue-ladda': VueLadda,
            Loading
        }
    }
</script>
