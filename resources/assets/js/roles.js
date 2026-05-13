import roles from './components/Roles.vue';
import create_role from './components/CreateRole.vue';
import edit_role from './components/EditRole.vue';

new Vue({
    el: '#roles',
    data: {

    },
    methods:{
    },

    components:{
        roles,
        create_role,
        edit_role
    },
    computed:{


    },
    mounted: function (){

        //this.getRestaurantMenuItems();

    }

});