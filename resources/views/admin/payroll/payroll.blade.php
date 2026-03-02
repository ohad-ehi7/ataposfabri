@extends('admin.layouts.app')

@section('style')
    <!-- Inclure Font Awesome via CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
@endsection

@section('content')
    <div class="pagetitle">
        <h1>{{ __('Payroll Management') }}</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Payroll</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row mb-3">
            <div class="col-md-6"></div>
            <div class="col-md-6 text-end">
                <a href="" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPayrollModal"><i
                        class="bi bi-plus-circle"></i> <span>Add Payroll</span></a>


            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Payroll </h5>

                        <div class="row">
                            <div id="searchContainer" class="col-md-6 mt-4 mb-4 text-start">
                                <input type="search" class="form-control" id="searchInput" placeholder="Searc">
                            </div>

                            <div class="col-md-6 mt-4 mb-4 text-end">
                                <button id="eportPdf" class="btn btn-sm btn-outline-danger"><i
                                        class="bi bi-file-earmark-pdf"></i> PDF</button>
                                <button id="exportExcel" class="btn btn-sm btn-outline-success"><i
                                        class="bi bi-file-earmark-excel"></i> XLSX</button>
                                <button id="print" class="btn btn-sm btn-outline-primary"><i class="bi bi-printer"></i>
                                    PRINT</button>

                            </div>
                        </div>

                        <!-- -set a title to rename the title of exporting form (PDF, )- -->
                        <input type="hidden" id="table-title" value="List Of Suppliers">
                        {{-- end section button print, exce --}}

                        <div style="overflow-x: auto;">
                            <table
                                style="border-collapse: collapse;	width: 100%; max-width: 100%;	margin-bottom: 1rem; background-color: transparent;"
                                id="table" class="table-striped dt-responsive nowrap" style="width:100%">

                                <thead>
                                    <tr>

                                        <th>Employee</th>
                                        <th>Shift</th>
                                        <th>Period</th>
                                        <th>Salary</th>
                                        <th>Bonus</th>
                                        <th>Deduction</th> <!-- Nouvelle colonne -->
                                        <th>Payment Date</th>
                                        <th>Overtime</th>
                                        <th>Overtime Rate</th>
                                        <th>Overtime Amount</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($payrolls as $payroll)
                                        <tr>

                                            <td>{{ $payroll->employee->fullname }}</td>
                                            <td>
                                                {{ $payroll->shift->name }} ({{ $payroll->shift->formatted_hours }})
                                            </td>

                                            <td>{{ $payroll->month }}/{{ $payroll->year }}</td>
                                            <td>{{ number_format($payroll->gross_salary, 2) }}</td>
                                            <td>{{ number_format($payroll->bonus, 2) }}</td>
                                            <td>{{ $payroll->loan_deduction ? number_format($payroll->loan_deduction, 2) : '--------------' }}</td>
                                            <td>{{ $payroll->payment_date }}</td>
                                            <td>{{ $payroll->overtime ? 'Yes' : 'No' }}</td>
                                            <td>{{ $payroll->overtime_rate ? number_format($payroll->overtime_rate, 2) : '--------------' }}
                                            </td>
                                            <td>{{ $payroll->overtime_amount ? number_format($payroll->overtime_amount, 2) : '--------------' }}
                                            </td>
                                            <td>
                                                <span
                                                    class="badge bg-{{ $payroll->status == 'approved' ? 'success' : ($payroll->status == 'rejected' ? 'danger' : 'warning') }}">
                                                    {{ ucfirst($payroll->status) }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-2">
                                                    <!-- Bouton Voir -->
                                                    <a href="#" class="btn btn-info btn-view-payroll"
                                                        data-bs-toggle="modal" data-bs-target="#payrollViewModal"
                                                        data-id="{{ $payroll->id }}"
                                                        data-code="{{ $payroll->payroll_code }}"
                                                        data-employee="{{ $payroll->employee->fname }} {{ $payroll->employee->lname }}"
                                                        data-job-title="{{ $payroll->employee->job_title ?? '' }}"
                                                        data-email="{{ $payroll->employee->email ?? '' }}"
                                                        data-shift="{{ $payroll->shift->name ?? '' }}"
                                                        data-month="{{ $payroll->month }}"
                                                        data-year="{{ $payroll->year }}"
                                                        data-gross="{{ $payroll->gross_salary }}"
                                                        data-bonus="{{ $payroll->bonus }}"
                                                        data-loan-deduction="{{ $payroll->loan_deduction ?? 0 }}"
                                                        data-date="{{ $payroll->payment_date }}"
                                                        data-hours="{{ $payroll->hours }}"
                                                        data-overtime="{{ $payroll->overtime ? 'Oui' : 'Non' }}"
                                                        data-overtime-rate="{{ $payroll->overtime_rate }}"
                                                        data-overtime-amount="{{ $payroll->overtime_amount }}"
                                                        data-overtime-hours="{{ $payroll->hours }}"
                                                        data-status="{{ $payroll->status }}"
                                                        data-company-name="{{ $payroll->setting->company_name ?? '' }}"
                                                        data-company-email="{{ $payroll->setting->company_email ?? '' }}"
                                                        data-company-phone="{{ $payroll->setting->company_phone ?? '' }}"
                                                        data-company-address="{{ $payroll->setting->company_address ?? '' }}"
                                                        data-company-logo="{{ $payroll->setting->logo ? asset('assets/img/setting/' . $payroll->setting->logo) : '' }}"
                                                        data-shift-hours="{{ $payroll->shift->hours_per_shift ?? '' }}">
                                                        <i class="bi bi-eye" title="Voir"></i>
                                                    </a>

                                                    <!-- Éditer -->
                                                    <a href="#" class="btn btn-success btn-edit-payroll"
                                                        data-bs-toggle="modal" data-bs-target="#payrollEditModal"
                                                        data-id="{{ $payroll->id }}"
                                                        data-code="{{ $payroll->payroll_code }}"
                                                        data-employee_id="{{ $payroll->employee_id }}"
                                                        data-shift_id="{{ $payroll->shift_id }}"
                                                        data-setting_id="{{ $payroll->setting_id }}"
                                                        data-month="{{ $payroll->month }}"
                                                        data-year="{{ $payroll->year }}"
                                                        data-gross="{{ $payroll->gross_salary }}"
                                                        data-bonus="{{ $payroll->bonus }}"
                                                        data-loan_deduction="{{ $payroll->loan_deduction ?? 0 }}"
                                                        data-date="{{ $payroll->payment_date }}"
                                                        data-hours="{{ $payroll->hours }}"
                                                        data-overtime="{{ $payroll->overtime }}"
                                                        data-overtime_rate="{{ $payroll->overtime_rate }}"
                                                        data-overtime_amount="{{ $payroll->overtime_amount }}"
                                                        data-status="{{ $payroll->status }}">
                                                        <i class="bi bi-pencil-square" title="Modifier"></i>
                                                    </a>


                                                    <!-- Supprimer -->
                                                    <a href="#" class="btn btn-danger btn-delete-payroll"
                                                        data-id="{{ $payroll->id }}">
                                                        <i class="bi bi-trash" title="Supprimer"></i>
                                                    </a>

                                                </div>
                                            </td>


                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Add Payroll Modal HTML -->
    <div class="modal fade" id="addPayrollModal" tabindex="-1" aria-labelledby="addPayrollModalLabel"
        aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog" style="max-width: 800px;">
            <div class="modal-content"
                style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 fw-bold text-grey" id="addPayrollModalLabel" style="margin: 0;">
                        {{ __('page.Add Payroll') }}
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addPayrollForm" action="{{ route('admin.payroll.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="setting_id" value="{{ $setting->id }}">
                    <div class="modal-body">
                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6">

                                <!-- Employee Selection -->
                                <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                    <select
                                        style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; appearance: none; -webkit-appearance: none; color: #000000a2; -moz-appearance: none; background-color: transparent; cursor: pointer; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                        name="employee_id" required>
                                        <option value="" disabled selected>Select Employee</option>
                                        @foreach ($employees as $employee)
                                            <option value="{{ $employee->id }}">
                                                {{ $employee->full_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div
                                        style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                        &#9662;</div>
                                    <label
                                        style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                        for="employee_id">Employee<span class="text-danger">*</span></label>
                                </div>

                                <!-- Month Selection -->
                                <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                    <select
                                        style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; appearance: none; -webkit-appearance: none; color: #000000a2; -moz-appearance: none; background-color: transparent; cursor: pointer; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                        name="month" required>
                                        <option value="" disabled selected>Select Month</option>
                                        @php
                                            $months = [
                                                'Janvier',
                                                'Février',
                                                'Mars',
                                                'Avril',
                                                'Mai',
                                                'Juin',
                                                'Juillet',
                                                'Août',
                                                'Septembre',
                                                'Octobre',
                                                'Novembre',
                                                'Décembre',
                                            ];
                                        @endphp

                                        @foreach ($months as $month)
                                            <option value="{{ $month }}">{{ $month }}</option>
                                        @endforeach


                                    </select>
                                    <div
                                        style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                        &#9662;</div>
                                    <label
                                        style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                        for="month">Month<span class="text-danger">*</span></label>
                                </div>

                                <!-- Gross Salary -->
                                <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                    <input
                                        style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                        type="number" step="0.01" name="gross_salary"
                                        placeholder="Enter gross salary" required>
                                    <label
                                        style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                        for="gross_salary">Gross Salary<span class="text-danger">*</span></label>
                                </div>

                                <!-- Payment Date -->
                                <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                    <input
                                        style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                        type="date" name="payment_date" required>
                                    <label
                                        style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                        for="payment_date">Payment Date<span class="text-danger">*</span></label>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-6">
                                <!-- Shift Selection -->
                                <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                    <select
                                        style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; appearance: none; -webkit-appearance: none; color: #000000a2; -moz-appearance: none; background-color: transparent; cursor: pointer; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                        name="shift_id" required>
                                        <option value="" disabled selected>Select Shift</option>
                                        @foreach ($shifts as $shift)
                                            <option value="{{ $shift->id }}" data-start="{{ $shift->start_at }}"
                                                data-end="{{ $shift->end_at }}">
                                                {{ $shift->name }} ({{ $shift->formatted_hours }})
                                            </option>
                                        @endforeach

                                    </select>
                                    <div
                                        style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                        &#9662;</div>
                                    <label
                                        style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                        for="shift_id">Shift<span class="text-danger">*</span></label>
                                </div>

                                <!-- Year -->
                                <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                    <input
                                        style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                        type="number" name="year" value="{{ date('Y') }}"
                                        placeholder="Enter year" required>
                                    <label
                                        style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                        for="year">Year<span class="text-danger">*</span></label>
                                </div>

                                <!-- Bonus -->
                                <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                    <input
                                        style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                        type="number" step="0.01" name="bonus" placeholder="Enter bonus">
                                    <label
                                        style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                        for="bonus">Bonus</label>
                                </div>
                                <!-- Dans les deux modals, ajoutez cette section après le champ Bonus -->
                                <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                    <input
                                        style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                        type="number" step="0.01" name="loan_deduction" id="loanDeduction"
                                        placeholder="Enter loan deduction amount">
                                    <label
                                        style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                        for="loan_deduction">Loan Deduction</label>
                                </div>

                                <!-- Hours Worked -->
                                <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                    <input
                                        style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                        type="text" name="hours_display" id="hoursDisplay"
                                        placeholder="Calculated hours" disabled>
                                    <input type="hidden" name="hours" id="hoursReal">
                                    <label
                                        style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                        for="hours">Hours Worked</label>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Row (Full Width) -->
                        <div class="row">
                            <div class="col-md-6">
                                <!-- Status Selection -->
                                <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                    <select
                                        style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; appearance: none; -webkit-appearance: none; color: #000000a2; -moz-appearance: none; background-color: transparent; cursor: pointer; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                        name="status" required>
                                        <option value="" disabled selected>Select Status</option>
                                        <option value="pending">Pending</option>
                                        <option value="approved">Approved</option>
                                        <option value="rejected">Rejected</option>
                                    </select>
                                    <div
                                        style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                        &#9662;</div>
                                    <label
                                        style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                        for="status">Status<span class="text-danger">*</span></label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <!-- Overtime Toggle -->
                                <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                    <div class="form-check form-switch" style="padding-top: 20px;">
                                        <input class="form-check-input" type="checkbox" name="overtime" value="1"
                                            id="overtimeSwitch">
                                        <label class="form-check-label" for="overtimeSwitch"
                                            style="font-weight: bold;">Overtime</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Overtime Fields -->
                        <div class="row">
                            <div class="col-md-6">
                                <!-- Overtime Rate -->
                                <div id="overtimeRateContainer"
                                    style="display: none; position: relative; margin: 10px auto; width: 300px;"
                                    class="mb-4">
                                    <input
                                        style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                        type="number" name="overtime_rate" id="overtimeRate"
                                        placeholder="Enter overtime rate">
                                    <label
                                        style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                        for="overtimeRate">Overtime Rate (HTG/h)</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <!-- Overtime Amount -->
                                <div id="overtimeAmountContainer"
                                    style="display: none; position: relative; margin: 10px auto; width: 300px;"
                                    class="mb-4">
                                    <input
                                        style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                        type="text" name="overtime_amount_display" id="overtimeAmountDisplay"
                                        placeholder="Calculated amount" disabled>
                                    <input type="hidden" name="overtime_amount" id="overtimeAmountReal">
                                    <label
                                        style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                        for="overtimeAmountDisplay">Overtime Amount</label>
                                </div>
                            </div>
                        </div>

                        <!-- Error Messages -->
                        <small id="errorPayrollAdd" class="form-text text-danger"></small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal"
                            style="border-radius: 5px;">Cancel</button>
                        <button type="submit" class="btn btn-primary" style="border-radius: 5px;">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Edit Payroll Modal HTML -->
    <div class="modal fade" id="payrollEditModal" tabindex="-1" aria-labelledby="editPayrollModalLabel"
        aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog" style="max-width: 800px;">
            <div class="modal-content"
                style="background-color: white; border-radius: 5px; box-shadow: 2px 2px 1px 1px rgba(0, 0, 0, 0.63);">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 fw-bold text-grey" id="editPayrollModalLabel" style="margin: 0;">
                        {{ __('page.Edit Payroll') }}
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editPayrollForm" action="{{ route('admin.payroll.edit') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id" id="editPayrollId">
                    <input type="hidden" name="setting_id" value="{{ $setting->id }}">
                    <div class="modal-body">
                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6">

                                <!-- Employee Selection -->
                                <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                    <select
                                        style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; appearance: none; -webkit-appearance: none; color: #000000a2; -moz-appearance: none; background-color: transparent; cursor: pointer; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                        name="employee_id" id="editEmployeeId" required>
                                        <option value="" disabled>Select Employee</option>
                                        @foreach ($employees as $employee)
                                            <option value="{{ $employee->id }}">
                                                {{ $employee->full_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div
                                        style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                        &#9662;</div>
                                    <label
                                        style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                        for="employee_id">Employee<span class="text-danger">*</span></label>
                                </div>

                                <!-- Month Selection -->
                                <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                    <select
                                        style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; appearance: none; -webkit-appearance: none; color: #000000a2; -moz-appearance: none; background-color: transparent; cursor: pointer; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                        name="month" id="editMonth" required>
                                        <option value="" disabled>Select Month</option>
                                        @php
                                            $months = [
                                                'Janvier',
                                                'Février',
                                                'Mars',
                                                'Avril',
                                                'Mai',
                                                'Juin',
                                                'Juillet',
                                                'Août',
                                                'Septembre',
                                                'Octobre',
                                                'Novembre',
                                                'Décembre',
                                            ];
                                        @endphp

                                        @foreach ($months as $month)
                                            <option value="{{ $month }}">{{ $month }}</option>
                                        @endforeach
                                    </select>
                                    <div
                                        style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                        &#9662;</div>
                                    <label
                                        style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                        for="month">Month<span class="text-danger">*</span></label>
                                </div>

                                <!-- Gross Salary -->
                                <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                    <input
                                        style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                        type="number" step="0.01" name="gross_salary" id="editGrossSalary"
                                        placeholder="Enter gross salary" required>
                                    <label
                                        style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                        for="gross_salary">Gross Salary<span class="text-danger">*</span></label>
                                </div>

                                <!-- Payment Date -->
                                <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                    <input
                                        style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                        type="date" name="payment_date" id="editPaymentDate" required>
                                    <label
                                        style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                        for="payment_date">Payment Date<span class="text-danger">*</span></label>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-6">
                                <!-- Shift Selection -->
                                <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                    <select
                                        style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; appearance: none; -webkit-appearance: none; color: #000000a2; -moz-appearance: none; background-color: transparent; cursor: pointer; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                        name="shift_id" id="editShiftId" required>
                                        <option value="" disabled>Select Shift</option>
                                        @foreach ($shifts as $shift)
                                            <option value="{{ $shift->id }}" data-start="{{ $shift->start_at }}"
                                                data-end="{{ $shift->end_at }}">
                                                {{ $shift->name }} ({{ $shift->formatted_hours }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <div
                                        style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                        &#9662;</div>
                                    <label
                                        style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                        for="shift_id">Shift<span class="text-danger">*</span></label>
                                </div>

                                <!-- Year -->
                                <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                    <input
                                        style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                        type="number" name="year" id="editYear" value="{{ date('Y') }}"
                                        placeholder="Enter year" required>
                                    <label
                                        style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                        for="year">Year<span class="text-danger">*</span></label>
                                </div>

                                <!-- Bonus -->
                                <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                    <input
                                        style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                        type="number" step="0.01" name="bonus" id="editBonus"
                                        placeholder="Enter bonus">
                                    <label
                                        style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                        for="bonus">Bonus</label>
                                </div>
                                <!-- Modal d'édition - Champ Loan Deduction -->
                                <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                    <input
                                        style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                        type="number" step="0.01" name="loan_deduction" id="editLoanDeduction"
                                        placeholder="Enter loan deduction amount">
                                    <label
                                        style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                        for="loan_deduction">Loan Deduction</label>
                                </div>

                                <!-- Hours Worked -->
                                <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                    <input
                                        style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                        type="text" name="hours_display" id="editHoursDisplay"
                                        placeholder="Calculated hours" disabled>
                                    <input type="hidden" name="hours" id="editHoursReal">
                                    <label
                                        style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                        for="hours">Hours Worked</label>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Row (Full Width) -->
                        <div class="row">
                            <div class="col-md-6">
                                <!-- Status Selection -->
                                <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                    <select
                                        style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; appearance: none; -webkit-appearance: none; color: #000000a2; -moz-appearance: none; background-color: transparent; cursor: pointer; outline: none; font-family: 'Barlow Condensed', sans-serif; font-weight: bold; font-style: normal; margin: 2px; padding: 6px;"
                                        name="status" id="editStatus" required>
                                        <option value="" disabled>Select Status</option>
                                        <option value="pending">Pending</option>
                                        <option value="approved">Approved</option>
                                        <option value="rejected">Rejected</option>
                                    </select>
                                    <div
                                        style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); pointer-events: none;">
                                        &#9662;</div>
                                    <label
                                        style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; font-family: 'Barlow Condensed', sans-serif; opacity: 1;"
                                        for="status">Status<span class="text-danger">*</span></label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <!-- Overtime Toggle -->
                                <div style="position: relative; margin: 10px auto; width: 300px;" class="mb-4">
                                    <div class="form-check form-switch" style="padding-top: 20px;">
                                        <input class="form-check-input" type="checkbox" name="overtime" value="1"
                                            id="editOvertimeSwitch">
                                        <label class="form-check-label" for="editOvertimeSwitch"
                                            style="font-weight: bold;">Overtime</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Overtime Fields -->
                        <div class="row">
                            <div class="col-md-6">
                                <!-- Overtime Rate -->
                                <div id="editOvertimeRateContainer"
                                    style="display: none; position: relative; margin: 10px auto; width: 300px;"
                                    class="mb-4">
                                    <input
                                        style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                        type="number" name="overtime_rate" id="editOvertimeRate"
                                        placeholder="Enter overtime rate">
                                    <label
                                        style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                        for="overtimeRate">Overtime Rate (HTG/h)</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <!-- Overtime Amount -->
                                <div id="editOvertimeAmountContainer"
                                    style="display: none; position: relative; margin: 10px auto; width: 300px;"
                                    class="mb-4">
                                    <input
                                        style="width: 100%; padding: 10px; border: none; border-bottom: 1px solid #007bff; font-size: 14px; color: #000000a2; background: none; box-sizing: border-box; outline: none; font-weight: bold; font-style: normal; margin: 2px; padding: 6px; -webkit-box-shadow: 0 0 0 1000px white inset;"
                                        type="text" name="overtime_amount_display" id="editOvertimeAmountDisplay"
                                        placeholder="Calculated amount">
                                    <input type="hidden" name="overtime_amount" id="editOvertimeAmountReal">
                                    <label
                                        style="position: absolute; top: -15px; left: 0; color: #000000; font-size: 16px; font-weight: bold; pointer-events: none; transition: 0.2s ease all; transform-origin: 0 0; opacity: 1;"
                                        for="overtimeAmountDisplay">Overtime Amount</label>
                                </div>
                            </div>
                        </div>

                        <!-- Error Messages -->
                        <small id="errorPayrollEdit" class="form-text text-danger"></small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal"
                            style="border-radius: 5px;">Cancel</button>
                        <button type="submit" class="btn btn-primary" style="border-radius: 5px;">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Modal de visualisation -->
    <div class="modal fade" id="payrollViewModal" tabindex="-1" aria-labelledby="addPayrollModalLabel"
        aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog" style="max-width: 1000px;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Détails de la paie</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="payrollPrintArea">
                    <div class="row align-items-center mb-4">
                        <div class="col-md-3">
                            <img id="company-logo" src="" alt="Logo" class="img-fluid"
                                style="max-height: 80px; display: none;">
                        </div>
                        <div class="col-md-9 text-end">
                            <h3 id="company-name" class="mb-0"></h3>
                            <p id="company-address" class="mb-0"></p>
                            <p id="company-email" class="mb-0"></p>
                            <p id="company-phone" class="mb-0"></p>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p><strong>Employé:</strong> <span id="employee-name"></span></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>ID Employé:</strong> <span id="employee-id"></span></p>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header bg-light">
                            <h5 class="card-title mb-0">Résumé de paiement Du Mois de <span id="summary-period"
                                    class="fw-bold"></span>
                            </h5>
                        </div>
                        <div class="card-body">
                            <!-- Section heures supplémentaires conditionnelle -->
                            <div id="overtime-section" style="display:none;">
                                <div class="row mb-2">
                                    <div class="col-md-6"><strong>Heures</strong></div>
                                    <div class="col-md-6 text-end" id="overtime-hours-display"></div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-md-6"><strong>Taux horaire supplémentaire:</strong></div>
                                    <div class="col-md-6 text-end" id="overtime-rate-display"></div>
                                </div>
                                <div class="row mb-2">
                                    <div class="col-md-6"><strong>Montant heures supplémentaires:</strong></div>
                                    <div class="col-md-6 text-end" id="overtime-amount"></div>
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-md-6"><strong>Total heures travaillées:</strong></div>
                                <div class="col-md-6 text-end" id="total-hours"></div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-md-6"><strong>Salaire de base:</strong></div>
                                <div class="col-md-6 text-end" id="gross-salary"></div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-6"><strong>Bonus:</strong></div>
                                <div class="col-md-6 text-end" id="bonus-amount"></div>
                            </div>
                            <!-- NOUVELLE LIGNE POUR LA DÉDUCTION DE PRÊT -->
                            <div class="row mb-2">
                                <div class="col-md-6"><strong>Déduction prêt:</strong></div>
                                <div class="col-md-6 text-end text-danger" id="loan-deduction"></div>
                            </div>
                            <hr>
                            <div class="row mb-2">
                                <div class="col-md-6"><strong>Total des gains:</strong></div>
                                <div class="col-md-6 text-end" id="total-earnings"></div>
                            </div>
                            <div class="row">
                                <div class="col-md-6"><strong>Salaire Net:</strong></div>
                                <div class="col-md-6 text-end fw-bold" id="net-salary"></div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <p><strong>Date de paiement:</strong> <span id="payment-date"></span></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Statut:</strong> <span id="payroll-status"></span></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-success" id="printPdfBtn">
                        <i class="bi bi-file-earmark-pdf"></i> Imprimer PDF
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <!-- Inclure les bibliothèques JavaScript -->
    <script src="{{ asset('assets/js/cdn/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/js/admin/dataTablesCustom.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/toastr.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/sweetalert2.all.min.js') }}"></script>

    <!-- -both downside cdns 'jspdf & html2canvas' are used to print the table as a screenshot in PDF format- -->
    <script src="{{ asset('assets/js/cdn/html2canvas.min.js') }}"></script>
    <script src="{{ asset('assets/js/cdn/jspdf.umd.min.js') }}"></script>
    <!-- - the below cdn is for generating the xlsx file -->
    <script src="{{ asset('assets/js/cdn/xlsx.full.min.js') }}"></script>
    <!-- - file containing the scripts to export (PDF & XLSX) & printing - -->
    <script src="{{ asset('assets/js/admin/export_file_buttons.js') }}"></script>

    <script>
        // -----------------------  DISPLAY TOASTR MESSAGE
        @if (session('success'))
            toastr.success('{{ session('success') }}');
        @endif

        @if (session('error'))
            toastr.error('{{ session('error') }}');
        @endif
        
         @if (session('warning'))
            toastr.info('{{ session('warning') }}');
        @endif

        //
        // ======================================================
        // FONCTIONS UTILITAIRES GLOBALES
        // ======================================================

        /**
         * Formate un montant en devise HTG
         * @param {number|string} amount - Montant à formater
         * @returns {string} Montant formaté (ex: "1,250.50 HTG")
         */
        function formatMoney(amount) {
            return parseFloat(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,') + ' HTG';
        }

        /**
         * Calcule les heures travaillées entre deux horaires
         * @param {string} start - Heure de début (format HH:MM)
         * @param {string} end - Heure de fin (format HH:MM)
         * @returns {number} Nombre d'heures travaillées
         */
        function calculateHours(start, end) {
            const baseDate = "1970-01-01T";
            const startTime = new Date(baseDate + start + "Z");
            const endTime = new Date(baseDate + end + "Z");

            let diff = (endTime - startTime) / (1000 * 60 * 60);
            if (diff < 0) diff += 24;

            return Math.round(diff); // ← Arrondi à l'entier le plus proche
        }

        // ======================================================
        // GESTION DES FORMULAIRES DE PAIE
        // ======================================================

        document.addEventListener('DOMContentLoaded', function() {
            // Initialisation des éléments du formulaire principal
            initPayrollForm(
                'shift_id',
                'hoursDisplay',
                'hoursReal',
                'overtimeSwitch',
                'overtimeRate',
                'overtimeAmountDisplay',
                'overtimeAmountReal',
                'overtimeRateContainer',
                'overtimeAmountContainer'
            );

            // Initialisation du formulaire d'édition
            initEditPayrollForm();
        });

        /**
         * Initialise le formulaire principal de paie
         */
        function initPayrollForm(
            shiftId, hoursDisplayId, hoursRealId,
            overtimeSwitchId, overtimeRateId,
            overtimeAmountDisplayId, overtimeAmountRealId,
            overtimeRateContainerId, overtimeAmountContainerId
        ) {
            const shiftSelect = document.querySelector(`select[name="${shiftId}"]`);
            const hoursDisplay = document.getElementById(hoursDisplayId);
            const hoursReal = document.getElementById(hoursRealId);
            const overtimeSwitch = document.getElementById(overtimeSwitchId);
            const overtimeRateInput = document.getElementById(overtimeRateId);
            const overtimeAmountDisplay = document.getElementById(overtimeAmountDisplayId);
            const overtimeAmountReal = document.getElementById(overtimeAmountRealId);
            const overtimeRateContainer = document.getElementById(overtimeRateContainerId);
            const overtimeAmountContainer = document.getElementById(overtimeAmountContainerId);

            // Met à jour les heures travaillées
            function updateHoursWorked() {
                if (!shiftSelect) return;

                const selectedOption = shiftSelect.options[shiftSelect.selectedIndex];
                const start = selectedOption.getAttribute('data-start');
                const end = selectedOption.getAttribute('data-end');

                if (!start || !end) return;

                const totalHours = calculateHours(start, end);
                hoursDisplay.value = `${totalHours} h`;
                hoursReal.value = totalHours;

                // Active les champs overtime si nécessaire
                if (overtimeSwitch.checked) {
                    overtimeRateInput.disabled = false;
                    overtimeAmountDisplay.disabled = false;
                }
            }

            // Gestion du basculement overtime
            function toggleOvertime() {
                const isChecked = overtimeSwitch.checked;

                overtimeRateContainer.style.display = isChecked ? 'block' : 'none';
                overtimeAmountContainer.style.display = isChecked ? 'block' : 'none';

                if (isChecked) {
                    overtimeRateInput.value = '';
                    overtimeAmountDisplay.value = '';
                    overtimeAmountReal.value = '';
                    overtimeRateInput.disabled = false;
                    overtimeAmountDisplay.disabled = false;
                } else {
                    overtimeRateInput.disabled = true;
                    overtimeAmountDisplay.disabled = true;
                }
            }

            // Formatage du montant overtime
            function formatOvertimeAmount() {
                const rawValue = this.value.replace(/[^\d.,]/g, '').replace(',', '.');
                const amount = parseFloat(rawValue) || 0;
                overtimeAmountReal.value = amount;
            }

            // Écouteurs d'événements
            if (shiftSelect) shiftSelect.addEventListener('change', updateHoursWorked);
            if (overtimeSwitch) overtimeSwitch.addEventListener('change', toggleOvertime);
            if (overtimeAmountDisplay) {
                overtimeAmountDisplay.addEventListener('input', formatOvertimeAmount);
            }

            // Initialisation
            if (shiftSelect) updateHoursWorked();
        }

        /**
         * Initialise le formulaire d'édition de paie
         */
        function initEditPayrollForm() {
            const shiftSelect = document.getElementById('editShiftId');
            const hoursDisplay = document.getElementById('editHoursDisplay');
            const hoursReal = document.getElementById('editHoursReal');
            const overtimeSwitch = document.getElementById('editOvertimeSwitch');
            const overtimeRateInput = document.getElementById('editOvertimeRate');
            const overtimeAmountDisplay = document.getElementById('editOvertimeAmountDisplay');
            const overtimeAmountReal = document.getElementById('editOvertimeAmountReal');
            const overtimeRateContainer = document.getElementById('editOvertimeRateContainer');
            const overtimeAmountContainer = document.getElementById('editOvertimeAmountContainer');

            // Met à jour les heures travaillées (édition)
            function updateHoursWorked() {
                const selectedOption = shiftSelect.options[shiftSelect.selectedIndex];
                const start = selectedOption.getAttribute('data-start');
                const end = selectedOption.getAttribute('data-end');

                if (!start || !end) return;

                const totalHours = calculateHours(start, end);
                hoursDisplay.value = `${totalHours} h`;
                hoursReal.value = totalHours;

                if (overtimeSwitch.checked && overtimeRateInput.value) {
                    updateOvertimeAmount();
                }
            }

            // Calcule le montant overtime
            function updateOvertimeAmount() {
                const rate = parseFloat(overtimeRateInput.value) || 0;
                const hours = parseFloat(hoursReal.value) || 0;
                const overtimeAmount = (rate * hours).toFixed(2);

                overtimeAmountDisplay.value = `${overtimeAmount} HTG`;
                overtimeAmountReal.value = overtimeAmount;
            }

            // Gestion du basculement overtime (édition)
            function toggleOvertime() {
                const show = this.checked;
                overtimeRateContainer.style.display = show ? 'block' : 'none';
                overtimeAmountContainer.style.display = show ? 'block' : 'none';
                overtimeRateInput.disabled = !show;
                overtimeAmountDisplay.disabled = !show;

                if (!show) {
                    overtimeRateInput.value = '';
                    overtimeAmountDisplay.value = '';
                    overtimeAmountReal.value = '';
                } else {
                    updateOvertimeAmount();
                }
            }

            // Formatage du montant overtime (édition)
            function formatOvertimeAmount() {
                const rawValue = this.value.replace(/[^\d.,]/g, '').replace(',', '.');
                const amount = parseFloat(rawValue) || 0;
                overtimeAmountReal.value = amount;
            }

            // Écouteurs d'événements
            if (shiftSelect) shiftSelect.addEventListener('change', updateHoursWorked);
            if (overtimeSwitch) overtimeSwitch.addEventListener('change', toggleOvertime);
            if (overtimeRateInput) {
                overtimeRateInput.addEventListener('input', updateOvertimeAmount);
            }
            if (overtimeAmountDisplay) {
                overtimeAmountDisplay.addEventListener('input', formatOvertimeAmount);
            }

            // Initialisation
            if (shiftSelect) updateHoursWorked();
        }

        // ======================================================
        // GESTION AJAX - FORMULAIRES
        // ======================================================

        $(document).ready(function() {
            // Soumission du formulaire d'ajout
            $('#addPayrollForm').on('submit', function(e) {
                e.preventDefault();
                submitPayrollForm(this, "add");
            });

            // Soumission du formulaire d'édition
            $('#editPayrollForm').on('submit', function(e) {
                e.preventDefault();
                submitPayrollForm(this, "edit");
            });

            /**
             * Soumet un formulaire de paie via AJAX
             * @param {HTMLElement} form - Élément du formulaire
             * @param {string} type - Type de formulaire ("add" ou "edit")
             */
            function submitPayrollForm(form, type) {
                const $form = $(form);
                const isEdit = type === "edit";

                $.ajax({
                    url: $form.attr('action'),
                    method: 'POST',
                    data: $form.serialize(),
                    success: function(response) {
                        toastr.success(response.success);
                        $(`#${isEdit ? 'payrollEditModal' : 'payrollAddModal'}`).modal('hide');
                        setTimeout(() => location.reload(), 1000);
                    },
                    error: function(xhr) {
                        let message = 'Une erreur est survenue';

                        if (xhr.responseJSON?.error) {
                            message = xhr.responseJSON.error;
                        } else if (xhr.responseJSON?.errors) {
                            message = Object.values(xhr.responseJSON.errors)
                                .map(e => e[0])
                                .join('<br>');
                        }

                        toastr.error(message);
                    }
                });
            }
        });

        // ======================================================
        // VISUALISATION DES FICHES DE PAIE
        // ======================================================

        document.querySelectorAll('.btn-view-payroll').forEach(button => {
            button.addEventListener('click', function() {
                const payroll = extractPayrollData(this);
                displayPayrollDetails(payroll);
                setupPrintFunctionality(payroll);
            });
        });

        /**
         * Formate un montant en HTG (ou autre devise)
         * @param {number} amount
         * @returns {string}
         */
        function formatMoney(amount) {
            return new Intl.NumberFormat('fr-HT', {
                style: 'currency',
                currency: 'HTG'
            }).format(amount);
        }

        /**
         * Extrait les données de paie du bouton
         * @param {HTMLElement} element
         * @returns {Object}
         */
        function extractPayrollData(element) {
            return {
                id: element.getAttribute('data-id'),
                code: element.getAttribute('data-code'),
                employee: element.getAttribute('data-employee'),
                jobTitle: element.getAttribute('data-job-title'),
                email: element.getAttribute('data-email'),
                shift: element.getAttribute('data-shift'),
                month: element.getAttribute('data-month'),
                year: element.getAttribute('data-year'),
                gross: parseFloat(element.getAttribute('data-gross')),
                bonus: parseFloat(element.getAttribute('data-bonus') || 0),
                date: element.getAttribute('data-date'),
                hours: parseFloat(element.getAttribute('data-hours')),
                overtime: element.getAttribute('data-overtime'),
                overtimeRate: parseFloat(element.getAttribute('data-overtime-rate') || 0),
                overtimeAmount: parseFloat(element.getAttribute('data-overtime-amount') || 0),
                status: element.getAttribute('data-status'),
                companyName: element.getAttribute('data-company-name'),
                companyEmail: element.getAttribute('data-company-email'),
                companyPhone: element.getAttribute('data-company-phone'),
                companyAddress: element.getAttribute('data-company-address'),
                companyLogo: element.getAttribute('data-company-logo'),
                shiftHours: parseFloat(element.getAttribute('data-shift-hours') || 0),
                loanDeduction: parseFloat(element.getAttribute('data-loan-deduction') || 0),
            };
        }

        /**
         * Affiche les détails de la paie dans le modal
         * @param {Object} payroll
         */
        // function displayPayrollDetails(payroll) {
        //     // Heures supplémentaires
        //     const overtimeSection = document.getElementById('overtime-section');
        //     const overtimeHours = payroll.overtime === "Oui" ?
        //         Math.max(payroll.hours - payroll.shiftHours, 0) :
        //         0;

        //     // Total heures travaillées
        //     const totalHoursWorked = payroll.hours + overtimeHours;
        //     document.getElementById('total-hours').textContent = `${totalHoursWorked} heures`;

        //     // Affichage des heures supplémentaires
        //     if (payroll.overtime === "Oui" && overtimeHours > 0) {
        //         overtimeSection.style.display = 'block';
        //         document.getElementById('overtime-hours-display').textContent = `${overtimeHours} heures`;
        //         document.getElementById('overtime-rate-display').textContent = `${formatMoney(payroll.overtimeRate)}/heure`;
        //         const overtimeAmount = payroll.overtimeAmount || (overtimeHours * payroll.overtimeRate);
        //         document.getElementById('overtime-amount').textContent = formatMoney(overtimeAmount);
        //     } else {
        //         overtimeSection.style.display = 'none';
        //     }

        //     // Salaire et bonus
        //     document.getElementById('gross-salary').textContent = formatMoney(payroll.gross);
        //     document.getElementById('bonus-amount').textContent = formatMoney(payroll.bonus);

        //     // Total gains
        //     const totalEarnings = payroll.gross + payroll.bonus + (payroll.overtimeAmount || (overtimeHours * payroll
        //         .overtimeRate));
        //     document.getElementById('total-earnings').textContent = formatMoney(totalEarnings);
        //     document.getElementById('net-salary').textContent = formatMoney(totalEarnings);

        //     // Informations de l’employé
        //     document.getElementById('employee-name').textContent = payroll.employee;
        //     document.getElementById('employee-id').textContent = payroll.code;
        //     document.getElementById('summary-period').textContent = `${payroll.month}/${payroll.year}`;
        //     document.getElementById('payment-date').textContent = new Date(payroll.date).toLocaleDateString();
        //     document.getElementById('payroll-status').textContent = payroll.status;

        //     // Informations de l’entreprise
        //     document.getElementById('company-name').textContent = payroll.companyName;
        //     document.getElementById('company-address').textContent = payroll.companyAddress;
        //     document.getElementById('company-email').textContent = payroll.companyEmail;
        //     document.getElementById('company-phone').textContent = payroll.companyPhone;

        //     const logo = document.getElementById('company-logo');
        //     if (payroll.companyLogo) {
        //         logo.src = payroll.companyLogo;
        //         logo.style.display = 'block';
        //     } else {
        //         logo.style.display = 'none';
        //     }
        // }
        function displayPayrollDetails(payroll) {
            // Heures supplémentaires
            const overtimeSection = document.getElementById('overtime-section');
            const overtimeHours = payroll.overtime === "Oui" ?
                Math.max(payroll.hours - payroll.shiftHours, 0) :
                0;

            // Total heures travaillées
            const totalHoursWorked = payroll.hours + overtimeHours;
            document.getElementById('total-hours').textContent = `${totalHoursWorked} heures`;

            // Affichage des heures supplémentaires
            if (payroll.overtime === "Oui" && overtimeHours > 0) {
                overtimeSection.style.display = 'block';
                document.getElementById('overtime-hours-display').textContent = `${overtimeHours} heures`;
                document.getElementById('overtime-rate-display').textContent = `${formatMoney(payroll.overtimeRate)}/heure`;
                const overtimeAmount = payroll.overtimeAmount || (overtimeHours * payroll.overtimeRate);
                document.getElementById('overtime-amount').textContent = formatMoney(overtimeAmount);
            } else {
                overtimeSection.style.display = 'none';
            }

            // Salaire et bonus
            document.getElementById('gross-salary').textContent = formatMoney(payroll.gross);
            document.getElementById('bonus-amount').textContent = formatMoney(payroll.bonus);

            // Récupération de la déduction de prêt (avec valeur par défaut à 0)
            const loanDeduction = parseFloat(payroll.loanDeduction) || 0;

            // Affichage de la déduction de prêt
            document.getElementById('loan-deduction').textContent = formatMoney(loanDeduction);

            // Total gains (salaire brut + bonus + heures supplémentaires)
            const totalEarnings = payroll.gross + payroll.bonus + (payroll.overtimeAmount || (overtimeHours * payroll
                .overtimeRate));

            // Salaire net (total gains - déduction de prêt)
            const netSalary = totalEarnings - loanDeduction;

            // Affichage des totaux
            document.getElementById('total-earnings').textContent = formatMoney(totalEarnings);
            document.getElementById('net-salary').textContent = formatMoney(netSalary);

            // Informations de l'employé
            document.getElementById('employee-name').textContent = payroll.employee;
            document.getElementById('employee-id').textContent = payroll.code;
            document.getElementById('summary-period').textContent = `${payroll.month}/${payroll.year}`;
            document.getElementById('payment-date').textContent = new Date(payroll.date).toLocaleDateString();
            document.getElementById('payroll-status').textContent = payroll.status;

            // Informations de l'entreprise
            document.getElementById('company-name').textContent = payroll.companyName;
            document.getElementById('company-address').textContent = payroll.companyAddress;
            document.getElementById('company-email').textContent = payroll.companyEmail;
            document.getElementById('company-phone').textContent = payroll.companyPhone;

            const logo = document.getElementById('company-logo');
            if (payroll.companyLogo) {
                logo.src = payroll.companyLogo;
                logo.style.display = 'block';
            } else {
                logo.style.display = 'none';
            }
        }
        /**
         * Fonction impression PDF
         * @param {Object} payroll
         */
        function setupPrintFunctionality(payroll) {
            document.getElementById('printPdfBtn').onclick = () => {
                // Stocker une référence au modal avant de modifier le DOM
                const modalElement = document.getElementById('payrollViewModal');
                const modalInstance = bootstrap.Modal.getInstance(modalElement);

                let clone = document.getElementById('payrollPrintArea').cloneNode(true);
                let logoRow = clone.querySelector('.row.align-items-center.mb-4');
                if (logoRow) logoRow.remove();

                const printContent = clone.innerHTML;
                const originalContent = document.body.innerHTML;

                // Créer une nouvelle fenêtre pour l'impression
                const printWindow = window.open('', '_blank');
                printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Fiche de paie - ${payroll.code}</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>
                @page { size: A4; margin: 10mm; }
                @media print {
                    body { width: 210mm; height: 297mm; padding: 10mm; font-size: 10pt; margin: 0; }
                    .print-header { border-bottom: 1px solid #333; padding-bottom: 5px; margin-bottom: 10px; }
                    .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 8pt; color: #666; padding-bottom: 5mm; }
                    h3 { font-size: 14pt; }
                    h5 { font-size: 12pt; }
                    .row { margin-bottom: 3px; }
                    .card-header { padding: 0.5rem; }
                    .card-body { padding: 0.75rem; }
                    .text-end { text-align: right !important; }
                }
                .company-logo { max-height: 150px; }
                body { font-family: Arial, sans-serif; }
            </style>
        </head>
        <body>
            <div class="print-header">
                <div class="row align-items-center">
                    <div class="col-3">
                        <img src="${payroll.companyLogo}" alt="Logo" class="company-logo" ${payroll.companyLogo ? '' : 'style="display:none;"'}>
                    </div>
                    <div class="col-9 text-end">
                        <h3>${payroll.companyName}</h3>
                        <p>${payroll.companyAddress}</p>
                        <p>${payroll.companyEmail}</p>
                        <p>${payroll.companyPhone}</p>
                    </div>
                </div>
            </div>
            ${printContent}
            <div class="footer">
                <p>Document généré le ${new Date().toLocaleDateString()} | ${payroll.companyName} © ${new Date().getFullYear()}</p>
            </div>

            <script>
                window.onload = function() {
                    window.print();
                    // Fermer la fenêtre après impression
                    setTimeout(function() {
                        window.close();
                    }, 500);
                };
            <\/script>
        </body>
        </html>
        `);

                printWindow.document.close();

                // Fermer le modal après avoir lancé l'impression
                if (modalInstance) {
                    modalInstance.hide();
                }
            };
        }
        /**
         * Gestion de l'ouverture du modal
         */
        document.querySelectorAll('.btn-view-payroll').forEach(button => {
            button.addEventListener('click', () => {
                const payroll = extractPayrollData(button);
                displayPayrollDetails(payroll);
                setupPrintFunctionality(payroll);
            });
        });

        // ======================================================
        // SUPPRESSION DES FICHES DE PAIE
        // ======================================================

        $(document).ready(function() {
            $('.btn-delete-payroll').click(function(e) {
                e.preventDefault();
                const payrollId = $(this).data('id');

                Swal.fire({
                    title: 'Confirmation de suppression',
                    text: "Êtes-vous sûr de vouloir supprimer définitivement cette fiche de paie?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Oui, supprimer',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('admin.payroll.delete') }}",
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                payrollId: payrollId
                            },
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire('Supprimé!',
                                            'La fiche de paie a été supprimée avec succès.',
                                            'success')
                                        .then(() => location.reload());
                                } else {
                                    Swal.fire('Erreur', response.message ||
                                        'La suppression a échoué', 'error');
                                }
                            },
                            error: function(xhr) {
                                Swal.fire(
                                    'Erreur',
                                    xhr.responseJSON?.message ||
                                    'Une erreur serveur est survenue',
                                    'error'
                                );
                            }
                        });
                    }
                });
            });
        });

        // ======================================================
        // ÉDITION DES FICHES DE PAIE
        // ======================================================

        $(document).ready(function() {
            $('.btn-edit-payroll').on('click', function() {
                const payrollId = $(this).data('id');
                const employeeId = $(this).data('employee_id');
                const shiftId = $(this).data('shift_id');
                const month = $(this).data('month');
                const year = $(this).data('year');
                const gross = $(this).data('gross');
                const bonus = $(this).data('bonus');
                const date = $(this).data('date');
                const hours = $(this).data('hours');
                const overtime = $(this).data('overtime');
                const status = $(this).data('status');
                const overtimeRate = $(this).data('overtime_rate');
                const overtimeAmount = $(this).data('overtime_amount');
                const loanDeduction = $(this).data('loan_deduction') || 0;

                // Remplissage du formulaire
                $('#editPayrollId').val(payrollId);
                $('#editEmployeeId').val(employeeId);
                $('#editShiftId').val(shiftId);
                $('#editMonth').val(month);
                $('#editYear').val(year);
                $('#editGrossSalary').val(gross);
                $('#editBonus').val(bonus || '');
                $('#editPaymentDate').val(date);
                $('#editHoursDisplay').val(hours + ' h');
                $('#editHoursReal').val(hours);
                $('#editStatus').val(status);
                $('#editLoanDeduction').val(loanDeduction);

                // Gestion des heures supplémentaires
                if (overtime) {
                    $('#editOvertimeSwitch').prop('checked', true);
                    $('#editOvertimeRateContainer').show();
                    $('#editOvertimeAmountContainer').show();
                    $('#editOvertimeRate').val(overtimeRate ?? '');
                    $('#editOvertimeAmountDisplay').val(overtimeAmount ?? '');
                    $('#editOvertimeAmountReal').val(overtimeAmount ?? '');
                    $('#editOvertimeRate').prop('disabled', false);
                    $('#editOvertimeAmountDisplay').prop('disabled', false);
                } else {
                    $('#editOvertimeSwitch').prop('checked', false);
                    $('#editOvertimeRateContainer').hide();
                    $('#editOvertimeAmountContainer').hide();
                    $('#editOvertimeRate').val('');
                    $('#editOvertimeAmountDisplay').val('');
                    $('#editOvertimeAmountReal').val('');
                    $('#editOvertimeRate').prop('disabled', true);
                    $('#editOvertimeAmountDisplay').prop('disabled', true);
                }
            });
        });

        $(document).ready(function() {
            if ($.fn.DataTable.isDataTable('#table')) {
                $('#table').DataTable().destroy();
            }

            $('#table').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json"
                },
                "responsive": true,
                "paging": true, // activer la pagination
                "info": false, // désactiver le texte "affichage de x à y..."
                "searching": false, // désactiver la recherche
                "ordering": false, // désactiver le tri global
                "lengthChange": false, // désactiver la sélection du nombre d’éléments
                "pageLength": 2, // nombre d’éléments par page
                "dom": 'tp', // t = table, p = pagination
                "columnDefs": [{
                        "orderable": false,
                        "targets": [10]
                    } // Actions (dernière colonne)
                ]
            });
        });
    </script>
@endsection
