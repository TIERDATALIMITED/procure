import all_irfs from './components/AllIRFs.vue';
import create_irf from './components/CreateIRF.vue';
import items_request from './components/ItemsRequest';
import edit_irf from './components/EditIRF.vue';
import duplicate_irf from './components/CopyIRF.vue';

new Vue({
    el: '#internal_requisition',
    data: {

    },
    methods:{

    },

    components:{
        all_irfs,
        create_irf,
        items_request,
        edit_irf,
        duplicate_irf
    },

    computed:{


    },
    mounted: function (){

        //this.getRestaurantMenuItems();

    }

});