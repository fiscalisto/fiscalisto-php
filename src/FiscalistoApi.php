<?php

// Generado por `bun run openapi` desde la especificación OpenAPI de la API: no lo edite.

declare(strict_types=1);

namespace Fiscalisto;

/**
 * Cada recurso de la API. Úselo por medio de Fiscalisto.
 */
abstract class FiscalistoApi extends Core
{
    /** Cuenta. */
    public readonly Resources\Account $account;

    /** Cuenta. */
    public readonly Resources\TestData $testData;

    /** Entornos de prueba. */
    public readonly Resources\Sandboxes $sandboxes;

    /** Entornos de prueba. */
    public readonly Resources\TestClocks $testClocks;

    /** Cuenta. */
    public readonly Resources\Balance $balance;

    /** Emisores. */
    public readonly Resources\Issuers $issuers;

    /** Emisores. */
    public readonly Resources\ScheduleSettings $scheduleSettings;

    /** Emisores. */
    public readonly Resources\SettingChanges $settingChanges;

    /** Facturas. */
    public readonly Resources\Invoices $invoices;

    /** Cuentas por cobrar. */
    public readonly Resources\Receivables $receivables;

    /** Cuentas por cobrar. */
    public readonly Resources\Customers $customers;

    /** Cuentas por cobrar. */
    public readonly Resources\CollectionSettings $collectionSettings;

    /** Cuentas por cobrar. */
    public readonly Resources\CollectionReminders $collectionReminders;

    /** Cuentas por cobrar. */
    public readonly Resources\OnlinePaymentSettings $onlinePaymentSettings;

    /** Flujo de efectivo. */
    public readonly Resources\CashForecast $cashForecast;

    /** Conciliación bancaria. */
    public readonly Resources\BankTransactions $bankTransactions;

    /** Conciliación bancaria. */
    public readonly Resources\Settlements $settlements;

    /** Tickets de compra. */
    public readonly Resources\PurchaseReceipts $purchaseReceipts;

    /** Pagos y notas de crédito. */
    public readonly Resources\Payments $payments;

    /** Pagos y notas de crédito. */
    public readonly Resources\CreditNotes $creditNotes;

    /** Anticipos. */
    public readonly Resources\Advances $advances;

    /** Retenciones. */
    public readonly Resources\Retentions $retentions;

    /** Retenciones. */
    public readonly Resources\RetentionBatches $retentionBatches;

    /** Nómina. */
    public readonly Resources\Employees $employees;

    /** Nómina. */
    public readonly Resources\EmployeeNoticeSettings $employeeNoticeSettings;

    /** Nómina. */
    public readonly Resources\VacationRequests $vacationRequests;

    /** Nómina. */
    public readonly Resources\PayrollReceipts $payrollReceipts;

    /** Nómina. */
    public readonly Resources\PayrollBatches $payrollBatches;

    /** Nómina. */
    public readonly Resources\PayrollApprovals $payrollApprovals;

    /** Nómina. */
    public readonly Resources\PayrollBankFiles $payrollBankFiles;

    /** Nómina. */
    public readonly Resources\PayrollPayouts $payrollPayouts;

    /** Nómina. */
    public readonly Resources\ImssMovements $imssMovements;

    /** Nómina. */
    public readonly Resources\ImssFiles $imssFiles;

    /** Nómina. */
    public readonly Resources\Idse $idse;

    /** Nómina. */
    public readonly Resources\IdseSubmissions $idseSubmissions;

    /** Nómina. */
    public readonly Resources\IdseLotes $idseLotes;

    /** Nómina. */
    public readonly Resources\IdseEmisiones $idseEmisiones;

    /** Nómina. */
    public readonly Resources\EmployeeDeductions $employeeDeductions;

    /** Nómina. */
    public readonly Resources\VariableSalaries $variableSalaries;

    /** Nómina. */
    public readonly Resources\AnnualAdjustments $annualAdjustments;

    /** Nómina. */
    public readonly Resources\PayrollTaxes $payrollTaxes;

    /** Nómina. */
    public readonly Resources\PayrollReports $payrollReports;

    /** Nómina. */
    public readonly Resources\PayrollCalendar $payrollCalendar;

    /** Nómina. */
    public readonly Resources\RepseContracts $repseContracts;

    /** Nómina. */
    public readonly Resources\RepseProfile $repseProfile;

    /** Nómina. */
    public readonly Resources\RepseReturns $repseReturns;

    /** Nómina. */
    public readonly Resources\RiskCases $riskCases;

    /** Nómina. */
    public readonly Resources\RiskPremiums $riskPremiums;

    /** Nómina. */
    public readonly Resources\StandingJobs $standingJobs;

    /** Nómina. */
    public readonly Resources\EmployeeDocuments $employeeDocuments;

    /** Nómina. */
    public readonly Resources\EmployeeDocumentTemplates $employeeDocumentTemplates;

    /** Nómina. */
    public readonly Resources\PayrollOrgChart $payrollOrgChart;

    /** Nómina. */
    public readonly Resources\Hiring $hiring;

    /** Nómina. */
    public readonly Resources\Candidates $candidates;

    /** Nómina. */
    public readonly Resources\Training $training;

    /** Nómina. */
    public readonly Resources\TrainingCourses $trainingCourses;

    /** Nómina. */
    public readonly Resources\Climate $climate;

    /** Nómina. */
    public readonly Resources\ClimateSurveys $climateSurveys;

    /** Nómina. */
    public readonly Resources\ClimateActions $climateActions;

    /** Nómina. */
    public readonly Resources\ClimateComplaints $climateComplaints;

    /** Nómina. */
    public readonly Resources\ReviewCycles $reviewCycles;

    /** Nómina. */
    public readonly Resources\ReviewObjectives $reviewObjectives;

    /** Lotes. */
    public readonly Resources\InvoiceBatches $invoiceBatches;

    /** Clientes. */
    public readonly Resources\TaxIds $taxIds;

    /** Sucursales. */
    public readonly Resources\Branches $branches;

    /** Reglas. */
    public readonly Resources\Rules $rules;

    /** Reglas. */
    public readonly Resources\SupplierGroups $supplierGroups;

    /** Hallazgos. */
    public readonly Resources\Findings $findings;

    /** Centros de costo. */
    public readonly Resources\CostCenters $costCenters;

    /** Etiquetas. */
    public readonly Resources\Tags $tags;

    /** Listas de precios. */
    public readonly Resources\PriceLists $priceLists;

    /** Listas de precios. */
    public readonly Resources\CustomerGroups $customerGroups;

    /** Listas de precios. */
    public readonly Resources\Prices $prices;

    /** Asistencia. */
    public readonly Resources\Attendance $attendance;

    /** Viáticos y gastos. */
    public readonly Resources\ExpensePeople $expensePeople;

    /** Viáticos y gastos. */
    public readonly Resources\ExpenseReports $expenseReports;

    /** Viáticos y gastos. */
    public readonly Resources\ExpensePolicy $expensePolicy;

    /** Clientes. */
    public readonly Resources\CustomerDataRequests $customerDataRequests;

    /** Productos. */
    public readonly Resources\Products $products;

    /** Cumplimiento SAT. */
    public readonly Resources\SatMailboxMessages $satMailboxMessages;

    /** Cumplimiento SAT. */
    public readonly Resources\SatFindings $satFindings;

    /** Cumplimiento SAT. */
    public readonly Resources\SatFindingCounterparties $satFindingCounterparties;

    /** Cumplimiento SAT. */
    public readonly Resources\CompanyReport $companyReport;

    /** Cumplimiento SAT. */
    public readonly Resources\MaterialitySuppliers $materialitySuppliers;

    /** Cumplimiento SAT. */
    public readonly Resources\MaterialityInvoices $materialityInvoices;

    /** Cumplimiento SAT. */
    public readonly Resources\MaterialityEvidenceRequests $materialityEvidenceRequests;

    /** Cumplimiento SAT. */
    public readonly Resources\MaterialityDossiers $materialityDossiers;

    /** Cumplimiento SAT. */
    public readonly Resources\SatReviews $satReviews;

    /** Cumplimiento SAT. */
    public readonly Resources\CompanyFile $companyFile;

    /** Cumplimiento SAT. */
    public readonly Resources\LegalReserve $legalReserve;

    /** Cumplimiento SAT. */
    public readonly Resources\LegalParties $legalParties;

    /** Cumplimiento SAT. */
    public readonly Resources\ShareMovements $shareMovements;

    /** Cumplimiento SAT. */
    public readonly Resources\OwnershipLinks $ownershipLinks;

    /** Cumplimiento SAT. */
    public readonly Resources\CompanyRoles $companyRoles;

    /** Cumplimiento SAT. */
    public readonly Resources\CompanyMeetings $companyMeetings;

    /** Cumplimiento SAT. */
    public readonly Resources\PartnerLoans $partnerLoans;

    /** Cumplimiento SAT. */
    public readonly Resources\SatRiskCheck $satRiskCheck;

    /** Cumplimiento SAT. */
    public readonly Resources\TaxDiscrepancy $taxDiscrepancy;

    /** Inventario. */
    public readonly Resources\Warehouses $warehouses;

    /** Inventario. */
    public readonly Resources\StockMovements $stockMovements;

    /** Inventario. */
    public readonly Resources\StockAdjustments $stockAdjustments;

    /** Inventario. */
    public readonly Resources\ProductionOrders $productionOrders;

    /** Órdenes de compra. */
    public readonly Resources\PurchaseOrders $purchaseOrders;

    /** Órdenes de compra. */
    public readonly Resources\DirectPurchases $directPurchases;

    /** Órdenes de compra. */
    public readonly Resources\PurchaseOrderPayments $purchaseOrderPayments;

    /** Órdenes de compra. */
    public readonly Resources\PurchaseApprovalSteps $purchaseApprovalSteps;

    /** Órdenes de compra. */
    public readonly Resources\PurchaseProjects $purchaseProjects;

    /** Órdenes de compra. */
    public readonly Resources\PurchaseSchedules $purchaseSchedules;

    /** Portal de proveedores. */
    public readonly Resources\SupplierPortalSettings $supplierPortalSettings;

    /** Portal de proveedores. */
    public readonly Resources\SupplierPortalRequirements $supplierPortalRequirements;

    /** Portal de proveedores. */
    public readonly Resources\PortalSuppliers $portalSuppliers;

    /** Órdenes de compra. */
    public readonly Resources\PaymentPlanTemplates $paymentPlanTemplates;

    /** Órdenes de compra. */
    public readonly Resources\Requisitions $requisitions;

    /** Órdenes de compra. */
    public readonly Resources\SupplierProducts $supplierProducts;

    /** Órdenes de compra. */
    public readonly Resources\SupplierPriceRequests $supplierPriceRequests;

    /** Inventario. */
    public readonly Resources\StockTransfers $stockTransfers;

    /** Inventario. */
    public readonly Resources\StockCounts $stockCounts;

    /** Inventario. */
    public readonly Resources\InventorySettings $inventorySettings;

    /** Inventario. */
    public readonly Resources\ReorderSuggestions $reorderSuggestions;

    /** Inventario. */
    public readonly Resources\InventoryReport $inventoryReport;

    /** Catálogos del SAT. */
    public readonly Resources\SatCatalogs $satCatalogs;

    /** Listas del SAT. */
    public readonly Resources\SatLists $satLists;

    /** Verificar comprobantes. */
    public readonly Resources\CfdiVerifications $cfdiVerifications;

    /** Equipo. */
    public readonly Resources\Members $members;

    /** Equipo. */
    public readonly Resources\Invitations $invitations;

    /** Equipo. */
    public readonly Resources\Roles $roles;

    /** Equipo. */
    public readonly Resources\Permissions $permissions;

    /** Equipo. */
    public readonly Resources\OrgChart $orgChart;

    /** Equipo. */
    public readonly Resources\ApprovalPolicy $approvalPolicy;

    /** Exportaciones. */
    public readonly Resources\Exports $exports;

    /** Descargas del SAT. */
    public readonly Resources\SatDownloads $satDownloads;

    /** Descargas del SAT. */
    public readonly Resources\InvoiceUploads $invoiceUploads;

    /** Descargas del SAT. */
    public readonly Resources\SatInvoices $satInvoices;

    /** Descargas del SAT. */
    public readonly Resources\SatCancellations $satCancellations;

    /** Descargas del SAT. */
    public readonly Resources\SatRetentions $satRetentions;

    /** Facturas. */
    public readonly Resources\StampQueue $stampQueue;

    /** Facturas. */
    public readonly Resources\ApprovalRequests $approvalRequests;

    /** Descargas del SAT. */
    public readonly Resources\CancellationRequests $cancellationRequests;

    /** Portal de proveedores. */
    public readonly Resources\SupplierInvoices $supplierInvoices;

    /** Pagos a proveedores. */
    public readonly Resources\PayableInvoices $payableInvoices;

    /** Pagos a proveedores. */
    public readonly Resources\Payouts $payouts;

    /** Pagos a proveedores. */
    public readonly Resources\PayeeAccounts $payeeAccounts;

    /** Pagos a proveedores. */
    public readonly Resources\PayoutMandates $payoutMandates;

    /** Declaraciones del SAT. */
    public readonly Resources\SatDeclarations $satDeclarations;

    /** Declaraciones del SAT. */
    public readonly Resources\SatViewers $satViewers;

    /** Declaraciones del SAT. */
    public readonly Resources\SatRefreshes $satRefreshes;

    /** Autofactura. */
    public readonly Resources\Tickets $tickets;

    /** Autofactura. */
    public readonly Resources\GlobalInvoices $globalInvoices;

    /** Punto de venta. */
    public readonly Resources\Pos $pos;

    /** Contabilidad. */
    public readonly Resources\Accounting $accounting;

    /** Contabilidad. */
    public readonly Resources\VatRefundRequests $vatRefundRequests;

    /** Contabilidad. */
    public readonly Resources\IncomeTaxSettings $incomeTaxSettings;

    /** Contabilidad. */
    public readonly Resources\ForeignSuppliers $foreignSuppliers;

    /** Contabilidad. */
    public readonly Resources\ForeignOperations $foreignOperations;

    /** Contabilidad. */
    public readonly Resources\ManualEntries $manualEntries;

    /** Contabilidad. */
    public readonly Resources\AutomaticEntries $automaticEntries;

    /** Contabilidad. */
    public readonly Resources\PrepaidExpenses $prepaidExpenses;

    /** Contabilidad. */
    public readonly Resources\OpeningBalances $openingBalances;

    /** Contabilidad. */
    public readonly Resources\FixedAssets $fixedAssets;

    /** Contabilidad. */
    public readonly Resources\AccountingSettings $accountingSettings;

    /** Contabilidad. */
    public readonly Resources\ClosedPeriod $closedPeriod;

    /** Contabilidad. */
    public readonly Resources\FxRevaluations $fxRevaluations;

    /** Contabilidad. */
    public readonly Resources\CostOfSales $costOfSales;

    /** Contabilidad. */
    public readonly Resources\Budgets $budgets;

    /** Contabilidad. */
    public readonly Resources\InflationAdjustments $inflationAdjustments;

    /** Contabilidad. */
    public readonly Resources\InflationAccounts $inflationAccounts;

    /** Contabilidad. */
    public readonly Resources\AnnualReturns $annualReturns;

    /** Contabilidad. */
    public readonly Resources\ResicoAnnualReturns $resicoAnnualReturns;

    /** Contabilidad. */
    public readonly Resources\CashFlowAnnualReturns $cashFlowAnnualReturns;

    /** Contabilidad. */
    public readonly Resources\NonprofitAnnualReturns $nonprofitAnnualReturns;

    /** Contabilidad. */
    public readonly Resources\IndividualAnnualReturns $individualAnnualReturns;

    /** Contabilidad. */
    public readonly Resources\DepreciationReconciliations $depreciationReconciliations;

    /** Contabilidad. */
    public readonly Resources\BookDepreciationRates $bookDepreciationRates;

    /** Contabilidad. */
    public readonly Resources\ChartTemplates $chartTemplates;

    /** Contabilidad. */
    public readonly Resources\AccountRenumberings $accountRenumberings;

    /** Contabilidad. */
    public readonly Resources\BooksLog $booksLog;

    /** Contabilidad. */
    public readonly Resources\ConsolidationEliminations $consolidationEliminations;

    /** Contabilidad. */
    public readonly Resources\EntryTemplates $entryTemplates;

    /** Contabilidad. */
    public readonly Resources\CostCenterResults $costCenterResults;

    /** Contabilidad. */
    public readonly Resources\PayrollProvisions $payrollProvisions;

    /** Contabilidad. */
    public readonly Resources\TaxDeterminations $taxDeterminations;

    /** Contabilidad. */
    public readonly Resources\LedgerBankAccounts $ledgerBankAccounts;

    /** Contabilidad. */
    public readonly Resources\BankMovements $bankMovements;

    /** Tiendas en línea. */
    public readonly Resources\StoreConnections $storeConnections;

    /** Facturas recurrentes. */
    public readonly Resources\RecurringInvoices $recurringInvoices;

    /** Facturas recurrentes. */
    public readonly Resources\InpcAdjustments $inpcAdjustments;

    /** Facturas. */
    public readonly Resources\PendingItems $pendingItems;

    /** Cotizaciones. */
    public readonly Resources\Quotes $quotes;

    /** CRM. */
    public readonly Resources\Crm $crm;

    /** Pedidos. */
    public readonly Resources\SalesOrders $salesOrders;

    /** Llaves de API. */
    public readonly Resources\ApiKeys $apiKeys;

    /** Webhooks. */
    public readonly Resources\WebhookEndpoints $webhookEndpoints;

    /** Eventos. */
    public readonly Resources\Events $events;

    /**
     * @param string|null $apiKey Su llave fk_test_… o fk_live_…; sin ella, la variable FISCALISTO_API_KEY.
     * @param array{base_url?: string, max_retries?: int, timeout?: float|int, transport?: callable, sleep?: callable} $options
     */
    public function __construct(?string $apiKey = null, array $options = [])
    {
        parent::__construct($apiKey, $options);
        $this->account = new Resources\Account($this);
        $this->testData = new Resources\TestData($this);
        $this->sandboxes = new Resources\Sandboxes($this);
        $this->testClocks = new Resources\TestClocks($this);
        $this->balance = new Resources\Balance($this);
        $this->issuers = new Resources\Issuers($this);
        $this->scheduleSettings = new Resources\ScheduleSettings($this);
        $this->settingChanges = new Resources\SettingChanges($this);
        $this->invoices = new Resources\Invoices($this);
        $this->receivables = new Resources\Receivables($this);
        $this->customers = new Resources\Customers($this);
        $this->collectionSettings = new Resources\CollectionSettings($this);
        $this->collectionReminders = new Resources\CollectionReminders($this);
        $this->onlinePaymentSettings = new Resources\OnlinePaymentSettings($this);
        $this->cashForecast = new Resources\CashForecast($this);
        $this->bankTransactions = new Resources\BankTransactions($this);
        $this->settlements = new Resources\Settlements($this);
        $this->purchaseReceipts = new Resources\PurchaseReceipts($this);
        $this->payments = new Resources\Payments($this);
        $this->creditNotes = new Resources\CreditNotes($this);
        $this->advances = new Resources\Advances($this);
        $this->retentions = new Resources\Retentions($this);
        $this->retentionBatches = new Resources\RetentionBatches($this);
        $this->employees = new Resources\Employees($this);
        $this->employeeNoticeSettings = new Resources\EmployeeNoticeSettings($this);
        $this->vacationRequests = new Resources\VacationRequests($this);
        $this->payrollReceipts = new Resources\PayrollReceipts($this);
        $this->payrollBatches = new Resources\PayrollBatches($this);
        $this->payrollApprovals = new Resources\PayrollApprovals($this);
        $this->payrollBankFiles = new Resources\PayrollBankFiles($this);
        $this->payrollPayouts = new Resources\PayrollPayouts($this);
        $this->imssMovements = new Resources\ImssMovements($this);
        $this->imssFiles = new Resources\ImssFiles($this);
        $this->idse = new Resources\Idse($this);
        $this->idseSubmissions = new Resources\IdseSubmissions($this);
        $this->idseLotes = new Resources\IdseLotes($this);
        $this->idseEmisiones = new Resources\IdseEmisiones($this);
        $this->employeeDeductions = new Resources\EmployeeDeductions($this);
        $this->variableSalaries = new Resources\VariableSalaries($this);
        $this->annualAdjustments = new Resources\AnnualAdjustments($this);
        $this->payrollTaxes = new Resources\PayrollTaxes($this);
        $this->payrollReports = new Resources\PayrollReports($this);
        $this->payrollCalendar = new Resources\PayrollCalendar($this);
        $this->repseContracts = new Resources\RepseContracts($this);
        $this->repseProfile = new Resources\RepseProfile($this);
        $this->repseReturns = new Resources\RepseReturns($this);
        $this->riskCases = new Resources\RiskCases($this);
        $this->riskPremiums = new Resources\RiskPremiums($this);
        $this->standingJobs = new Resources\StandingJobs($this);
        $this->employeeDocuments = new Resources\EmployeeDocuments($this);
        $this->employeeDocumentTemplates = new Resources\EmployeeDocumentTemplates($this);
        $this->payrollOrgChart = new Resources\PayrollOrgChart($this);
        $this->hiring = new Resources\Hiring($this);
        $this->candidates = new Resources\Candidates($this);
        $this->training = new Resources\Training($this);
        $this->trainingCourses = new Resources\TrainingCourses($this);
        $this->climate = new Resources\Climate($this);
        $this->climateSurveys = new Resources\ClimateSurveys($this);
        $this->climateActions = new Resources\ClimateActions($this);
        $this->climateComplaints = new Resources\ClimateComplaints($this);
        $this->reviewCycles = new Resources\ReviewCycles($this);
        $this->reviewObjectives = new Resources\ReviewObjectives($this);
        $this->invoiceBatches = new Resources\InvoiceBatches($this);
        $this->taxIds = new Resources\TaxIds($this);
        $this->branches = new Resources\Branches($this);
        $this->rules = new Resources\Rules($this);
        $this->supplierGroups = new Resources\SupplierGroups($this);
        $this->findings = new Resources\Findings($this);
        $this->costCenters = new Resources\CostCenters($this);
        $this->tags = new Resources\Tags($this);
        $this->priceLists = new Resources\PriceLists($this);
        $this->customerGroups = new Resources\CustomerGroups($this);
        $this->prices = new Resources\Prices($this);
        $this->attendance = new Resources\Attendance($this);
        $this->expensePeople = new Resources\ExpensePeople($this);
        $this->expenseReports = new Resources\ExpenseReports($this);
        $this->expensePolicy = new Resources\ExpensePolicy($this);
        $this->customerDataRequests = new Resources\CustomerDataRequests($this);
        $this->products = new Resources\Products($this);
        $this->satMailboxMessages = new Resources\SatMailboxMessages($this);
        $this->satFindings = new Resources\SatFindings($this);
        $this->satFindingCounterparties = new Resources\SatFindingCounterparties($this);
        $this->companyReport = new Resources\CompanyReport($this);
        $this->materialitySuppliers = new Resources\MaterialitySuppliers($this);
        $this->materialityInvoices = new Resources\MaterialityInvoices($this);
        $this->materialityEvidenceRequests = new Resources\MaterialityEvidenceRequests($this);
        $this->materialityDossiers = new Resources\MaterialityDossiers($this);
        $this->satReviews = new Resources\SatReviews($this);
        $this->companyFile = new Resources\CompanyFile($this);
        $this->legalReserve = new Resources\LegalReserve($this);
        $this->legalParties = new Resources\LegalParties($this);
        $this->shareMovements = new Resources\ShareMovements($this);
        $this->ownershipLinks = new Resources\OwnershipLinks($this);
        $this->companyRoles = new Resources\CompanyRoles($this);
        $this->companyMeetings = new Resources\CompanyMeetings($this);
        $this->partnerLoans = new Resources\PartnerLoans($this);
        $this->satRiskCheck = new Resources\SatRiskCheck($this);
        $this->taxDiscrepancy = new Resources\TaxDiscrepancy($this);
        $this->warehouses = new Resources\Warehouses($this);
        $this->stockMovements = new Resources\StockMovements($this);
        $this->stockAdjustments = new Resources\StockAdjustments($this);
        $this->productionOrders = new Resources\ProductionOrders($this);
        $this->purchaseOrders = new Resources\PurchaseOrders($this);
        $this->directPurchases = new Resources\DirectPurchases($this);
        $this->purchaseOrderPayments = new Resources\PurchaseOrderPayments($this);
        $this->purchaseApprovalSteps = new Resources\PurchaseApprovalSteps($this);
        $this->purchaseProjects = new Resources\PurchaseProjects($this);
        $this->purchaseSchedules = new Resources\PurchaseSchedules($this);
        $this->supplierPortalSettings = new Resources\SupplierPortalSettings($this);
        $this->supplierPortalRequirements = new Resources\SupplierPortalRequirements($this);
        $this->portalSuppliers = new Resources\PortalSuppliers($this);
        $this->paymentPlanTemplates = new Resources\PaymentPlanTemplates($this);
        $this->requisitions = new Resources\Requisitions($this);
        $this->supplierProducts = new Resources\SupplierProducts($this);
        $this->supplierPriceRequests = new Resources\SupplierPriceRequests($this);
        $this->stockTransfers = new Resources\StockTransfers($this);
        $this->stockCounts = new Resources\StockCounts($this);
        $this->inventorySettings = new Resources\InventorySettings($this);
        $this->reorderSuggestions = new Resources\ReorderSuggestions($this);
        $this->inventoryReport = new Resources\InventoryReport($this);
        $this->satCatalogs = new Resources\SatCatalogs($this);
        $this->satLists = new Resources\SatLists($this);
        $this->cfdiVerifications = new Resources\CfdiVerifications($this);
        $this->members = new Resources\Members($this);
        $this->invitations = new Resources\Invitations($this);
        $this->roles = new Resources\Roles($this);
        $this->permissions = new Resources\Permissions($this);
        $this->orgChart = new Resources\OrgChart($this);
        $this->approvalPolicy = new Resources\ApprovalPolicy($this);
        $this->exports = new Resources\Exports($this);
        $this->satDownloads = new Resources\SatDownloads($this);
        $this->invoiceUploads = new Resources\InvoiceUploads($this);
        $this->satInvoices = new Resources\SatInvoices($this);
        $this->satCancellations = new Resources\SatCancellations($this);
        $this->satRetentions = new Resources\SatRetentions($this);
        $this->stampQueue = new Resources\StampQueue($this);
        $this->approvalRequests = new Resources\ApprovalRequests($this);
        $this->cancellationRequests = new Resources\CancellationRequests($this);
        $this->supplierInvoices = new Resources\SupplierInvoices($this);
        $this->payableInvoices = new Resources\PayableInvoices($this);
        $this->payouts = new Resources\Payouts($this);
        $this->payeeAccounts = new Resources\PayeeAccounts($this);
        $this->payoutMandates = new Resources\PayoutMandates($this);
        $this->satDeclarations = new Resources\SatDeclarations($this);
        $this->satViewers = new Resources\SatViewers($this);
        $this->satRefreshes = new Resources\SatRefreshes($this);
        $this->tickets = new Resources\Tickets($this);
        $this->globalInvoices = new Resources\GlobalInvoices($this);
        $this->pos = new Resources\Pos($this);
        $this->accounting = new Resources\Accounting($this);
        $this->vatRefundRequests = new Resources\VatRefundRequests($this);
        $this->incomeTaxSettings = new Resources\IncomeTaxSettings($this);
        $this->foreignSuppliers = new Resources\ForeignSuppliers($this);
        $this->foreignOperations = new Resources\ForeignOperations($this);
        $this->manualEntries = new Resources\ManualEntries($this);
        $this->automaticEntries = new Resources\AutomaticEntries($this);
        $this->prepaidExpenses = new Resources\PrepaidExpenses($this);
        $this->openingBalances = new Resources\OpeningBalances($this);
        $this->fixedAssets = new Resources\FixedAssets($this);
        $this->accountingSettings = new Resources\AccountingSettings($this);
        $this->closedPeriod = new Resources\ClosedPeriod($this);
        $this->fxRevaluations = new Resources\FxRevaluations($this);
        $this->costOfSales = new Resources\CostOfSales($this);
        $this->budgets = new Resources\Budgets($this);
        $this->inflationAdjustments = new Resources\InflationAdjustments($this);
        $this->inflationAccounts = new Resources\InflationAccounts($this);
        $this->annualReturns = new Resources\AnnualReturns($this);
        $this->resicoAnnualReturns = new Resources\ResicoAnnualReturns($this);
        $this->cashFlowAnnualReturns = new Resources\CashFlowAnnualReturns($this);
        $this->nonprofitAnnualReturns = new Resources\NonprofitAnnualReturns($this);
        $this->individualAnnualReturns = new Resources\IndividualAnnualReturns($this);
        $this->depreciationReconciliations = new Resources\DepreciationReconciliations($this);
        $this->bookDepreciationRates = new Resources\BookDepreciationRates($this);
        $this->chartTemplates = new Resources\ChartTemplates($this);
        $this->accountRenumberings = new Resources\AccountRenumberings($this);
        $this->booksLog = new Resources\BooksLog($this);
        $this->consolidationEliminations = new Resources\ConsolidationEliminations($this);
        $this->entryTemplates = new Resources\EntryTemplates($this);
        $this->costCenterResults = new Resources\CostCenterResults($this);
        $this->payrollProvisions = new Resources\PayrollProvisions($this);
        $this->taxDeterminations = new Resources\TaxDeterminations($this);
        $this->ledgerBankAccounts = new Resources\LedgerBankAccounts($this);
        $this->bankMovements = new Resources\BankMovements($this);
        $this->storeConnections = new Resources\StoreConnections($this);
        $this->recurringInvoices = new Resources\RecurringInvoices($this);
        $this->inpcAdjustments = new Resources\InpcAdjustments($this);
        $this->pendingItems = new Resources\PendingItems($this);
        $this->quotes = new Resources\Quotes($this);
        $this->crm = new Resources\Crm($this);
        $this->salesOrders = new Resources\SalesOrders($this);
        $this->apiKeys = new Resources\ApiKeys($this);
        $this->webhookEndpoints = new Resources\WebhookEndpoints($this);
        $this->events = new Resources\Events($this);
    }
}
