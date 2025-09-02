<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// API Routes
$routes->group('api', ['namespace' => 'App\Controllers\Api'], function($routes) {
    // Users API
    $routes->get('users', 'UsersController::index');
    $routes->get('users/(:num)', 'UsersController::show/$1');
    $routes->post('users', 'UsersController::create');
    $routes->put('users/(:num)', 'UsersController::update/$1');
    $routes->delete('users/(:num)', 'UsersController::delete/$1');

    // Business Income API
    $routes->get('business-income', 'BusinessIncomeController::index');
    $routes->get('business-income/(:num)', 'BusinessIncomeController::show/$1');
    $routes->post('business-income', 'BusinessIncomeController::create');
    $routes->put('business-income/(:num)', 'BusinessIncomeController::update/$1');
    $routes->delete('business-income/(:num)', 'BusinessIncomeController::delete/$1');
    $routes->get('business-income/financial-year/(:any)', 'BusinessIncomeController::getByFinancialYear/$1');

    // Salary API
    $routes->get('salary', 'SalaryController::index');
    $routes->get('salary/(:num)', 'SalaryController::show/$1');
    $routes->post('salary', 'SalaryController::create');
    $routes->put('salary/(:num)', 'SalaryController::update/$1');
    $routes->delete('salary/(:num)', 'SalaryController::delete/$1');
    $routes->get('salary/financial-year/(:any)', 'SalaryController::getByFinancialYear/$1');
    $routes->get('salary/employer/(:any)', 'SalaryController::getByEmployer/$1');

    // Deductions API
    $routes->get('deductions', 'DeductionsController::index');
    $routes->get('deductions/(:num)', 'DeductionsController::show/$1');
    $routes->post('deductions', 'DeductionsController::create');
    $routes->put('deductions/(:num)', 'DeductionsController::update/$1');
    $routes->delete('deductions/(:num)', 'DeductionsController::delete/$1');
    $routes->get('deductions/financial-year/(:any)', 'DeductionsController::getByFinancialYear/$1');
    $routes->get('deductions/type/(:any)', 'DeductionsController::getByType/$1');

    // Income Sources API
    $routes->get('income-sources', 'IncomeSourcesController::index');
    $routes->get('income-sources/(:num)', 'IncomeSourcesController::show/$1');
    $routes->post('income-sources', 'IncomeSourcesController::create');
    $routes->put('income-sources/(:num)', 'IncomeSourcesController::update/$1');
    $routes->delete('income-sources/(:num)', 'IncomeSourcesController::delete/$1');
    $routes->get('income-sources/financial-year/(:any)', 'IncomeSourcesController::getByFinancialYear/$1');
    $routes->get('income-sources/type/(:any)', 'IncomeSourcesController::getByType/$1');

    // Personal Info API
    $routes->get('personal-info', 'PersonalInfoController::index');
    $routes->get('personal-info/(:num)', 'PersonalInfoController::show/$1');
    $routes->post('personal-info', 'PersonalInfoController::create');
    $routes->put('personal-info/(:num)', 'PersonalInfoController::update/$1');
    $routes->delete('personal-info/(:num)', 'PersonalInfoController::delete/$1');
    $routes->get('personal-info/pan/(:any)', 'PersonalInfoController::getByPan/$1');

    // Address API
    $routes->get('address', 'AddressController::index');
    $routes->get('address/(:num)', 'AddressController::show/$1');
    $routes->post('address', 'AddressController::create');
    $routes->put('address/(:num)', 'AddressController::update/$1');
    $routes->delete('address/(:num)', 'AddressController::delete/$1');
    $routes->get('address/personal-info/(:num)', 'AddressController::getByPersonalInfo/$1');
    $routes->get('address/city/(:any)', 'AddressController::getByCity/$1');

    // Tax Computation API
    $routes->get('tax-computation', 'TaxComputationController::index');
    $routes->get('tax-computation/(:num)', 'TaxComputationController::show/$1');
    $routes->post('tax-computation', 'TaxComputationController::create');
    $routes->put('tax-computation/(:num)', 'TaxComputationController::update/$1');
    $routes->delete('tax-computation/(:num)', 'TaxComputationController::delete/$1');
    $routes->get('tax-computation/itr-return/(:num)', 'TaxComputationController::getByItrReturn/$1');

    // Bank Details API
    $routes->get('bank-details', 'BankDetailsController::index');
    $routes->get('bank-details/(:num)', 'BankDetailsController::show/$1');
    $routes->post('bank-details', 'BankDetailsController::create');
    $routes->put('bank-details/(:num)', 'BankDetailsController::update/$1');
    $routes->delete('bank-details/(:num)', 'BankDetailsController::delete/$1');
    $routes->get('bank-details/ifsc/(:any)', 'BankDetailsController::getByIfsc/$1');
    $routes->get('bank-details/bank/(:any)', 'BankDetailsController::getByBankName/$1');

    // Capital Gains API
    $routes->get('capital-gains', 'CapitalGainsController::index');
    $routes->get('capital-gains/(:num)', 'CapitalGainsController::show/$1');
    $routes->post('capital-gains', 'CapitalGainsController::create');
    $routes->put('capital-gains/(:num)', 'CapitalGainsController::update/$1');
    $routes->delete('capital-gains/(:num)', 'CapitalGainsController::delete/$1');
    $routes->get('capital-gains/itr-return/(:num)', 'CapitalGainsController::getByItrReturn/$1');
    $routes->get('capital-gains/asset-type/(:any)', 'CapitalGainsController::getByAssetType/$1');
    $routes->get('capital-gains/financial-year/(:any)', 'CapitalGainsController::getByFinancialYear/$1');

    // Property Details API
    $routes->get('property-details', 'PropertyDetailsController::index');
    $routes->get('property-details/(:num)', 'PropertyDetailsController::show/$1');
    $routes->post('property-details', 'PropertyDetailsController::create');
    $routes->put('property-details/(:num)', 'PropertyDetailsController::update/$1');
    $routes->delete('property-details/(:num)', 'PropertyDetailsController::delete/$1');
    $routes->get('property-details/itr-return/(:num)', 'PropertyDetailsController::getByItrReturn/$1');
    $routes->get('property-details/property-type/(:any)', 'PropertyDetailsController::getByPropertyType/$1');
    $routes->get('property-details/financial-year/(:any)', 'PropertyDetailsController::getByFinancialYear/$1');

    // Schedule 80C API
    $routes->get('schedule-80c', 'Schedule80CController::index');
    $routes->get('schedule-80c/(:num)', 'Schedule80CController::show/$1');
    $routes->post('schedule-80c', 'Schedule80CController::create');
    $routes->put('schedule-80c/(:num)', 'Schedule80CController::update/$1');
    $routes->delete('schedule-80c/(:num)', 'Schedule80CController::delete/$1');
    $routes->get('schedule-80c/itr-return/(:num)', 'Schedule80CController::getByItrReturn/$1');
    $routes->get('schedule-80c/investment-type/(:any)', 'Schedule80CController::getByInvestmentType/$1');
    $routes->get('schedule-80c/financial-year/(:any)', 'Schedule80CController::getByFinancialYear/$1');

    // Filing Status API
    $routes->get('filing-status', 'FilingStatusController::index');
    $routes->get('filing-status/(:num)', 'FilingStatusController::show/$1');
    $routes->post('filing-status', 'FilingStatusController::create');
    $routes->put('filing-status/(:num)', 'FilingStatusController::update/$1');
    $routes->delete('filing-status/(:num)', 'FilingStatusController::delete/$1');
    $routes->get('filing-status/itr-return/(:num)', 'FilingStatusController::getByItrReturn/$1');
    $routes->get('filing-status/status/(:any)', 'FilingStatusController::getByStatus/$1');
    $routes->get('filing-status/financial-year/(:any)', 'FilingStatusController::getByFinancialYear/$1');

    // Rent Details API
    $routes->get('rent-details', 'RentDetailsController::index');
    $routes->get('rent-details/(:num)', 'RentDetailsController::show/$1');
    $routes->post('rent-details', 'RentDetailsController::create');
    $routes->put('rent-details/(:num)', 'RentDetailsController::update/$1');
    $routes->delete('rent-details/(:num)', 'RentDetailsController::delete/$1');
    $routes->get('rent-details/itr-return/(:num)', 'RentDetailsController::getByItrReturn/$1');
    $routes->get('rent-details/financial-year/(:any)', 'RentDetailsController::getByFinancialYear/$1');

    // Schedule 80D API
    $routes->get('schedule-80d', 'Schedule80DController::index');
    $routes->get('schedule-80d/(:num)', 'Schedule80DController::show/$1');
    $routes->post('schedule-80d', 'Schedule80DController::create');
    $routes->put('schedule-80d/(:num)', 'Schedule80DController::update/$1');
    $routes->delete('schedule-80d/(:num)', 'Schedule80DController::delete/$1');
    $routes->get('schedule-80d/itr-return/(:num)', 'Schedule80DController::getByItrReturn/$1');
    $routes->get('schedule-80d/insurance-type/(:any)', 'Schedule80DController::getByInsuranceType/$1');
    $routes->get('schedule-80d/financial-year/(:any)', 'Schedule80DController::getByFinancialYear/$1');

    // Schedule 80G API
    $routes->get('schedule-80g', 'Schedule80GController::index');
    $routes->get('schedule-80g/(:num)', 'Schedule80GController::show/$1');
    $routes->post('schedule-80g', 'Schedule80GController::create');
    $routes->put('schedule-80g/(:num)', 'Schedule80GController::update/$1');
    $routes->delete('schedule-80g/(:num)', 'Schedule80GController::delete/$1');
    $routes->get('schedule-80g/itr-return/(:num)', 'Schedule80GController::getByItrReturn/$1');
    $routes->get('schedule-80g/donation-type/(:any)', 'Schedule80GController::getByDonationType/$1');
    $routes->get('schedule-80g/financial-year/(:any)', 'Schedule80GController::getByFinancialYear/$1');

    // Audit Details API
    $routes->get('audit-details', 'AuditDetailsController::index');
    $routes->get('audit-details/(:num)', 'AuditDetailsController::show/$1');
    $routes->post('audit-details', 'AuditDetailsController::create');
    $routes->put('audit-details/(:num)', 'AuditDetailsController::update/$1');
    $routes->delete('audit-details/(:num)', 'AuditDetailsController::delete/$1');
    $routes->get('audit-details/itr-return/(:num)', 'AuditDetailsController::getByItrReturn/$1');
    $routes->get('audit-details/audit-required/(:any)', 'AuditDetailsController::getByAuditRequired/$1');
    $routes->get('audit-details/financial-year/(:any)', 'AuditDetailsController::getByFinancialYear/$1');

    // ITR Forms API
    $routes->get('itr-forms', 'ItrFormsController::index');
    $routes->get('itr-forms/(:num)', 'ItrFormsController::show/$1');
    $routes->post('itr-forms', 'ItrFormsController::create');
    $routes->put('itr-forms/(:num)', 'ItrFormsController::update/$1');
    $routes->delete('itr-forms/(:num)', 'ItrFormsController::delete/$1');
    $routes->get('itr-forms/status/(:any)', 'ItrFormsController::getByStatus/$1');
    $routes->get('itr-forms/name/(:any)', 'ItrFormsController::getByName/$1');
});
