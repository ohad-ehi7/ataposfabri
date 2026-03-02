<aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">
        <li class="nav-item">
            <a class="nav-link " href="{{ route('admin.dashboard') }}">
                <img src="{{ asset('assets/icons/dashboard.png') }}"> &nbsp;&nbsp;
                <span>{{ __('sidebar.Dashboard') }}</span>
            </a>
        </li>
        <!-- End Dashboard Nav -->

        <!-- POS Nav -->
        <li class="nav-item">
            <a style="display: flex; align-items: flex-end;" class="nav-link " href="{{ route('admin.pos.index') }}">
                <img src="{{ asset('assets/icons/pos.png') }}"> &nbsp;&nbsp;
                <span>{{ __('sidebar.POS') }}</span>
            </a>
        </li>

        <!-- End POS Nav-->

        <!-- category Nav -->
        <li class="nav-item">
            <a style="display: flex; align-items: flex-end;" class="nav-link collapsed"
                href="{{ route('admin.category.category') }}">
                <img src="{{ asset('assets/icons/category.png') }}"> &nbsp;&nbsp;
                <span>{{ __('sidebar.Category') }}</span>
            </a>
        </li>
        <!-- End category Nav -->

        <!-- subcategory Nav -->
        <li class="nav-item">
            <a style="display: flex; align-items: flex-end;" class="nav-link collapsed"
                href="{{ route('admin.subcategory.subcategory') }}">
                <img src="{{ asset('assets/icons/subcategory.png') }}"> &nbsp;&nbsp;
                <span>{{ __('sidebar.Subcategory') }}</span>
            </a>
        </li>
        <!-- End subcategory Nav -->

        <!-- products Nav -->
        <li class="nav-item">
            <a style="display: flex; align-items: flex-end;" class="nav-link collapsed" data-bs-target="#product-nav"
                data-bs-toggle="collapse" href="#">
                <img src="{{ asset('assets/icons/product.png') }}"> &nbsp;&nbsp;
                <span>{{ __('sidebar.Products') }}</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="product-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('admin.product.product') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span>{{ __('sidebar.Products') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.service.service') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span>{{ __('sidebar.Services') }}</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.product.addView') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span>{{ __('sidebar.Add New Product') }}</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.product.product_barcode') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span>{{ __('sidebar.All Barcodes') }}</span>
                    </a>
                </li>

            </ul>
        </li>
        <!-- End products Nav -->

        <!-- stock Nav -->
        <li class="nav-item">
            <a style="display: flex; align-items: flex-end;" class="nav-link collapsed" data-bs-target="#stock"
                data-bs-toggle="collapse" href="#">
                <img src="{{ asset('assets/icons/stock.png') }}"> &nbsp;&nbsp;
                <span>{{ __('sidebar.Stock') }}</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="stock" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('admin.stock.stock') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span>{{ __('sidebar.Stock') }}</span></i>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.stock.stockInventory') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span>{{ __('sidebar.Stock inventory') }}</span>
                    </a>
                </li>
            </ul>
        </li>
        <!-- End stock Nav -->

        <!-- Fabrication Nav -->
        <li class="nav-item">
            <a style="display: flex; align-items: flex-end;" class="nav-link collapsed" data-bs-target="#fabrication-nav"
                data-bs-toggle="collapse" href="#">
                <img src="{{ asset('assets/icons/stock.png') }}"> &nbsp;&nbsp;
                <span>{{ __('sidebar.Fabrication') }}</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="fabrication-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('admin.fabrication.units.index') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span>{{ __('sidebar.Units') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.fabrication.ingredients.index') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span>{{ __('sidebar.Ingredients') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.fabrication.recipes.index') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span>{{ __('sidebar.Recipes') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.fabrication.productions.index') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span>{{ __('sidebar.Productions') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.fabrication.stock_movements.index') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span>{{ __('sidebar.StockMovements') }}</span>
                    </a>
                </li>
            </ul>
        </li>
        <!-- End Fabrication Nav -->


        <!-- sales Nav -->

        <li class="nav-item">
            <a style="display: flex; align-items: flex-end;" class="nav-link collapsed" data-bs-target="#sales-nav"
                data-bs-toggle="collapse" href="#">
                <img src="{{ asset('assets/icons/sales.png') }}"> &nbsp;&nbsp;
                <span>{{ __('sidebar.Sales') }}</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="sales-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('admin.sale.sale') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span>{{ __('sidebar.Sales') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.sale.salereturn') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span>{{ __('sidebar.Sale Return') }}</span>
                    </a>
                </li>
            </ul>

            <!-- End sales Nav -->


            <!-- Purchase Nav -->
        <li class="nav-item">
            <a style="display: flex; align-items: flex-end;" class="nav-link collapsed" data-bs-target="#purchase"
                data-bs-toggle="collapse" href="#">
                <img src="{{ asset('assets/icons/purchase.png') }}"> &nbsp;&nbsp;
                <span>{{ __('sidebar.Purchase') }}</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="purchase" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('admin.purchase.purchase') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span>{{ __('sidebar.Purchase') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.purchase.purchasereturn') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span>{{ __('sidebar.Purchase Return') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.expense.expense') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span>{{ __('sidebar.Expenses') }}</span>
                    </a>
                </li>
            </ul>
        </li>


        <!-- End purchase Nav -->

        <!-- End Backup Nav -->

        <!-- supplier Nav -->
        <li class="nav-item">
            <a style="display: flex; align-items: flex-end;" class="nav-link collapsed"
                href="{{ route('admin.supplier.supplier') }}">
                <img src="{{ asset('assets/icons/supplier.png') }}"> &nbsp;&nbsp;
                <span>{{ __('sidebar.Supplier') }}</span>
            </a>
        </li>



        <li class="nav-item">
            <a style="display: flex; align-items: flex-end;" class="nav-link collapsed"
                href="{{ route('admin.customer.customer') }}">
                <img src="{{ asset('assets/icons/customers.png') }}"> &nbsp;&nbsp;
                <span>{{ __('sidebar.Customer') }}</span>
            </a>
        </li>

        <li class="nav-item">
            <a style="display: flex; align-items: flex-end;" class="nav-link collapsed"
                href="{{ route('admin.exchangeCurrency.index') }}">
                <img src="{{ asset('assets/icons/exchange.png') }}"> &nbsp;&nbsp;
                <span>{{ __('sidebar.Exchange Currency') }}</span>
            </a>
        </li>
        <!-- End supplier Nav -->

        <!-- Report Nav -->
        <li class="nav-item">
            <a style="display: flex; align-items: flex-end;" class="nav-link collapsed" data-bs-target="#report-nav"
                data-bs-toggle="collapse" href="#">
                <img src="{{ asset('assets/icons/report.png') }}"> &nbsp;&nbsp;
                <span>{{ __('sidebar.Report') }}</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="report-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('admin.report.report') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span>{{ __('sidebar.Report') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.report.register') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span>{{ __('sidebar.Register') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.report.purchase_sale') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span>{{ __('sidebar.Purchase & Sale') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.report.product_currency') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span>{{ __('sidebar.Product Currency') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.report.supplier_customer') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span>{{ __('sidebar.Supplier & Customer') }}</span>
                    </a>
                </li>
            </ul>
        </li>
        <!-- End reports Nav -->

        <li class="nav-heading text-warning">{{ __('sidebar.Users & Permissions') }}</li>
        <!-- User Nav -->
        <li class="nav-item">
            <a style="display: flex; align-items: flex-end;" class="nav-link collapsed" data-bs-target="#user-nav"
                data-bs-toggle="collapse" href="#">
                <img src="{{ asset('assets/icons/user.png') }}"> &nbsp;&nbsp;
                <span>{{ __('sidebar.User') }}</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="user-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="{{ route('admin.department.department') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span>{{ __('sidebar.Departement') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.user.addView') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span>{{ __('sidebar.Add New User') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.user.admins') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span>{{ __('sidebar.Admins') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.user.employee') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span>{{ __('sidebar.Employees') }}</span>
                    </a>
                </li>
            </ul>
        </li>
        <!-- End User Nav -->

        <!-- payroll Nav -->
        <li class="nav-item">
            <a style="display: flex; align-items: flex-end;" class="nav-link collapsed"
                data-bs-target="#schedule-nav" data-bs-toggle="collapse" href="#">
                <img src="{{ asset('assets/icons/payroll.png') }}"> &nbsp;&nbsp;
                <span>{{ __('sidebar.Payroll') }}</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="schedule-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                <li>

                    <a href="{{ route('admin.schedule.shift') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span style="color: grey">{{ __('sidebar.Shifts') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.schedule.schedule') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span style="color: grey">{{ __('sidebar.Schedules') }}</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.payroll.payroll') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span style="color: grey">{{ __('sidebar.Payrolls') }}</span>
                    </a>
                </li>
            </ul>
        </li>
        <!-- End payroll Nav -->
        <li class="nav-heading text-warning">{{ __('sidebar.System') }}</li>

        <!-- Station Nav -->
        <li class="nav-item">
            <a style="display: flex; align-items: flex-end;" class="nav-link collapsed"
                href="{{ route('admin.station.index') }}">
                <img src="{{ asset('assets/icons/numbers.png') }}"> &nbsp;&nbsp;
                <span>{{ __('sidebar.Station') }}</span>
            </a>
        </li>
        <!-- End Station Nav -->

        <!-- Start Settings Nav -->
        <li class="nav-item">
            <a style="display: flex; align-items: flex-end;" class="nav-link collapsed"
                data-bs-target="#settings-nav" data-bs-toggle="collapse" href="#">
                <img src="{{ asset('assets/icons/settings.png') }}"> &nbsp;&nbsp;
                <span>{{ __('sidebar.Settings') }}</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="settings-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
                <li>

                    <a href="{{ route('admin.currency.index') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span style="color: grey">{{ __('sidebar.Currency & Exchange Rate') }}</span>
                    </a>
                </li>
                <li>
                <li>

                    <a href="{{ route('admin.backup.index') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span style="color: grey">{{ __('sidebar.Backup & Restore') }}</span>
                    </a>
                </li>
                <li>

                    <a href="{{ route('admin.user.profile') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span style="color: grey">{{ __('sidebar.Profile') }}</span>
                    </a>
                </li>
                <li>

                    <a href="{{ route('admin.settings.setting') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span style="color: grey">{{ __('sidebar.Settings') }}</span>
                    </a>
                </li>
                <li>

                    <a href="{{ route('admin.settings.documentation') }}">
                        <img src="{{ asset('assets/icons/bullet_point.png') }}"> &nbsp;&nbsp;
                        <span style="color: grey">{{ __('sidebar.Documentation') }}</span>
                    </a>
                </li>
            </ul>
        </li>
        <!-- End Settings Nav -->

    </ul>
</aside>
