import create_supplier from './components/CreateSupplier.vue';
import all_suppliers from './components/AllSuppliers.vue';
import edit_supplier from './components/EditSupplier';
import create_temp_supplier from './components/CreateTempSupplier.vue';
import approve_supplier from './components/ApproveSupplier.vue';
import create_supplier_prequalification from './components/CreateSupplierPreQualification.vue';
import supplier_pqs from './components/SupplierPQs.vue';
import edit_supplier_prequalification from './components/EditSupplierPreQualification.vue';

new Vue({
    el: '#supliers',
    data: {

    },
    methods:{

    },

    components:{
        create_supplier,
        all_suppliers,
        edit_supplier,
        create_temp_supplier,
        approve_supplier,
        create_supplier_prequalification,
        supplier_pqs,
        edit_supplier_prequalification
    },

    computed:{


    },
    mounted: function (){

        //this.getRestaurantMenuItems();

    }

});