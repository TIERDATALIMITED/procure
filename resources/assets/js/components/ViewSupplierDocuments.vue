<template>
    <div>
        <loading :active.sync="isLoading" :can-cancel="false" :is-full-page="fullPage"></loading>

        <ul style="list-style-type:none;">
            <!-- <li>
                <strong>KRA Pin:</strong>
                <a v-if="supplier.kra_pin" style="font-weight:bold;font-size:1em;text-decoration: underline;"
                    target="_blank" :href="supplier.kra_pin">{{ 'View Document' }}</a>
                <span v-else>No document found</span>
            </li> -->
            <li>
                <strong>SRF:</strong>
                <a v-if="supplier.srf" style="font-weight:bold;font-size:1em;text-decoration: underline;"
                    target="_blank" :href="supplier.srf">{{ 'View Document' }}</a>
                <span v-else>No document found</span>
            </li>
            <li>
                <strong>Tax Pin:</strong>
                <a v-if="supplier.tax_pin" style="font-weight:bold;font-size:1em;text-decoration: underline;"
                    target="_blank" :href="supplier.tax_pin">{{ 'View Document' }}</a>
                <span v-else>No document found</span>
            </li>
            <li>
                <strong>Payment Details:</strong>
                <a v-if="supplier.payment_details" style="font-weight:bold;font-size:1em;text-decoration: underline;"
                    target="_blank" :href="supplier.payment_details">{{ 'View Document' }}</a>
                <span v-else>No document found</span>
            </li>
            <li>
                <strong>Identification:</strong>
                <a v-if="supplier.identification" style="font-weight:bold;font-size:1em;text-decoration: underline;"
                    target="_blank" :href="supplier.identification">{{ 'View Document' }}</a>
                <span v-else>No document found</span>
            </li>
            <!-- Add similar sections for other document types -->
        </ul>
    </div>
</template>
<script>
import Loading from 'vue-loading-overlay';


export default {
    name: "view_supplier_documents",
    data: () => ({
        supplier: {},
    }),

    mounted() {
        this.getSupplierDocuments();
    },

    components: {
        Loading,
    },
    methods: {
        getSupplierDocuments() {
            this.isLoading = true;
            axios.get('/getSupplierDocuments')
                .then((response) => {
                    this.supplier = response.data;
                    console.log(this.supplier);
                    this.isLoading = false;
                })
                .catch((error) => {
                    console.log(error);
                    this.isLoading = false;
                });
        },
    }
}

</script>