export default {
    data: () => ({
        error_message: "",
        validation_errors: [],
    }),
    methods: {
        getErrors(error, default_message = null) {
            console.log(error);
            if (error.response) {
                console.log('error.response.status');
                console.log(error.response.status);
                if (error.response.status == 422) {
                    console.log("validation");
                    const errorObject = error.response.data.errors;
                    console.log(JSON.stringify('errorObject'));
                    console.log(JSON.stringify(errorObject));
                    this.error_message = Object.values(errorObject)[0];
                    console.log(this.error_message);
                    this.validation_errors = error.response.data;
                    return;
                }

                if (error.response.data && error.response.data.message) {
                    this.error_message = error.response.data.message;
                    return;
                }

                if (error.response.status == 500 || error.response.status == 404) {
                    this.error_message = "Server Error. Contact Admin";
                    return;

                }

                if (default_message !== null) {
                    this.error_message = default_message;
                }
                return;
            }
            if (typeof error === 'string') {
                this.error_message = error;
                return;
            }
            if (default_message !== null) {
                this.error_message = default_message;
            }
        }
    }
}
