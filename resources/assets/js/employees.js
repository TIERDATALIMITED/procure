import create_employee from './components/CreateEmployee.vue';
import all_employees from './components/AllEmployees.vue';
import edit_employee from './components/EditEmployee.vue';

new Vue({
    el: '#employees_div',
    data: {

    },
    methods:{


    },

    components:{
        create_employee,
        all_employees,
        edit_employee
    },

    computed:{


    },
    mounted: function (){

        //this.getRestaurantMenuItems();

    }

});