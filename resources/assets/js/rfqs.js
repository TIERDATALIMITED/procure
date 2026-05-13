import rfqs from './components/RequestForQuotations.vue';
import create_rfq from './components/CreateRFQ.vue';
import rfqs_supplier from './components/RequestForQuotationsSuppliers.vue';
import supplier_rfq_details from './components/SupplierRFQDetails.vue';
import supplier_rfq_submission from './components/SupplierRFQSubmission.vue';
import rfq_supplier_details from './components/RFQSuppliers.vue';
import rfq_details from './components/RFQDetails.vue';
import supplier_prequalification_submission from './components/SupplierPrequalificiationSubmission.vue';
import supplier_pre_details from './components/SupplierPRQDetails.vue';

new Vue({
    el: '#rfqs',
    data: {

    },
    methods:{
    },

    components:{
        rfqs,
        create_rfq,
        rfqs_supplier,
        supplier_rfq_details,
        supplier_rfq_submission,
        rfq_supplier_details,
        rfq_details,
        supplier_prequalification_submission,
        supplier_pre_details
    },

    computed:{

    },
    mounted: function (){

        //this.getRestaurantMenuItems();

    }

});