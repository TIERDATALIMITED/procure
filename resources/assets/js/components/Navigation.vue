<template>
        <div>
            <div class="sidebar-left open rtl-ps-none" data-perfect-scrollbar="" data-suppress-scroll-x="true">
                <ul class="navigation-left">
                    <li class="nav-item" v-if="view_landing_page && !permissions.includes('Inventory') && !permissions.includes('Inventory Team Member')" ><a class="nav-item-hold" href="/"><i class="nav-icon i-Bar-Chart"></i><span class="nav-text">Home</span></a>
                        <div class="triangle"></div>
                    </li>

                    <li class="nav-item" v-if="modules.includes('Purchase order') && !permissions.includes('Inventory') && !permissions.includes('Inventory Team Member')"><a class="nav-item-hold" href="/allPurchaseOrders"><i class="nav-icon i-Library"></i><span class="nav-text">Purchase Orders</span></a>
                        <div class="triangle"></div>
                    </li>

                    <li class="nav-item" v-if="modules.includes('Purchase order') && !permissions.includes('Inventory') && !permissions.includes('Inventory Team Member')" ><a class="nav-item-hold" href="/allIRFs"><i class="nav-icon i-Checkout-Bag"></i><span class="nav-text">Purchase Requests</span></a>
                        <div class="triangle"></div>
                    </li>

                    <li class="nav-item" v-if="permissions.includes('company admin') && !permissions.includes('Inventory')" ><a class="nav-item-hold" href="/rfq"><i class="nav-icon i-Computer-Secure"></i><span class="nav-text">Request for quotation</span></a>
                        <div class="triangle"></div>
                    </li>
                    <li class="nav-item" v-if="(permissions.includes('Inventory') || permissions.includes('Inventory Team Member') ) || permissions.includes('company admin') || modules.includes('Inventory')" ><a class="nav-item-hold" href="/inventory"><i class="nav-icon i-ATM"></i><span class="nav-text">Inventory</span></a>
                        <div class="triangle"></div>
                    </li>
                    <li class="nav-item" v-if="permissions.includes('company admin') && !modules.includes('Inventory')" ><a class="nav-item-hold" href="/internalRequests"><i class="nav-icon i-Checkout-Bag"></i><span class="nav-text">Inventory requests</span></a>
                        <div class="triangle"></div>
                    </li>
                    <li class="nav-item" v-if="permissions.includes('Procurement') && !modules.includes('Inventory')">
                        <a class="nav-item-hold" href="/allIRFs">
                            <i class="nav-icon i-Shopping-Cart"></i>
                            <span class="nav-text">Purchase requests</span>
                        </a>
                        <div class="triangle"></div>
                    </li>

                    <li class="nav-item" v-if="permissions.includes('company admin') && ( modules.includes('Purchase order') || modules.includes('Inventory') )" ><a class="nav-item-hold" href="/employees"><i class="nav-icon i-Suitcase"></i><span class="nav-text">Employees</span></a>
                        <div class="triangle"></div>
                    </li>

                    <li class="nav-item" v-if="permissions.includes('Supplier') && !permissions.includes('Inventory')" ><a class="nav-item-hold" href="/supplierRfqs"><i class="nav-icon i-Suitcase"></i><span class="nav-text">RFQs</span></a>
                        <div class="triangle"></div>
                    </li>
                    <li class="nav-item" v-if="permissions.includes('Supplier') && !permissions.includes('Inventory')" ><a class="nav-item-hold" href="/supplierPqs"><i class="nav-icon i-File-Excel"></i><span class="nav-text">Suppliers</span></a>
                      <div class="triangle"></div>
                    </li>

                    <li class="nav-item" v-if="(permissions.includes('company admin') || permissions.includes('Finance ') || permissions.includes('Finance')) && modules.includes('Purchase order')" ><a class="nav-item-hold" href="/allSuppliers"><i class="nav-icon i-Computer-Secure"></i><span class="nav-text">Suppliers</span></a>
                        <div class="triangle"></div>
                    </li>

                    <li class="nav-item" v-if="(permissions.includes('company admin') || permissions.includes('Finance ') || permissions.includes('Finance')) && modules.includes('Purchase order')" ><a class="nav-item-hold" href="/budgets"><i class="nav-icon i-Computer-Secure"></i><span class="nav-text">Budgets</span></a>
                        <div class="triangle"></div>
                    </li>

                    <li class="nav-item" v-if="permissions.includes('company admin') && (modules.includes('Purchase order') || modules.includes('Inventory'))"><a class="nav-item-hold" href="/allDepartments"><i class="nav-icon i-File-Clipboard-File--Text"></i><span class="nav-text">Departments</span></a>
                        <div class="triangle"></div>
                    </li>

                    <li class="nav-item" v-if="permissions.includes('company admin') && modules.includes('Purchase order')" ><a class="nav-item-hold" href="/taxes"><i class="nav-icon i-File-Clipboard-File--Text"></i><span class="nav-text">Taxes</span></a>
                        <div class="triangle"></div>
                    </li>

                   <!-- <li class="nav-item" v-if="permissions.includes('company admin')" data-item="humanResource"><a class="nav-item-hold" href="/humanResource"><i class="nav-icon i-Checked-User"></i><span class="nav-text">Human Resource</span></a>
                        <div class="triangle"></div>
                    </li>-->

                    <!--<li class="nav-item" v-if="permissions.includes('company admin') && modules.includes('Inventory')" ><a class="nav-item-hold" href="/inventory"><i class="nav-icon i-ATM"></i><span class="nav-text">Inventory</span></a>
                        <div class="triangle"></div>
                    </li>-->




                </ul>
            </div>
            <div class="sidebar-left-secondary rtl-ps-none" data-perfect-scrollbar="" data-suppress-scroll-x="true">
                &lt;!&ndash; Submenu Dashboards&ndash;&gt;

                <ul class="childNav" data-parent="humanResource">
                    <li class="nav-item"><a href="/humanResource"><i class="nav-icon i-File-Clipboard-Text&#45;&#45;Image"></i><span class="item-name">Shift Management</span></a></li>

                </ul>
            </div>
            <div class="sidebar-overlay"></div>
        </div>

       <!-- <nav class="sidebar-nav" >

            <loading :active.sync="isLoading"
                     :can-cancel="false"
                     :is-full-page="fullPage"></loading>

            <ul id="company_switch" class="nav-with-dropdown">
                &lt;!&ndash;<li style="background-color: #fff;padding-left: 10px;padding-right: 10px;">
                    <v-col class="d-flex" cols="4" sm="4">
                        <v-select
                                dense="true"
                                @change="switchCompany"
                                v-model="company"
                                :items="companies"
                                filled
                                item-text="name"
                                return-object
                                label="Change company"
                        ></v-select>
                    </v-col>
                </li>&ndash;&gt;

                <li>
                    <a class=" waves-effect waves-dark" href="#" aria-expanded="false"><i class="mdi mdi-home-outline"></i> <span class="hide-menu">{{ company.name }}</span> &nbsp;&nbsp; <i class="fa fa-caret-down"></i></a>
                    <ul aria-expanded="false" class="collapse">
                        <li @click="switchCompany(entity)" v-if="company.name != entity.name" v-for="entity in companies"><a href="#"> <i v-if="entity.name == 'Create new company'" class="fa fa-plus"></i> &nbsp;&nbsp; {{ entity.name }}</a></li>
                    </ul>
                </li>

            </ul>

            <ul id="sidebarnav" class="pull-right nav-with-dropdown">
                <li v-if="view_landing_page">
                    <a class="has-arrow waves-effect waves-dark" href="/" aria-expanded="false">&lt;!&ndash;<i class="mdi mdi-gauge"></i>&ndash;&gt;<span class="hide-menu">Home</span></a>
                </li>


                <li >
                    <a class="has-arrow waves-effect waves-dark" href="/allPurchaseOrders" aria-expanded="false">&lt;!&ndash;<i class="mdi mdi-book-open-variant"></i>&ndash;&gt;<span class="hide-menu"> Purchase Order</span></a>
                </li>

                <li v-if="permissions.includes('company admin')">
                    <a class="has-arrow waves-effect waves-dark" href="/employees" aria-expanded="false">&lt;!&ndash;<i class="mdi mdi-table"></i>&ndash;&gt;<span class="hide-menu">Employees</span></a>
                </li>
                <li v-if="permissions.includes('company admin') || permissions.includes('Finance ') || permissions.includes('Finance')" >
                    <a class="has-arrow waves-effect waves-dark" href="/allSuppliers" aria-expanded="false">&lt;!&ndash;<i class="mdi mdi-cast"></i>&ndash;&gt;<span class="hide-menu"> Suppliers</span></a>
                </li>


                <li v-if="permissions.includes('company admin') || permissions.includes('Finance ')" >
                    <a class="has-arrow waves-effect waves-dark" href="/budgets" aria-expanded="false">&lt;!&ndash;<i class="mdi mdi-calculator"></i>&ndash;&gt;<span class="hide-menu">Budgets</span></a>
                </li>

                <li >
                    <a v-if="departments.length > 0" style="background-color: #f75123;color:#fff;" class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false"><i style="color:#fff;" class="fa fa-plus"></i><span class="hide-menu"> New Purchase Request</span></a>
                    <a v-else style="background-color: #f75123;color:#fff;" class="has-arrow waves-effect waves-dark" href="/createPurchaseOrder" aria-expanded="false"><i style="color:#fff;" class="fa fa-plus"></i><span class="hide-menu"> New Purchase Request</span></a>
                    <ul aria-expanded="false" class="collapse" v-if="departments.length > 0">
                        <li  v-for="department in departments"><a :href="'/department/'+department.department_id+'/createPurchaseOrder'"> {{ department.department_name }}</a></li>
                    </ul>
                </li>
            </ul>

            <sweet-modal ref="createCompany" title="Create New Company"  >
                <form action="#" class="form-horizontal" v-on:submit.prevent="validateBeforeSubmit" method="post">
                    <input type="hidden" name="_token" :value="csrf" />
                    <div class="form-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="control-label">Company Name:</label> <br/>
                                    <div >
                                        <input autocomplete="off" v-model="company_name" v-validate="'required'" name="company_name" type="text" class="form-control" placeholder=""   />

                                        <span class="label label-danger">{{ errors.first('company_name') }}</span>

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <hr>
                    <div class="form-actions">
                        <div class="row">
                            <div class="col-md-12">

                                <button type="submit"   class="btn btn-success pull-right">Save</button>

                            </div>
                        </div>
                    </div>
                </form>
            </sweet-modal>

        </nav>-->


</template>

<script>
    import {SweetModal} from 'sweet-modal-vue';
    import VeeValidate from 'vee-validate';
    import Toastr from 'vue-toastr';
    require('vue-toastr/src/vue-toastr.scss');
    import Loading from 'vue-loading-overlay';
    import 'vue-loading-overlay/dist/vue-loading.css';

    Vue.use(Toastr);

    Vue.use(VeeValidate);

    export default {
        name: 'navigation',
        data: () => ({
            modules:[],
            permissions:[],
            notifications:[],
            company_name:"",
            company:{},
            companies:[],
            isLoading: false,
            fullPage: true,
            view_landing_page: false,
            departments:[],
            csrf: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }),
        mounted() {
            this.getPermissions();


        },
        methods:{

            getUnreadNotifications(){

                let self = this;

                axios.get('/unreadNotifications')
                    .then(function (response){

                        self.notifications = response.data
                    })
                    .catch(function (error) {
                        self.loading = false;
                        self.$toastr.e("An error occurred. Please try again");
                        console.log(error);
                    });
            },

            getPermissions(){
                let self = this;

                //this.isLoading = true;

                axios.get('/getUserPermissions')
                    .then(function (response){

                        self.isLoading = false;

                        self.permissions = response.data.permissions;

                        self.modules = response.data.modules;




                        self.view_landing_page = response.data.view_landing_page;

                    })
                    .catch(function (error) {
                        self.loading = false;
                        self.$toastr.e("An error occurred. Please try again");
                    });
            }



        },
        components:{
            SweetModal,
            Loading
        }
    }
</script>

<style>
    .v-text-field{
        padding-top: 0px;
        margin-top: 0px;
    }

    .mini-sidebar .sidebar-nav .nav-with-dropdown > li > ul > li a:hover{
        color:#fff;

    }

    .mini-sidebar .sidebar-nav .nav-with-dropdown > li > ul > li:hover{
        background-color: #000;
    }
</style>
