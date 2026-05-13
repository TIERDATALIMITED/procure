<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//ini_set('display_errors',true);

Route::group(['prefix' => 'super', 'middleware' => ['auth', 'super']], function () {
    Route::get("/", "AdminController@index");
    Route::post("/saveAccount", "AccountsController@saveAccount");
    Route::post("/updateAccount", "AccountsController@updateAccount");
    Route::get("/accounts", "AccountsController@getAccounts");
    Route::get("/companies/{account_id}", "AccountsController@getCompaniesPage");
    Route::get("/getCompaniesByAccount/{account_id}", "AccountsController@getCompaniesByAccount");
    Route::get("/createAllPermissions", "AccountsController@createAllPermissions");
    Route::get("/deleteAllPermissions", "AccountsController@deleteAllPermissions");
    Route::post("/updateCompanyLicenseExpiry", "AdminController@updateCompanyLicenseExpiry");
});

Route::group(['prefix' => 'admin', 'middleware' => ['auth', 'admin']], function () {
    Route::get("/", "CompanyController@index");
    Route::get("/employees", "EmployeesController@getAdminAllUsers");
    Route::post("/saveAccount", "AccountsController@saveAccount");
    Route::post("/updateAccount", "AccountsController@updateAccount");
    Route::get("/accounts", "AccountsController@getAccounts");
    Route::post("/archiveUserFromAllCompanies", "EmployeesController@archiveUserFromAllCompanies");
    Route::get('/getAllUsersByAccount', 'EmployeesController@getAllUsersByAccount');
    Route::get("/companies/{account_id}", "AccountsController@getCompaniesPage");
    Route::get("/getCompaniesByAccount", "CompanyController@getCompaniesByAccount");
    Route::post("/disableCompany", "CompanyController@disableCompany");
    Route::post("/activateCompany", "CompanyController@activateCompany");
    Route::get("/getEmployeesAdmin", "EmployeesController@getEmployeesAdmin");
    Route::get("/getEmployeesAdminPage/{company_id}", "EmployeesController@getEmployeesAdminPage");
    Route::get("/getArchivedEmployeesAdmin", "EmployeesController@getArchivedEmployeesAdmin");
    Route::post("/resetEmployeePasswordAdmin", "EmployeesController@resetEmployeePasswordAdmin");
    Route::get("/createAdminLicensedUser", "EmployeesController@createAdminLicensedUser");
    Route::post("/adminSaveLicensedUser", "EmployeesController@adminSaveLicensedUser");
    Route::get("/getAdminLicensedUsersPaginated", "EmployeesController@getAdminLicensedUsersPaginated");
    Route::get("/getActiveUsersfromCurrentCompany", "EmployeesController@getActiveUsersfromCurrentCompany");

});

Route::get("/runExpiryCron", "AccountsController@runExpiryCron");
Route::get('/login', 'SessionController@index')->name('login');
Route::post('/login', 'SessionController@loginUser');
Route::get('/forgotPassword', 'SessionController@forgotPassword')->name("forgot");
Route::post('/forgotPassword', 'SessionController@sendForgotPasswordEmail');
Route::get('/resetPassword/{email}/{exp_timestamp}', 'SessionController@changePassword');
Route::post('/resetPassword', 'SessionController@savePswd');
Route::post('/createUser', 'DatamigrationController@createUser');
Route::get('/updateFileURLS', 'DatamigrationController@updateFileURLS');
Route::get("/getIntendedURL", "SessionController@getIntendedURL");
Route::get("/test", "WebController@index");
Route::get("/getAccountExpiryDetails/{email}", "AccountsController@getAccountExpiryDetailsByEmail");




Route::get('/signup/{company_id}', 'SessionController@signup');
Route::post('/register', 'SessionController@registerUser');
Route::post('/checkIfEmailExists', 'SessionController@checkIfEmailExists');
Route::post('/sendVerificationCode', 'SessionController@sendVerificationCode');


Route::post('/uploadFile', 'PurchaseOrdersController@uploadFile');

Route::group(['middleware' => ['auth', 'tenant']], function () {
    Route::post("/submitSupplierPrequalification", "SuppliersController@submitSupplierPrequalification");
    Route::get("/exportSuppliers", "SuppliersController@exportSuppliers");
    Route::post("/makePQPayments", "SuppliersController@makePQPayments");
    Route::get('/prequalification/{pre_qualification_id}', 'SuppliersController@getPrequalificationPage');
    Route::get('/getSupplierPrequalificationDetails/{pre_qualification_id}', 'SuppliersController@getSupplierPrequalificationDetails');
    Route::get('/getEditableSupplierPrequalificationDetails/{pre_qualification_id}', 'SuppliersController@getEditableSupplierPrequalificationDetails');
    Route::get('/rfq', 'PurchaseOrdersController@rfqPage');
    Route::get('/newRFQ', 'PurchaseOrdersController@newRFQPage');
    Route::post('/createRFQ', 'PurchaseOrdersController@createRFQ');
    Route::post('/deleteDebit', 'PurchaseOrdersController@deleteDebit');
    Route::post('/archivePurchaseOrderBulk', 'PurchaseOrdersController@archivePurchaseOrderBulk');
    Route::post('/archivePurchaseRequestBulk', 'InventoryController@archivePurchaseRequestBulk');
    Route::post('/createSupplierPrequalification', 'SuppliersController@createSupplierPrequalification');
    Route::post('/editSupplierPrequalification', 'SuppliersController@editSupplierPrequalification');
    Route::post('/approvePrequalifiedSupplier', 'SuppliersController@approvePrequalifiedSupplier');
    Route::post('/rejectPrequalifiedSupplier', 'SuppliersController@rejectPrequalifiedSupplier');

    Route::get("/createRole", "AccountsController@createRole");
    Route::post("/addRole", "AccountsController@addRole");
    Route::get("/roles", "AccountsController@getRoles");
    Route::post("/editRole", "AccountsController@editRole");
    Route::get("/role/{role_id}", "AccountsController@getEditRolePage");
    Route::get("/getRoleAndPermissions/{role_id}", "AccountsController@getRoleAndPermissions");


    Route::get("/getAccountExpiryDetails", "AccountsController@getAccountExpiryDetails");
    Route::get('/getSupplierPrequalifications', 'SuppliersController@getSupplierPrequalifications');
    Route::get('/getRFQs', 'PurchaseOrdersController@getRFQs');
    Route::get('/getSupplierRFQs', 'PurchaseOrdersController@getSupplierRFQs');
    Route::get('/supplierRfqs', 'PurchaseOrdersController@supplierRfqsPage');
    Route::get('/supplierPqs', 'PurchaseOrdersController@supplierPQsPage');

    Route::get('/supplierRfqDetails/{rfq_id}', 'PurchaseOrdersController@supplierRfqDetailsPage');
    Route::get('/getRFQDetails/{rfq_id}', 'PurchaseOrdersController@getRFQDetails');
    Route::get('/rfqDetails/{rfq_id}/{supplier_id}', 'PurchaseOrdersController@getSupplierRFQDetails');
    Route::get('/prequalificationDetails/{prq_id}', 'SuppliersController@getPrequalificationsDetailsPage');
    Route::get('/getSupplierPRQDetails/{prq_id}', 'SuppliersController@getSupplierPRQDetails');

    Route::get('/rfqDetails/{rfq_id}', 'PurchaseOrdersController@getRFQSuppliersPage');
    Route::get('/getSuppliersByRFQ/{rfq_id}', 'PurchaseOrdersController@getSuppliersByRFQ');
    Route::get('/submitRFQ/{rfq_id}', 'PurchaseOrdersController@supplierRfqSubmissionPage');
    Route::post("/submitSupplierRFQ", "PurchaseOrdersController@submitSupplierRFQ");
    Route::post("/makeRFQPayments", "PurchaseOrdersController@makeRFQPayments");
    Route::post("/checkIfRFQHasBeenPaid", "PurchaseOrdersController@checkIfRFQHasBeenPaid");
    Route::post("/checkIfPQHasBeenPaid", "PurchaseOrdersController@checkIfPQHasBeenPaid");
    Route::get("/supplierRFQDetails/{rfq_id}/{supplier_id}", "PurchaseOrdersController@getSupplierRFQDetailsPage");
    //Route::post("/submitSupplierRFQ","PurchaseOrdersController@submitSupplierRFQ");
    Route::get('/approve/{po_id}/{user_id}/{company_id}', 'PurchaseOrdersController@approvePoViaEmail');
    Route::get('/reject/{po_id}/{user_id}/{company_id}', 'PurchaseOrdersController@rejectPOViaEmail');
    Route::get('/viewPoViaEmail/{po_id}/{user_id}/{company_id}', 'PurchaseOrdersController@viewPoViaEmail');
    Route::get('/viewIRFViaEmail/{irf_id}/{user_id}/{company_id}', 'InventoryController@viewIRFViaEmail');
    Route::get('/downloadFilesAutomated/{company_db}', 'DatamigrationController@downloadFilesAutomated');
    Route::get('/getCustomers', 'InventoryController@getCustomers');
    Route::post('/createCustomer', 'InventoryController@createCustomer');
    Route::post('/editCustomer', 'InventoryController@editCustomer');
    Route::post('/updateInventorySKU', 'InventoryController@updateInventorySKUStock');
    //Route::get("/createUserPermissions/{user_id}","EmployeesController@createUserPermissions");
    //Route::get("/importData","DatamigrationController@importDataPage");
    //Route::get("/deleteSingleUserFromSystem","DatamigrationController@deleteSingleUserFromSystem");
    //Route::post("/importData","DatamigrationController@importData");
    //Route::get("/addAdminUser","DatamigrationController@addAdminUser");
    Route::get("/createCompanies", "DatamigrationController@createCompanies");
    Route::get("/downloadFiles", "DatamigrationController@downloadFiles");
    Route::get("/downloadFilesNabo", "DatamigrationController@downloadFilesNabo");
    Route::get("/getPDFSettings", "SystemSettingsController@getPDFSettings");
    Route::post("/savePDFSettings", "SystemSettingsController@savePDFSettings");
    Route::post("/createApprovalStep", "SystemSettingsController@createApprovalStep");
    Route::post("/editApprovalStep", "SystemSettingsController@editApprovalStep");
    Route::post("/deleteApprovalStep", "SystemSettingsController@deleteApprovalStep");
    Route::post("/deleteApproverFromWorkflow", "SystemSettingsController@deleteApproverFromWorkflow");
    Route::post("/createWorkflowApprover", "SystemSettingsController@createWorkflowApprover");
    Route::post("/editWorkflowApprover", "SystemSettingsController@editWorkflowApprover");
    Route::get("/getApprovalStepByWorkflow/{workflow}", "SystemSettingsController@getApprovalStepByWorkflow");
    Route::get("/approvalWorkflow/{workflow}", "SystemSettingsController@getApprovalStepByWorkflowPage");
    //Route::get("/getPurchaseOrders","DatamigrationController@getPurchaseOrders");
    //Route::get("/getCompanyCurrencies","DatamigrationController@getCompanyCurrencies");
    //Route::get("/deletePurchaseOrders","DatamigrationController@deletePurchaseOrders");
    //Route::get("/deleteUserFromSystem","DatamigrationController@deleteUserFromSystem");
    //Route::get("/updateUserDetails","DatamigrationController@updateUserDetails");
    //Route::get("/addSpecificUser","DatamigrationController@addSpecificUser");
    //Route::get("/deleteBudgets","DatamigrationController@deleteBudgets");
    //Route::get("/createPODepartments","DatamigrationController@createDepartments");
    //Route::get("/createPOSuppliers","DatamigrationController@createSuppliers");
    //Route::get("/createPOCompanySettings","DatamigrationController@createCompanySettings");
    //Route::get("/createPOTaxRate","DatamigrationController@createTaxRate");
    //Route::get("/createPOBudgets","DatamigrationController@createBudgets");
    Route::get("/setupSingleMigration", "DatamigrationController@setupSingleMigration");
    Route::get("/setupMultiMigration", "DatamigrationController@setupMultiMigration");
    Route::get("/alterTables", "DatamigrationController@alterTables");
    Route::get("/addKeywords", "DatamigrationController@addKeywords");
    Route::post("/getTotalPages", "DatamigrationController@getTotalPages");
    Route::post("/markAsCompleted", "DatamigrationController@markAsCompleted");
    Route::post("/runAutomatedMigration", "DatamigrationController@runAutomatedMigration");
    Route::get("/getPendingBudgets", "DatamigrationController@getPendingBudgets");
    Route::get("/addMissingBudgets", "DatamigrationController@addMissingBudgets");
    Route::get("/getUserPermissions", "EmployeesController@getUserPermissions");
    Route::post("/checkEmployeeEmailAddress", "EmployeesController@checkEmployeeEmailAddress");
    Route::get("/getCurrentCompany", "AccountsController@getCurrentCompany");
    Route::get("/getUserCompanies", "AccountsController@getUserCompanies");
    Route::post("/createNewCompany", "AccountsController@createNewCompany");
    Route::get("/switch/{company_id}", "AccountsController@changeEntityAdmin");

    Route::get('/logout', 'SessionController@destroy');
    Route::get('/employees', 'EmployeesController@index')->name("employees");
    Route::post('/createEmployee', 'EmployeesController@saveEmployee');
    Route::post('/restoreUser', 'EmployeesController@restoreUser');
    Route::post('/restoreSupplier', 'SuppliersController@restoreSupplier');
    Route::get('/getStations', 'InventoryController@getStations');
    Route::get('/stations', 'InventoryController@getStationsPage');
    Route::post('/createStation', 'InventoryController@createStation');
    Route::post('/editStation', 'InventoryController@editStation');
    Route::get('/customers', 'InventoryController@customers')->name("employees");
    Route::get('/invoices', 'InventoryController@invoices')->name("employees");
    Route::get('/createInvoice', 'InventoryController@createInvoice');

    Route::get('/getApprovers', 'EmployeesController@getApprovers');
    Route::get('/getUsersByRole/{role}', 'EmployeesController@getUsersByRole');
    Route::get('/isApprover', 'PurchaseOrdersController@isApprover');
    Route::get('/getPurchaseOrderApprovers/{department_id}/{po_amount}', 'PurchaseOrdersController@getPurchaseOrderApprovers');
    Route::get('/createEmployee', 'EmployeesController@createEmployee');
    Route::get('/editEmployee/{user_id}', 'EmployeesController@editEmployee')->name("editEmployee");

    Route::get("/createSupplierPRQ", "SuppliersController@createSupplierPRQ");
    Route::get("/editSupplierPRQ/{prq_id}", "SuppliersController@getEditSupplierPRQPage");
    Route::post('/updateEmployee', 'EmployeesController@updateEmployee');
    Route::post('/cancelStock', 'InventoryController@cancelStock');

    Route::get('/getEmployeeDetails/{user_id}', 'EmployeesController@getEmployeeDetails');
    Route::get('/deleteEmployeeEsignature/{user_id}', 'EmployeesController@deleteEmployeeEsignature');
    Route::post('/deleteEmployee', 'EmployeesController@deleteEmployee');
    Route::post('/resetEmployeePassword', 'EmployeesController@resetEmployeePassword');
    Route::get('/getEmployees', 'EmployeesController@getEmployees');
    Route::get('/getEmployeesPaginated', 'EmployeesController@getEmployeesPaginated');
    Route::get('/getAllUsers', 'EmployeesController@getAllUsers');
    Route::get('/getArchivedEmployees', 'EmployeesController@getArchivedEmployees');
    Route::get('/getDepartmentEmployees', 'EmployeesController@getDepartmentEmployees');
    Route::get('/budgets', 'BudgetController@index')->name('budgets');
    Route::get('/updateBudgetApprovers', 'BudgetController@updateBudgetApprovers');
    Route::get('/searchBudget/{search_term}', 'BudgetController@searchBudget');
    Route::get('/searchCustomer/{search_term}', 'InventoryController@searchCustomer');
    Route::post('/adjustBudgetOverrunBulk', 'BudgetController@adjustBudgetOverrunBulk');
    Route::post('/archiveBudgetBulk', 'BudgetController@archiveBudgetBulk');
    Route::get('/getDepartmentalBudgets', 'BudgetController@getDepartmentalBudgets');
    Route::get('/getEmployeeDepartmentalBudgets', 'BudgetController@getEmployeeDepartmentalBudgets');
    Route::get('/getOverallBudgets', 'BudgetController@getOverallBudgets');
    Route::post('/saveBudgetSettings', 'BudgetController@saveBudgetSettings');
    Route::get('/getBudgetSettings', 'BudgetController@getBudgetSettings');
    Route::get('/filterBudgetByDepartment/{department_id}', 'BudgetController@filterBudgetByDepartment');
    Route::get('/createBudget', 'BudgetController@createBudget');
    Route::get('/editBudget/{budget_id}', 'BudgetController@editBudget');
    Route::get('/budget/{budget_id}', 'BudgetController@getBudgetDetails');
    Route::post('/createBudget', 'BudgetController@saveBudget');
    Route::post('/updateBudget', 'BudgetController@updateBudget');
    Route::get('/getBudgets', 'BudgetController@getBudgets');
    Route::get('/getArchivedBudgets', 'BudgetController@getArchivedBudgets');
    Route::get('/budgetSummary', 'BudgetController@getBudgetSummary');
    Route::get('/getBudgetSummaryDashboard', 'BudgetController@getBudgetSummaryDashboard');
    Route::get('/getUnpaginatedBudgets', 'BudgetController@getUnpaginatedBudgets');
    Route::get('/checkBudgetApprovers/{budget_id}', 'BudgetController@checkBudgetApprovers');
    Route::post('/deleteBudget', 'BudgetController@deleteBudget');
    Route::post('/restoreBudget', 'BudgetController@restoreBudget');
    Route::get('/createDepartment', 'DepartmentController@createDepartment');
    Route::post('/createDepartment', 'DepartmentController@saveDepartment');
    Route::get('/editDepartment/{department_id}', 'DepartmentController@editDepartment')->name("editDepartment");
    Route::get('/getDepartmentDetails/{department_id}', 'DepartmentController@getDepartmentDetails');
    Route::get('/getAllDepartmentsJson', 'DepartmentController@getAllDepartmentsJson');
    Route::get('/getEmployeeDepartments', 'DepartmentController@getEmployeeDepartments');
    Route::get('/getAllDepartmentsPaginated', 'DepartmentController@getAllDepartmentsPaginated');
    Route::get('/getArchivedDepartmentsPaginated', 'DepartmentController@getArchivedDepartmentsPaginated');
    Route::get('/searchDepartment/{keyword}', 'DepartmentController@searchDepartment');
    Route::post('/deleteDepartment', 'DepartmentController@deleteDepartment');
    Route::get('/allDepartments', 'DepartmentController@getAllDepartments')->name('departments');
    Route::get('/createAdminSupplier', 'SuppliersController@createSupplier');
    Route::get('/getPendingSuppliersJson', "SuppliersController@getPendingSuppliersJson");
    Route::get('/postToQuickbooks/{po_id}', 'PurchaseOrdersController@postToQuickbooks');
    Route::get('/updatePurchaseOrderDates', 'PurchaseOrdersController@updatePurchaseOrderDates');
    Route::get('/transferPurchaseOrder/{po_id}', 'PurchaseOrdersController@transferPurchaseOrder');
    Route::post('/approveSupplier', 'SuppliersController@approveSupplier');
    Route::post('/declineSupplier', 'SuppliersController@declineSupplier');
    Route::get('/addSupplier', 'SuppliersController@addSupplier');
    Route::post('/editSupplierDocument/{supplier_id}', 'SuppliersController@editSupplierDocument');
    Route::post('/createTempSupplier', 'SuppliersController@saveTempSupplier');
    Route::get('/editSupplier/{supplier_id}', 'SuppliersController@editSupplier')->name("editSupplier");
    Route::get('/supplier/{supplier_id}', 'SuppliersController@getSupplierDetailsPage')->name("editSupplier");
    Route::get('/getSupplierDetails/{supplier_id}', 'SuppliersController@getSupplierDetails');
    Route::post('/createSupplier', 'SuppliersController@saveSupplier');
    Route::post('/deleteSupplier', 'SuppliersController@deleteSupplier');
    Route::post('/updateSupplier', 'SuppliersController@updateSupplier');
    Route::get('/createPermissions', 'SessionController@createPermissions');
    Route::get('/createTax', 'TaxController@createTax');
    Route::post('/saveTaxRate', 'TaxController@saveTaxRate');
    Route::get('/taxes', 'TaxController@getAllTaxes')->name("allTaxes");
    Route::get('/getTaxRates', 'TaxController@getTaxRates');
    Route::get('/getJsonTaxRates', 'TaxController@getJsonTaxRates');
    Route::get('/getArchivedTaxRates', 'TaxController@getArchivedTaxRates');
    Route::post('/deleteTaxRate', 'TaxController@deleteTaxRate');
    Route::get('/allSuppliers', 'SuppliersController@getSuppliers')->name('suppliers');
    Route::get('/getSuppliersJson', 'SuppliersController@getSuppliersJson');
    Route::get('/getArchivedSuppliers', 'SuppliersController@getArchivedSuppliers');
    Route::get('/getDepartmentSuppliers', 'SuppliersController@getDepartmentSuppliers');
    Route::get('/getAllSuppliers', 'SuppliersController@getAllSuppliers');
    Route::get('/allPurchaseOrders', 'PurchaseOrdersController@getPurchaseOrders')->name('allPurchaseOrders');
    Route::post('/regeneratePoNumber', 'PurchaseOrdersController@regeneratePoNumber');
    Route::post('/savePurchaseOrderSettings', 'PurchaseOrdersController@savePurchaseOrderSettings');
    Route::get('/getPurchaseOrderSettings', 'PurchaseOrdersController@getPurchaseOrderSettings');
    Route::get('/testEmailPo', 'PurchaseOrdersController@testEmailPo');
    Route::get('/createPurchaseOrder', 'PurchaseOrdersController@createPurchaseOrder');
    Route::get('/department/{department_id}/{irf_id}/createPurchaseOrder', 'PurchaseOrdersController@createPurchaseOrderDepartment');
    Route::post('/updatePurchaseOrder', 'PurchaseOrdersController@updatePurchaseOrder');
    Route::post('/updatePurchaseOrderIRF', 'PurchaseOrdersController@updatePurchaseOrderIRF');
    Route::post('/createPurchaseOrder', 'PurchaseOrdersController@savePurchaseOrder');
    Route::get('/debugEmail', 'PurchaseOrdersController@debugEmail');
    Route::get('/getInvoiceApprover', 'PurchaseOrdersController@getInvoiceApprover');
    Route::get('/getSupplierStats/{supplier_id}', 'PurchaseOrdersController@getSupplierStats');
    Route::get('/supplierProfile/{supplier_id}', 'PurchaseOrdersController@getSupplierProfilePage');
    Route::get('/getSupplierDocuments', 'SuppliersController@getSupplierDocuments');
    Route::get('/viewSupplierDocuments/{supplier_id}', 'SuppliersController@viewSupplierDocuments');
    Route::get('/searchSupplier/{search_term}', 'SuppliersController@searchSupplier');
    Route::get('/getPurchaseOrdersJson/{status}/{budget}/{supplier}/{requester}/{duration}/{payment_status}/{delivery_status}', 'PurchaseOrdersController@getPurchaseOrdersJson');
    Route::get('/getPurchaseOrdersIRFJsonTest/{status}/{budget}/{supplier}/{requester}/{duration}/{payment_status}/{delivery_status}', 'PurchaseOrdersController@getPurchaseOrdersIRFJsonTest');
    Route::get('/getPurchaseOrdersIRFJson/{status}/{budget}/{supplier}/{requester}/{duration}/{payment_status}/{delivery_status}', 'PurchaseOrdersController@getPurchaseOrdersIRFJson');
    Route::get('/exportPurchaseOrders/{status}/{budget}/{supplier}/{requester}/{duration}/{payment_status}/{delivery_status}', 'PurchaseOrdersController@exportPurchaseOrders');

    Route::get('/getPurchaseOrdersJsonArchived', 'PurchaseOrdersController@getPurchaseOrdersJsonArchived');
    Route::get('/filterPurchaseOrdersJson/{po_number}', 'PurchaseOrdersController@filterPurchaseOrdersJson');
    Route::post('/getPurchaseOrdersReport', 'PurchaseOrdersController@getPurchaseOrdersReport');
    Route::get('/downloadPoReport/{from_date}/{to_date}/{status}', 'PurchaseOrdersController@downloadPoReport');
    Route::get('/downloadDepartmentRequestsReport/{from_date}/{to_date}/{status}', 'InventoryController@downloadDepartmentRequestsReport');
    Route::get('/addPurchaseRequestApprovers/{irf_id}/{department_id}', 'InventoryController@addPurchaseRequestApprovers');
    Route::get('/deleteSupplierQuotationFile/{supplier_id}/{irf_id}', 'InventoryController@deleteSupplierQuotationFile');
    Route::post('/deleteSupplierQuotation', 'InventoryController@deleteSupplierQuotation');

    Route::get('/downloadExpenditureReport/{from_date}/{to_date}/{department}', 'InventoryController@downloadExpenditureReport');
    Route::get('/exportPoReport/{from_date}/{to_date}/{status}', 'PurchaseOrdersController@exportPoReport');
    Route::get('/exportEmployees', 'EmployeesController@exportEmployees');
    Route::get('/exportDepartmentRequests/{from_date}/{to_date}/{department}', 'InventoryController@exportDepartmentRequests');
    Route::get('/poDetails/{po_id}', 'PurchaseOrdersController@getPODetailsPage');
    Route::get('/purchaseOrder/{action}/{po_id}', 'PurchaseOrdersController@duplicatePo');
    Route::get('/purchaseRequest/{action}/{irf_id}', 'InventoryController@duplicatePR');
    Route::post('/resendIRFToApprover', 'InventoryController@resendIRFToApprover');
    Route::get('/getPoDetails/{po_id}', 'PurchaseOrdersController@getPoDetails');
    Route::get('/getPurchaseOrderSummary', 'PurchaseOrdersController@getPurchaseOrderSummary');
    Route::get('/sendEmail/{po_id}', 'PurchaseOrdersController@sendEmail');
    Route::get('/searchPOByKeyword/{keyword}', 'PurchaseOrdersController@searchPOByKeyword');
    Route::get('/sendCustomEmail/{email}', 'PurchaseOrdersController@sendCustomEmail');
    Route::get('/searchPRByKeyword/{keyword}', 'InventoryController@searchPRByKeyword');
    Route::post('/sendEmailToSupplier', 'PurchaseOrdersController@sendEmailToSupplier');
    Route::get('/downLoadPO/{po_id}', 'PurchaseOrdersController@downLoadOrderNote');
    Route::get('/generatePOTemplate/{po_id}', 'PurchaseOrdersController@downloadTestDoc');
    Route::get('/previewPurchaseOrder/{po_id}', 'PurchaseOrdersController@previewPurchaseOrder');
    Route::get('/previewLoadingOrder/{loadingOrder}/{warehouse_id}', 'PurchaseOrdersController@previewLoadingOrder');
    Route::get('/previewWarehouseLoadingOrder/{loading_id}/{warehouse_id}', 'PurchaseOrdersController@previewWarehouseLoadingOrder');
    Route::get('/previewCustomerStatement/{customer_id}', 'PurchaseOrdersController@previewCustomerStatement');
    Route::post("/resendPOToApprover", "PurchaseOrdersController@resendPOToApprover");
    Route::get('/downloadIRF/{irf_id}', 'InventoryController@downloadIRF');
    Route::get('/viewInvoice/{po_id}/{company_id}', "PurchaseOrdersController@viewInvoice");
    Route::get('/getNextApprover/{po_id}', 'PurchaseOrdersController@getNextApprover');
    Route::post('/approvePo', 'PurchaseOrdersController@approvePoViaApprovalMatrix');
    Route::post('/updatePurchaseOrderInvoiceStatus', 'PurchaseOrdersController@updatePurchaseOrderInvoiceStatus');
    Route::post('/deleteInvoice', 'PurchaseOrdersController@deleteInvoice');
    Route::post('/purchaseOrderBulkApproval', 'PurchaseOrdersController@purchaseOrderBulkApproval');
    Route::post('/receiveGoods', 'PurchaseOrdersController@receiveGoods');
    Route::post('/receiveInventory', 'PurchaseOrdersController@receiveInventory');
    Route::post('/deletePo', 'PurchaseOrdersController@deletePo');
    Route::post('/deletePR', 'InventoryController@deletePR');
    Route::get('/getPurchaseRequestsJsonArchived', 'InventoryController@getPurchaseRequestsJsonArchived');

    Route::post('/payGoods', 'PurchaseOrdersController@payGoods');
    Route::post('/uploadInvoice', 'PurchaseOrdersController@uploadInvoice');
    Route::post('/autoApprovePOs', 'PurchaseOrdersController@autoApprovePOs');
    Route::get('/createWarehouse', 'WarehouseController@createWarehouse');
    Route::post('/saveWarehouse', 'WarehouseController@saveWarehouse');
    Route::get('/allWarehouses', 'WarehouseController@getWarehouses')->name("allWarehouses");
    Route::get('/getWarehouses', 'WarehouseController@getWarehousesJson');
    Route::post('/deleteWarehouse', 'WarehouseController@deleteWarehouse');
    Route::get('/inventory', 'InventoryController@index')->name('inventory');
    Route::get('/inventory_home', 'InventoryController@getInventoryDashboard');
    Route::get('/inventory_requests', 'InventoryController@getInventoryRequests');

    Route::get('/stockReport', 'InventoryController@stockInventoryPage');

    Route::get('/loadingOrder/{loadingOrder}/{warehouseId}', 'InventoryController@getLoadingOrderPage');
    Route::get('/deliveryNote/{loadingOrder}/{warehouseId}', 'InventoryController@getDeliveryNotePage');
    Route::get('/getLoadingOrderDetails/{loadingOrder}/{warehouse_id}', 'InventoryController@getLoadingOrderDetails');
    Route::get('/getLoadingOrderDetailsView/{loadingOrder}', 'InventoryController@getLoadingOrderDetailsView');
    Route::get('/dailyStock/{start_date}/{end_date}', 'InventoryController@getIssuedStock');
    Route::get('/voidStock/{start_date}/{end_date}', 'InventoryController@getVoidedStock');
    Route::get('/dailyStockReport', 'InventoryController@getDailyStockReport');
    Route::get('/voidedStockReport', 'InventoryController@getVoidedStockReport');
    Route::get('/getLoadingOrderDetailsEdit/{loadingOrder}', 'InventoryController@getLoadingOrderDetailsForEdit');
    Route::get('/getLoadingOrderDetailsByWarehouse/{loadingOrder}/{warehouse_id}','InventoryController@getLoadingOrderDetailsByWarehouse');

    Route::post('/approveLoadingOrder', 'InventoryController@approveLoadingOrder');
    Route::post('/rejectLoadingOrder', 'InventoryController@rejectLoadingOrder');

    Route::post('/downloadDeliveryNote', 'InventoryController@downloadDeliveryNote');
    Route::post('/downloadLoadingOrder', 'InventoryController@downloadLoadingOrder');

    Route::get('/low_inventory_items', 'InventoryController@lowInventoryItemsPage');
    Route::get('/inventoryReports', 'InventoryController@getInventoryReportsPage');
    Route::get('/stockReport', 'InventoryController@stockInventoryPage');
    Route::get('/addInventoryItem', 'InventoryController@createInventory');
    Route::post('/createNewItem', 'InventoryController@saveInventoryItem');
    Route::post('/createNewPharmacyItem', 'InventoryController@savePharmacyItem');
    Route::get('/getInventoryItems', 'InventoryController@getInventoryItems');
    Route::get('/getAllInventoryItems', 'InventoryController@getAllInventoryItems');
    Route::get('/downloadStockTakeReport', 'InventoryController@downloadStockTakeReport');
    Route::get('/exportStockTake', 'InventoryController@exportStockTake');
    Route::get('/createUserRights', 'SessionController@createUserRights');
    Route::get('/getLowInventoryItems', 'InventoryController@getLowInventoryItems');
    Route::get('/getUnpaginatedInventoryItems', 'InventoryController@getUnpaginatedInventoryItems');
    Route::get('/pharmacy', 'InventoryController@pharmacy')->name("pharmacy");
    Route::get('/addPharmacyItem', 'InventoryController@addPharmacyItem');
    Route::post('/issuePharmacyItem', 'InventoryController@issuePharmacyItem');
    Route::get('/importDataInventory', 'InventoryController@importDataInventory');
    Route::get('/importDataPharmacyInventory', 'InventoryController@importDataPharmacyInventory');
    Route::post('/importInventoryData', 'InventoryController@saveImportInventoryData');
    Route::post('/importStockBulk', 'InventoryController@importStockTake');
    Route::get('/importStock', 'InventoryController@importStockPage');
    Route::post('/importPharmacyInventoryData', 'InventoryController@savePharmacyImportData');
    Route::get('/getPharmacyInventoryItems', 'InventoryController@getPharmacyInventoryItems');
    Route::get('/allIRFs', 'InventoryController@getAllIRFs')->name("allIRFs");
    Route::get('/getIRFItems/{irf_id}/{supplier_id}', 'InventoryController@getIRFItemsById');
    Route::get('/getIRFSupplier/{irf_id}', 'InventoryController@getIRFSupplier');
    Route::get('/getQuotationbySupplier/{irf_id}/{supplier_id}', 'InventoryController@getQuotationbySupplier');
    Route::get('/getIRFQuotations/{irf_id}', 'InventoryController@getIRFQuotations2');
    Route::get('/viewIRFQuotations/{irf_id}', 'InventoryController@getIRFQuotationsPage');
    Route::post('/updateQuotation', 'InventoryController@updateQuotation');

    Route::get('/getInternalRequests', 'InventoryController@getInternalRequests');
    Route::post('/getDepartmentRequests', 'InventoryController@getDepartmentRequests');
    Route::post('/getExpenditureReport', 'InventoryController@getExpenditureReport');
    Route::post('/addStock', 'InventoryController@addStock');
    Route::post('/rejectDepartmentRequest', 'InventoryController@rejectDepartmentRequest');
    Route::get('/getIRFRequests/{status}/{duration}', 'InventoryController@getIRFRequests');
    Route::get('/getIRFSByDates/{from_date}/{to_date}', 'InventoryController@getIRFSByDates');
    Route::get('/getRequestsByDates/{from_date}/{to_date}', 'InventoryController@getRequestsByDates');
    Route::get('/deleteStation/{station_id}', 'InventoryController@deleteStation');
    Route::get('/editLoadingOrder/{loading_order_id}/{warehouse_id}', 'InventoryController@editLoadingOrder');
    Route::post('/cancelIrf', 'InventoryController@cancelIrf');
    Route::post('/cancelPO', 'PurchaseOrdersController@cancelPO');
    Route::post('/cancelPOBulk', 'PurchaseOrdersController@cancelPOBulk');
    Route::get('/filterIRFRequests/{search_term}', 'InventoryController@filterIRFRequests');
    Route::get('/getItemsRequests/{status}', 'InventoryController@getItemsRequests');
    Route::get('/getItemsRequestsByDepartment/{department_id}', 'InventoryController@getItemsRequestsByDepartment');
    Route::get('/getDepartmentInventoryItems', 'InventoryController@getDepartmentInventoryItems');
    Route::get('/getApprovedIRFRequests', 'InventoryController@getApprovedIRFRequests');
    Route::post('/addCommentRequest', 'InventoryController@addCommentRequest');
    Route::post('/approveRequest', 'InventoryController@approveRequest');
    Route::post('/approveIRF', 'InventoryController@approveIRFViaApprovalMatrix');
    Route::post('/cancelRequest', 'InventoryController@cancelRequest');
    Route::post('/issueItemsIrf', 'InventoryController@issueItemsIrf');
    Route::post('/saveInventoryGroup', 'InventoryController@saveInventoryGroup');
    Route::get('/createInventoryGroup', 'InventoryController@createInventoryGroup');
    Route::get('/getInventoryGroups', 'InventoryController@getInventoryGroups');
    Route::get('/allInventoryGroups', 'InventoryController@allInventoryGroups')->name("allInventoryGroups");
    Route::post('/deleteInventoryGroup', 'InventoryController@deleteInventoryGroup');
    Route::post('/deleteInventoryItem', 'InventoryController@deleteInventoryItem');
    Route::post('/generateQuotation', 'InventoryController@generateQuotation');
    Route::post('/importQuotation', 'InventoryController@importQuotation');
    Route::get('/requestDetails/{request_id}', 'InventoryController@getRequestDetails');
    Route::get('/getIRFDetails/{irf_id}', 'InventoryController@getIRFDetails')->name("getIRFDetails");
    Route::get("/purchaseRequestDetails/{irf_id}", "InventoryController@getPurchaseRequestDetails");
    Route::get('/createIRF', 'InventoryController@createIRF');
    Route::post('/updatePurchaseRequest', 'InventoryController@updatePurchaseRequest');
    Route::get('/createRequest', 'InventoryController@createRequest');
    Route::get('/createTempRequest', 'InventoryController@createTempRequest');
    Route::get('/inventoryRequest', 'InventoryController@getInventoryRequest');
    Route::get('/internalRequests', 'InventoryController@getInternalRequest')->name("internalRequests");
    Route::get('/itemsRequest', 'InventoryController@itemsRequest');
    Route::post('/createRequest', 'InventoryController@saveRequest');
    Route::post('/saveRequestTemp', 'InventoryController@saveRequestTemp');
    Route::post('/editRequest', 'InventoryController@editRequest');
    Route::get('/deleteInventoryRequest/{request_id}', 'InventoryController@deleteInventoryRequest');
    Route::post('/addDepartmentIrfApprovers', 'InventoryController@addDepartmentIrfApprovers');
    Route::post('/createIRF', 'InventoryController@saveIRF');
    Route::get('/', 'HomeController@index')->name('home');
    Route::get('/settings', 'SystemSettingsController@index')->name('settings');
    Route::get('/auditLogs/{startDate}/{endDate}', 'SystemSettingsController@getAuditLogs');

    Route::get('/newTemplate', 'SystemSettingsController@newTemplate')->name('home');

    Route::post('/createRFQCustomField', 'SystemSettingsController@createRFQCustomField');
    Route::post('/deleteRFQCustomField', 'SystemSettingsController@deleteRFQCustomField');
    Route::get('/getRFQCustomFields', 'SystemSettingsController@getRFQCustomFields');
    Route::get('/getRFQSchemaFields', 'SystemSettingsController@getRFQSchemaFields');


    Route::post('/createTemplate', 'SystemSettingsController@createTemplate');
    Route::post('/deleteTemplate', 'SystemSettingsController@deleteTemplate');
    Route::get('/getTemplates', 'SystemSettingsController@getTemplates');
    Route::post('/updateTemplate', 'SystemSettingsController@updateTemplate');
    Route::get('/editTemplate/{template_id}', 'SystemSettingsController@editTemplate');
    Route::get('/getEditTemplateId/{template_id}', 'SystemSettingsController@getEditTemplateId');

    Route::post('/createPurchaseOrderCustomField', 'SystemSettingsController@createPurchaseOrderCustomField');
    Route::post('/updatePurchaseOrderCustomField', 'SystemSettingsController@updatePurchaseOrderCustomField');
    Route::post('/deletePurchaseOrderCustomField', 'SystemSettingsController@deletePurchaseOrderCustomField');
    Route::get('/getPurchaseOrderSchemaFields', 'SystemSettingsController@getPurchaseOrderSchemaFields');
    Route::get('/getPurchaseOrderCustomFields', 'SystemSettingsController@getPurchaseOrderCustomFields');

    Route::post('/createPurchaseRequestCustomField', 'SystemSettingsController@createPurchaseRequestCustomField');
    Route::post('/deletePurchaseRequestCustomField', 'SystemSettingsController@deletePurchaseRequestCustomField');
    Route::get('/getPurchaseRequestSchemaFields', 'SystemSettingsController@getPurchaseRequestSchemaFields');

    Route::post('/saveSupplierSettings', 'SystemSettingsController@saveSupplierSettings');
    Route::get('/getSupplierSettings', 'SystemSettingsController@getSupplierSettings');
    Route::get('/companyDetails', 'SystemSettingsController@getCompanyDetails');
    Route::post('/saveSettings', 'SystemSettingsController@saveSettings');
    Route::get('/defaultCurrency', 'SystemSettingsController@getDefaultCurrency');
    Route::post('/changePassword', 'SystemSettingsController@changePassword');
    Route::get('/changePassword', 'SystemSettingsController@changePasswordPage')->name("changePassword");
    Route::post('/saveCurrency', 'SystemSettingsController@saveCurrency');
    Route::get('/supportedCurrencies', 'SystemSettingsController@getSupportedCurrencies');
    Route::get('/getUEmployees', 'EmployeesController@getUnAssignedEmployees');
    Route::post('/updateAccountExpiry', 'EmployeesController@updateAccountExpiry');
    Route::post('/updateDepartment', 'DepartmentController@updateDepartment');
    Route::get('/deleteLogo/{company_id}', 'SystemSettingsController@deleteLogo');
    Route::get('/deleteEsignature/{company_id}', 'SystemSettingsController@deleteEsignature');
    Route::get('/deleteEstamp/{company_id}', 'SystemSettingsController@deleteEstamp');
    Route::get('/reports', 'ReportsController@getAllReports');
    Route::get('/reports/po', 'ReportsController@getPoReport');
    Route::get('/reports/inventory', 'ReportsController@inventoryReport');
    Route::get('/reports/departmentRequests', 'ReportsController@departmentRequests');
    Route::get('/reports/expenditureReports', 'ReportsController@expenditureReports');
    Route::get('/reports/stockTakeReports', 'ReportsController@stockTakeReports');
    Route::get('/reports/payments', 'ReportsController@getPaymentsReport');
    Route::get('/createAdminrights', 'SessionController@createAdminrights');
    Route::post('/addQuotation', 'InventoryController@addQuotation');
    Route::post('/selectSupplierQuotation', 'InventoryController@selectSupplierQuotation');
    Route::get('/viewQuotation/{irf_id}/{item_id}/{item_name}', 'InventoryController@viewQuotation')->name("viewQuotations");
    Route::get('/approveQuotation/{irf_id}/{supplier_name}/{item_id}/{item_name}/{quotation_id}', 'InventoryController@approveQuotation');
    Route::post('/addIRFComment', 'InventoryController@addIRFComment');
    Route::post('/rejectIRF', 'InventoryController@rejectIRFViaApprovalMatrix');
    Route::post('/checkInventoryItemExistence', 'InventoryController@checkInventoryItemExistence');
    Route::get('/deliveryReport', 'InventoryController@getDeliveryReportPage');
    Route::get('/filterDeliveredInventory/{start_date}/{end_date}', 'InventoryController@filterDeliveredInventory');
    Route::get('/getInventoryDetails/{item_id}', 'InventoryController@getInventoryDetails');
    Route::get('/getPharmacyDetails/{item_id}', 'InventoryController@getPharmacyDetails');
    Route::get('/editInventoryItem/{item_id}', 'InventoryController@editInventoryItem');
    Route::get('/editPharmacyItem/{item_id}', 'InventoryController@editPharmacyItem');
    Route::post('/updateInventoryItem', 'InventoryController@updateInventoryItem');
    Route::post('/updatePharmacyItem', 'InventoryController@updatePharmacyItem');
    Route::get('/getPharmacyItemsIssued', 'InventoryController@getPharmacyItemsIssued');
    Route::get('/getDepartmentItemsIssued', 'InventoryController@getDepartmentItemsIssued');
    Route::get('/filterInventoryGroup/{inventory_group_id}', 'InventoryController@filterInventoryGroup');

    Route::get('/searchInventoryItem/{search_term}', 'InventoryController@searchInventoryItem');
    Route::get('/searchDepartmentInventoryItem/{keyword}', 'InventoryController@searchDepartmentInventoryItem');
    Route::get('/searchPharmacyItem/{search_term}/{from_date}/{to_date}', 'InventoryController@searchPharmacyItem');
    Route::get('/searchPharmacyItemIssued/{search_term}/{from_date}/{to_date}', 'InventoryController@searchPharmacyItemIssued');
    Route::get('/searchDepartmentItemIssued/{search_term}/{from_date}/{to_date}', 'InventoryController@searchDepartmentItemIssued');
    Route::get('/filterInternalRequests/{from_date}/{to_date}', 'InventoryController@filterInternalRequests');


    Route::get('/editWarehouse/{warehouse_id}', 'WarehouseController@editWarehouse');
    Route::get('/getWarehouseDetails/{warehouse_id}', 'WarehouseController@getWarehouseDetails');
    Route::post('/updateWarehouse', 'WarehouseController@updateWarehouse');
    Route::get('/getFreeMiniWarehouses', 'WarehouseController@getFreeMiniWarehouses');
    Route::post('/issueDepartmentItem', 'InventoryController@issueDepartmentItem');
    Route::get('/searchEmployee/{keyword}', 'EmployeesController@searchEmployee');


    Route::get('/getIRFApprovers', 'EmployeesController@getIRFApprovers');
    Route::get('/getPOApprovers', 'EmployeesController@getPOApprovers');
    Route::post('/approveIrfBulk', 'InventoryController@approveIrfBulk');
    Route::post('/rejectIrfBulk', 'InventoryController@rejectIrfBulk');
    Route::get('/exportIRFToExcel/{status}/{from_date}/{to_date}', 'InventoryController@exportIRFToExcel');
    Route::get('/exportInventoryItems', 'InventoryController@exportInventoryItems');
    Route::get('/exportDailyStock/{startDate}/{endDate}', 'InventoryController@exportDailyStock');
    Route::get('/exportVoidedStock/{startDate}/{endDate}', 'InventoryController@exportVoidedStock');
    Route::get('/exportDepartmentIssuesToExcel', 'InventoryController@exportDepartmentIssuesToExcel');

    Route::post('/approvePOBulk', 'PurchaseOrdersController@approvePOBulk');
    Route::post('/rejectPOBulk', 'PurchaseOrdersController@purchaseOrderRejectBulk');
    Route::get('/getPOSByDate/{numberOfDays}', 'PurchaseOrdersController@getPOSByDate');
    Route::get('/filterPurchaseOrdersByBudget/{budgetId}', 'PurchaseOrdersController@filterPurchaseOrdersByBudget');
    Route::get('/filterPurchaseOrdersBySupplier/{supplierId}', 'PurchaseOrdersController@filterPurchaseOrdersBySupplier');
    Route::get('/exportPOToExcel/{status}', 'PurchaseOrdersController@exportPOToExcel');
    Route::post('/rejectPO', 'PurchaseOrdersController@rejectPO');
    Route::post('/addPOComment', 'PurchaseOrdersController@addPOComment');

    Route::post('/addPRComment', 'InventoryController@addPRComment');

    Route::get("/getCompanyApprovers", "EmployeesController@getCompanyApprovers");
    Route::get("/importBudget", "BudgetController@importBudgetPage");
    Route::post("/importBudget", "BudgetController@importBudget");
    Route::get("/exportBudgets", "BudgetController@exportBudgets");

    Route::get("/unreadNotifications", "NotificationsController@getUserNotifications");
    Route::post("/markAsRead", "NotificationsController@markAsRead");
    Route::get("/harmonizeNotifications", "NotificationsController@harmonizeNotifications");

    Route::get("/humanResource", "HumanResourceController@index");
    Route::post("/addDesk", "HumanResourceController@addDesk");
    Route::post("/deleteDesk", "HumanResourceController@deleteDesk");
    Route::get("/desks", "HumanResourceController@getDesks");

    Route::get("/createSchedule", "HumanResourceController@getSchedulePage");
    Route::get("/getSchedules", "HumanResourceController@getSchedules");
    Route::post("/saveSchedule", "HumanResourceController@saveSchedule");

    Route::get("/getCalendarSchedules", "HumanResourceController@getCalendarSchedules");
    Route::get("/deleteMigrations", "DatamigrationController@deleteMigrations");
    Route::get("/logDBTests", "DatamigrationController@logDBTests");
    Route::get("/setupAdminMigration", "DatamigrationController@setupAdminMigration");

    Route::post("/createBrand", "SystemSettingsController@createBrand");
    Route::post("/editBrand", "SystemSettingsController@editBrand");
    Route::post("/deleteBrand", "SystemSettingsController@deleteBrand");
    Route::get("/getBrands", "SystemSettingsController@getBrands");

    Route::post("/createProductCategory", "SystemSettingsController@createProductCategory");
    Route::post("/editCategory", "SystemSettingsController@editCategory");
    Route::post("/deleteCategory", "SystemSettingsController@deleteCategory");
    Route::get("/getCategories", "SystemSettingsController@getCategories");


    Route::post('/createSupplierCustomField', 'SystemSettingsController@createSupplierCustomField');
    Route::get("/supplierCustomerFields", "SystemSettingsController@getSupplierCustomFields");
    Route::post('/deleteSupplierCustomField', 'SystemSettingsController@deleteSupplierCustomField');
    Route::get('/getSupplierCustomSchemaFields', 'SystemSettingsController@getSupplierCustomSchemaFields');

    Route::post("/createSupplierEvaluation", "SystemSettingsController@createSupplierEvaluation");
    Route::get("/getSupplierEvaluations", "SystemSettingsController@getSupplierEvaluations");
    Route::post("/deleteEvaluation", "SystemSettingsController@deleteEvaluation");
    Route::get("/getSchedules", "HumanResourceController@getSchedules");

    Route::post("/awardRFQMarks", "PurchaseOrdersController@awardRFQMarks");

    Route::get("/getUoMs", "SystemSettingsController@getUoMs");
    Route::get("/getUoMs", "SystemSettingsController@getUoMs");
    Route::post("/deleteUoM", "SystemSettingsController@deleteUoM");
    Route::post("/createUoM", "SystemSettingsController@saveUoM");

    Route::post('/addIRFQuotationTax', 'InventoryController@addIRFQuotationTax');

    Route::get("/createSalesOrder", "PurchaseOrdersController@createSalesOrder");
    Route::get("/createStockTransfer", "PurchaseOrdersController@createStockTransfer");
    Route::get("/getApproversCurrentSalesOrder/{so_id}", "PurchaseOrdersController@getApproversCurrentSalesOrder");
    Route::get("/allSalesOrders", "PurchaseOrdersController@getSalesOrdersPage");
    Route::get("/salesOrders/{status}", "PurchaseOrdersController@getSalesOrders");
    Route::get("/salesOrdersForLoadingOrder/{status}", "PurchaseOrdersController@getSalesOrdersForLoadingOrders");
    Route::get("/stockTransfers/{status}", "PurchaseOrdersController@getStockTransfers");
    Route::get("/stockTransfersForLoadingOrder/{status}", "PurchaseOrdersController@getStockTransfersForLoadingOrder");
    Route::post('/saveSalesOrder', 'PurchaseOrdersController@saveSalesOrder');
    Route::get('/salesOrderPreview/{so_id}', 'PurchaseOrdersController@previewSalesOrder');
    Route::get('/getSalesOrderDetailsPage/{so_id}', 'PurchaseOrdersController@getSalesOrdersPage');
    Route::get('/getSalesOrderDetails/{so_id}', 'PurchaseOrdersController@getSalesOrderDetails');
    Route::post('/approveSalesOrder/{so_id}', 'PurchaseOrdersController@approveSalesOrder');
    Route::post('/rejectSalesOrder/{so_id}', 'PurchaseOrdersController@rejectSalesOrder');
    Route::post('/cancelSalesOrder/{so_id}', 'PurchaseOrdersController@cancelSalesOrder');
    Route::get('/editSalesOrder/{so_id}', 'PurchaseOrdersController@editSalesOrder');
    Route::post('/salesOrderEdit', 'PurchaseOrdersController@salesOrderEdit');
    Route::post('/addSOComment', 'PurchaseOrdersController@addSOComment');
    Route::post('/saveStockTransfer', 'PurchaseOrdersController@saveStockTransfer');
    Route::get('/getStockTransferDetails/{transfer_id}', 'PurchaseOrdersController@getStockTransferDetails');
    Route::post('/rejectStockTransfer/{transfer_id}', 'PurchaseOrdersController@rejectStockTransfer');
    Route::post('/approveStockTransfer/{transfer_id}', 'PurchaseOrdersController@approveStockTransfer');
    Route::post('/cancelStockTransfer/{transfer_id}', 'PurchaseOrdersController@cancelStockTransfer');
    Route::post('/addTransferComment', 'PurchaseOrdersController@addTransferComment');
    Route::post('/stockTransferEdit', 'PurchaseOrdersController@stockTransferEdit');
    Route::get('/editStockTransfer/{transfer_id}', 'PurchaseOrdersController@editStockTransfer');
    Route::get('/stockTransferPreview/{transfer_id}', 'PurchaseOrdersController@previewStockTransfer');
    Route::post('/searchSOByKeyword', 'PurchaseOrdersController@searchSOByKeyword');
    Route::get('/salesOrdersJson/{status}', 'PurchaseOrdersController@getSalesOrdersJson');
});
