import all_departments from './components/AllDepartments.vue';
import create_department from './components/CreateDepartment.vue';
import edit_department from './components/EditDepartment';

new Vue({
    el: '#departments_div',
    data: {

    },
    methods:{


    },

    components:{
        all_departments,
        create_department,
        edit_department
    },

    computed:{


    },
    mounted: function (){

        //this.getRestaurantMenuItems();

    }

});