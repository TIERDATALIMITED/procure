
import create_request from './components/CreateRequest';
import all_requests from './components/AllInternalRequests';
import department_inventory from './components/DepartmentInventoryItems';
import department_issues from './components/AllDepartmentItemsIssued';
import create_temp_request from './components/CreateTempRequest';

new Vue({
    el: '#internal_requests',
    data: {

    },
    methods:{

    },
    components:{
        create_request,
        all_requests,
        department_inventory,
        department_issues,
        create_temp_request
    },

    computed:{


    },
    mounted: function (){

        //this.getRestaurantMenuItems();

    }

});