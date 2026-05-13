
<script  type="text/javascript" src="{{ mix('/js/app.js') }}"></script>

<script type="text/javascript"  src="/plugins/bootstrap/js/popper.min.js"></script>
<script type="text/javascript"  src="/plugins/bootstrap/js/bootstrap.min.js"></script>
<script type="text/javascript"  src="/plugins/d3/d3.min.js"></script>
<script type="text/javascript"  src="/plugins/c3-master/c3.min.js"></script>
<script type="text/javascript"  src="/plugins/footable/js/footable.all.min.js"></script>
<script src="/plugins/bootstrap-select/bootstrap-select.min.js" type="text/javascript"></script>
<script type="text/javascript"  src="/plugins/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
<script type="text/javascript"  src="/plugins/switchery/dist/switchery.min.js"></script>
<script  src="/plugins/select2/dist/js/select2.full.min.js" type="text/javascript"></script>
<script src="/plugins/bootstrap-select/bootstrap-select.min.js" type="text/javascript"></script>
<script type="text/javascript"  src="/plugins/bootstrap-tagsinput/dist/bootstrap-tagsinput.min.js"></script>
<script  src="/plugins/bootstrap-touchspin/dist/jquery.bootstrap-touchspin.js" type="text/javascript"></script>
<script src="/plugins/dff/dff.js" type="text/javascript"></script>
<script type="text/javascript"  src="/plugins/styleswitcher/jQuery.style.switcher.js"></script>
<script type="text/javascript"  src="/plugins/datatables/jquery.dataTables.min.js"></script>
<script type="text/javascript"  src="/plugins/dropzone-master/dist/dropzone.js"></script>
<script type="text/javascript"  src="/plugins/dropify/dist/js/dropify.min.js"></script>
<script type="text/javascript"  src="/js/chat.js"></script>
<script type="text/javascript"  src="/js/perfect-scrollbar.jquery.min.js"></script>
<script type="text/javascript"  src="/js/waves.js"></script>
<script type="text/javascript"  src="/js/sidebarmenu.js"></script>
<script type="text/javascript"  src="/js/custom.min.js"></script>
<script type="text/javascript"  src="/js/fileinput.min.js"></script>

<script type="text/javascript"  src="/js/dataTables.buttons.min.js"></script>
<script type="text/javascript"  src="/js/buttons.flash.min.js"></script>
<script type="text/javascript"  src="/js/jszip.min.js"></script>
<script type="text/javascript"  src="/js/pdfmake.min.js"></script>
<script type="text/javascript"  src="/js/vfs_fonts.js"></script>
<script type="text/javascript"  src="/js/buttons.html5.min.js"></script>
<script type="text/javascript"  src="/js/buttons.print.min.js"></script>
<script type="text/javascript"  src="/js/jasny-bootstrap.js"></script>

<script type="text/javascript" src="/plugins/multiselect/js/jquery.multi-select.js"></script>

<script type="text/javascript" >
    $(document).ready(function() {

        $('#department_employees').multiSelect();
        $('#department').multiSelect();
        $('.dropify').dropify();
        $(".select2").select2();


        $('#select-all-employees').click(function() {
            $('#department_employees').multiSelect('select_all');
            return false;
        });


        $('#deselect-all-employees').click(function() {
            $('#department_employees').multiSelect('deselect_all');
            return false;
        });

        $('#select-all-departments').click(function() {
            $('#department').multiSelect('select_all');
            return false;
        });


        $('#deselect-all-departments').click(function() {
            $('#department').multiSelect('deselect_all');
            return false;
        });

        $('#edited_department_employees').multiSelect();

        //$('#edited_department_employees').multiSelect('select_all');

        $('#select-all-edited-employees').click(function() {
            $('#edited_department_employees').multiSelect('select_all');
            return false;
        });



        $('#deselect-all-edited-employees').click(function() {
            $('#edited_department_employees').multiSelect('deselect_all');
            return false;
        });


        $('#budgets').multiSelect();

        $('#select-all-budgets').click(function() {
            $('#budgets').multiSelect('select_all');
            return false;
        });

        $('#deselect-all-budgets').click(function() {
            $('#budgets').multiSelect('deselect_all');
            return false;
        });


        $(".userfile").fileinput({
            showRemove:false,
            showPreview: true,
            showUpload:false,
            height:300,
            multiple:false,
            maxFileCount:1,
            uploadUrl: '/createCategory',
            uploadAsync: false,
            browseLabel: "Select File",
            allowedFileExtensions: ["jpg", "png","jpeg","doc","docx","pdf"]
        });

        $('#example23').DataTable({
            dom: 'Bfrtip',
            buttons: [
                'excel', 'pdf', 'print'
            ]
        });

        $('table#items-table tbody tr td button').on('click',function(e){

            var item_id = $(this).attr("data-item-id");

            var item_name = $(this).attr("data-item-name");

            $('#add-quotation-title').html(item_name +" - quotation");

            $('#quoation-item-id').val(item_id);

            $('#add-quotation').modal("show");

        });

        $('table#quotations-tbl tbody tr td button').on('click',function(e){

            var quotation_id = $(this).attr("data-quotation-id");
            var item_name = $(this).attr("data-item-name");
            var supplier = $(this).attr("data-supplier");
            var item_id =  $(this).attr("data-item-id");
            var irf_id =  $(this).attr("data-irf-id");



            $('#supplier_name').html(supplier);
            $('#item_name').html(item_name);

            $('#confirmation_link').attr("href","/approveQuotation/"+irf_id+"/"+supplier+"/"+item_id+"/"+item_name+"/"+quotation_id);

            $('#confirm_supplier_modal').modal("show");

        })


    });
</script>




<script type="text/javascript">
    $('.mydatepicker, #datepicker').datepicker();


    $('.filter-dates').datepicker({
        format: 'yyyy-mm-dd',
        orientation: 'bottom'
    });

</script>

</body>

</html>