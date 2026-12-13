<template>
    <div
        :class="$page.props.showingMobileMenu ? 'block' : 'hidden'"
        @click="$page.props.showingMobileMenu = false"
        class="fixed inset-0 z-20 transition-opacity bg-black opacity-50 lg:hidden"
    ></div>

    <div
        :class="
            $page.props.showingMobileMenu
                ? 'translate-x-0 ease-out'
                : '-translate-x-full ease-in'
        "
        class="fixed inset-y-0 left-0 z-30 w-64 overflow-y-auto transition duration-300 transform bg-pink-900 lg:translate-x-0 lg:static lg:inset-0"
    >
        <div class="flex items-center justify-center mt-8">
            <div class="flex items-center">
                <img :src="$page.props.auth.user.app_logo??'itimages/it.png'" alt="" srcset="" style="height: 70px;">

                <span class="mx-2 text-2xl font-semibold text-white"
                    >{{ $page.props.auth.user.app_name??'Innovation Trove' }}</span
                >
            </div>
        </div>

        <nav
            v-if="$page.props.auth.user.roles.includes('Seller')"
            class="mt-10"
            x-data="{ isMultiLevelMenuOpen: false }"
        >
            <nav-link
                :href="route('dashboard')"
                :active="route().current('dashboard')"
            >
                <template #icon>
                    <svg
                        class="w-6 h-6"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"
                        />
                    </svg>
                </template>
                Dashboard
            </nav-link>

            <!-- <nav-link
                :href="route('users.index')"
                :active="route().current('users.index')"
            >
                <template #icon>
                    <svg
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"
                        ></path>
                    </svg>
                </template>
                Users
            </nav-link> -->

            <nav-link :href="route('subscription.index')" :active="route().current('subscription.index')">
                <template #icon>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M12 1v2m0 18v2m11-11h-2M3 12H1m16.24-7.76-1.42 1.42M6.34 17.66l-1.42 1.42M6.34 6.34l-1.42-1.42M17.66 17.66l-1.42-1.42"/>
                        <circle cx="12" cy="12" r="5"/>
                    </svg>
                </template>
                Subscription
            </nav-link>

            <nav-link :href="route('customer.mybill')" :active="route().current('customer.mybill')">
                <template #icon>
                   <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        viewBox="0 0 24 24"
                        aria-hidden="true">
                    <title>My Bills</title>
                    <!-- document shape -->
                    <path d="M4 21V3a1 1 0 011-1h10l5 5v14a1 1 0 01-1 1H5a1 1 0 01-1-1z" />
                    <!-- text lines inside the document -->
                    <path d="M9 8h6" />
                    <path d="M9 12h6" />
                    <path d="M9 16h4" />
                    </svg>

                </template>
                My Bills
            </nav-link>

            <nav-link :href="route('mastergst.settings.index')" :active="route().current('mastergst.settings.index')">
                <template #icon>
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5"
                         fill="none"
                         stroke="currentColor"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         stroke-width="2"
                         viewBox="0 0 24 24"
                         aria-hidden="true">
                        <path d="M12 15a3 3 0 100-6 3 3 0 000 6z" />
                        <path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-2 2 2 2 0 01-2-2v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83 0 2 2 0 010-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 01-2-2 2 2 0 012-2h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 010-2.83 2 2 0 012.83 0l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 012-2 2 2 0 012 2v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 0 2 2 0 010 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 012 2 2 2 0 01-2 2h-.09a1.65 1.65 0 00-1.51 1z" />
                    </svg>
                </template>
                Master GST Setting
            </nav-link>

            <a
                class="flex items-center px-6 py-2 mt-4 text-gray-100 no-underline dropdown-toggle"
                href="#"
                @click="showingTwoLevelMenu = !showingTwoLevelMenu"
            >
                <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        viewBox="0 0 24 24"
                        aria-hidden="true">
                    <title>Firm / Company</title>
                    <!-- building/document shape -->
                    <path d="M3 21V3a1 1 0 011-1h16a1 1 0 011 1v18H3z" />
                    <!-- windows / text lines inside the building -->
                    <path d="M7 7h3" />
                    <path d="M7 11h3" />
                    <path d="M7 15h3" />
                    <path d="M14 7h3" />
                    <path d="M14 11h3" />
                    <path d="M14 15h3" />
                    </svg>

                <span class="mx-3">Firm</span>
            </a>
            <transition
                enter-to-class="transition-all duration-300 ease-in-out"
                enter-from-class="opacity-25 max-h-0"
                leave-from-class="opacity-100 max-h-xl"
                leave-to-class="opacity-0 max-h-0"
            >
                <div v-show="showingTwoLevelMenu">
                    <ul
                        class="p-2 mx-4 mt-2 space-y-2 overflow-hidden text-sm font-medium text-white bg-gray-700 bg-opacity-50 rounded-md shadow-inner"
                        aria-label="submenu"
                    >
                        <li class="px-2 py-1 transition-colors duration-150">
                            <Link
                                class="text-white no-underline first-letter:w-full"
                                :href="route('company.index')"
                                >Create Firm</Link
                            >
                        </li>
                        <li class="px-2 py-1 transition-colors duration-150">
                            <Link
                                class="text-white no-underline first-letter:w-full"
                                :href="route('company.view')"
                                >View Firm</Link
                            >
                        </li>
                    </ul>
                </div>
            </transition>
            <a
                class="flex items-center px-6 py-2 mt-4 text-gray-100 no-underline dropdown-toggle"
                href="#"
                @click="showingCustomerMenu = !showingCustomerMenu"
            >
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5"
                    fill="none"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                    aria-hidden="true">
                <title>Customer</title>
                <!-- Head -->
                <circle cx="12" cy="8" r="4" />
                <!-- Shoulders / body -->
                <path d="M6 20v-2c0-3 12-3 12 0v2H6z" />
                </svg>

                <span class="mx-3">Customers</span>
            </a>
            <transition
                enter-to-class="transition-all duration-300 ease-in-out"
                enter-from-class="opacity-25 max-h-0"
                leave-from-class="opacity-100 max-h-xl"
                leave-to-class="opacity-0 max-h-0"
            >
                <div v-show="showingCustomerMenu">
                    <ul
                        class="p-2 mx-4 mt-2 space-y-2 overflow-hidden text-sm font-medium text-white bg-gray-700 bg-opacity-50 rounded-md shadow-inner"
                        aria-label="submenu"
                    >
                        <li class="px-2 py-1 transition-colors duration-150">
                            <Link
                                class="text-white no-underline first-letter:w-full"
                                :href="route('company.customer')"
                                >Create Customer</Link
                            >
                        </li>
                        <li class="px-2 py-1 transition-colors duration-150">
                            <Link
                                class="text-white no-underline first-letter:w-full"
                                :href="route('company.customer.view')"
                                >View Customer</Link
                            >
                        </li>
                    </ul>
                </div>
            </transition>
            <!-- Parties Menu -->
            <a
                class="flex items-center px-6 py-2 mt-4 text-gray-100 no-underline dropdown-toggle"
                href="#"
                @click="showingPartyMenu = !showingPartyMenu"
            >
                <svg
                    class="w-6 h-6"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"
                    />
                </svg>

                <span class="mx-3">Parties</span>
            </a>
            <transition
                enter-to-class="transition-all duration-300 ease-in-out"
                enter-from-class="opacity-25 max-h-0"
                leave-from-class="opacity-100 max-h-xl"
                leave-to-class="opacity-0 max-h-0"
            >
                <div v-show="showingPartyMenu">
                    <ul
                        class="p-2 mx-4 mt-2 space-y-2 overflow-hidden text-sm font-medium text-white bg-gray-700 bg-opacity-50 rounded-md shadow-inner"
                        aria-label="submenu"
                    >
                        <li class="px-2 py-1 transition-colors duration-150">
                            <Link
                                class="text-white no-underline first-letter:w-full"
                                :href="route('parties.create')"
                                >Create Party</Link
                            >
                        </li>
                        <li class="px-2 py-1 transition-colors duration-150">
                            <Link
                                class="text-white no-underline first-letter:w-full"
                                :href="route('parties.index')"
                                >View Parties</Link
                            >
                        </li>
                    </ul>
                </div>
            </transition>

            <a
                class="flex items-center px-6 py-2 mt-4 text-gray-100 no-underline dropdown-toggle"
                href="#"
                @click="showingProductMenu = !showingProductMenu"
            >
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5"
                    fill="none"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>

                <span class="mx-3">Products</span>
            </a>
            <transition
                enter-to-class="transition-all duration-300 ease-in-out"
                enter-from-class="opacity-25 max-h-0"
                leave-from-class="opacity-100 max-h-xl"
                leave-to-class="opacity-0 max-h-0"
            >
                <div v-show="showingProductMenu">
                    <ul
                        class="p-2 mx-4 mt-2 space-y-2 overflow-hidden text-sm font-medium text-white bg-gray-700 bg-opacity-50 rounded-md shadow-inner"
                        aria-label="submenu"
                    >
                        <li class="px-2 py-1 transition-colors duration-150">
                            <Link
                                class="text-white no-underline first-letter:w-full"
                                :href="route('products.create')"
                                >Add Product</Link
                            >
                        </li>
                        <li class="px-2 py-1 transition-colors duration-150">
                            <Link
                                class="text-white no-underline first-letter:w-full"
                                :href="route('products.index')"
                                >View Products</Link
                            >
                        </li>
                    </ul>
                </div>
            </transition>

            <a
                class="flex items-center px-6 py-2 mt-4 text-gray-100 no-underline dropdown-toggle"
                href="#"
                @click="showingLedgerMenu = !showingLedgerMenu"
            >
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5"
                    fill="none"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    viewBox="0 0 24 24"
                    aria-hidden="true">
                <title>Ledger</title>
                <!-- Book/Ledger icon -->
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                </svg>

                <span class="mx-3">Ledger</span>
            </a>
            <transition
                enter-to-class="transition-all duration-300 ease-in-out"
                enter-from-class="opacity-25 max-h-0"
                leave-from-class="opacity-100 max-h-xl"
                leave-to-class="opacity-0 max-h-0"
            >
                <div v-show="showingLedgerMenu">
                    <ul
                        class="p-2 mx-4 mt-2 space-y-2 overflow-hidden text-sm font-medium text-white bg-gray-700 bg-opacity-50 rounded-md shadow-inner"
                        aria-label="submenu"
                    >
                        <li class="px-2 py-1 transition-colors duration-150">
                            <Link
                                class="text-white no-underline first-letter:w-full"
                                :href="route('ledgers.create')"
                                >Create Ledger</Link
                            >
                        </li>
                        <li class="px-2 py-1 transition-colors duration-150">
                            <Link
                                class="text-white no-underline first-letter:w-full"
                                :href="route('ledgers.index')"
                                >View Ledgers</Link
                            >
                        </li>
                        <li class="px-2 py-1 transition-colors duration-150">
                            <Link
                                class="text-white no-underline first-letter:w-full"
                                :href="route('ledger.report.index')"
                                >Ledger Report</Link
                            >
                        </li>
                    </ul>
                </div>
            </transition>
            <a
                class="flex items-center px-6 py-2 mt-4 text-gray-100 no-underline dropdown-toggle"
                href="#"
                @click="showingInvoices = !showingInvoices"
            >
                <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        viewBox="0 0 24 24"
                        aria-hidden="true">
                    <title>Export Invoice</title>
                    <!-- Document outline -->
                    <path d="M4 4h16v16H4V4z" />
                    <!-- Horizontal lines for text -->
                    <path d="M8 8h8" />
                    <path d="M8 12h8" />
                    <path d="M8 16h5" />
                    </svg>

                <span class="mx-3">Export Invoice</span>
            </a>
            <transition
                enter-to-class="transition-all duration-300 ease-in-out"
                enter-from-class="opacity-25 max-h-0"
                leave-from-class="opacity-100 max-h-xl"
                leave-to-class="opacity-0 max-h-0"
            >
                <div v-show="showingInvoices">
                    <ul
                        class="p-2 mx-4 mt-2 space-y-2 overflow-hidden text-sm font-medium text-white bg-gray-700 bg-opacity-50 rounded-md shadow-inner"
                        aria-label="submenu"
                    >
                        <li class="px-2 py-1 transition-colors duration-150">
                            <Link
                                class="text-white no-underline first-letter:w-full"
                                :href="route('customer.bill')"
                                >Create Invoice</Link
                            >
                        </li>
                        <li class="px-2 py-1 transition-colors duration-150">
                            <Link
                                class="text-white no-underline first-letter:w-full"
                                :href="route('invoice.list')"
                                >View Invoice List </Link
                            >
                        </li>
                    </ul>
                </div>
            </transition>

            <a
                class="flex items-center px-6 py-2 mt-4 text-gray-100 no-underline dropdown-toggle"
                href="#"
                @click="showingProformaInvoices = !showingProformaInvoices"
            >
                <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        viewBox="0 0 24 24"
                        aria-hidden="true">
                    <title>Proforma Invoice</title>
                    <!-- Document outline -->
                    <path d="M4 4h16v16H4V4z" />
                    <!-- Horizontal lines representing text -->
                    <path d="M8 8h8" />
                    <path d="M8 12h8" />
                    <path d="M8 16h5" />
                    <!-- Small check or mark to indicate “Proforma” -->
                    <path d="M15 18l2 2 4-4" />
                    </svg>

                <span class="mx-3">Proforma Invoices</span>
            </a>
            <transition
                enter-to-class="transition-all duration-300 ease-in-out"
                enter-from-class="opacity-25 max-h-0"
                leave-from-class="opacity-100 max-h-xl"
                leave-to-class="opacity-0 max-h-0"
            >
                <div v-show="showingProformaInvoices">
                    <ul
                        class="p-2 mx-4 mt-2 space-y-2 overflow-hidden text-sm font-medium text-white bg-gray-700 bg-opacity-50 rounded-md shadow-inner"
                        aria-label="submenu"
                    >

                        <!-- performa invoices -->
                        <li class="px-2 py-1 transition-colors duration-150">
                            <Link
                                class="text-white no-underline first-letter:w-full"
                                :href="route('performa.customer.bill')"
                                >Create Invoice</Link
                            >
                        </li>
                        <li class="px-2 py-1 transition-colors duration-150">
                            <Link
                                class="text-white no-underline first-letter:w-full"
                                :href="route('performa.invoice.list')"
                                >View Invoice List </Link
                            >
                        </li>
                         <!-- end performa invoices -->
                    </ul>
                </div>
            </transition>

            <a
                class="flex items-center px-6 py-2 mt-4 text-gray-100 no-underline dropdown-toggle"
                href="#"
                @click="showingGSTInvoices = !showingGSTInvoices"
            >
                <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        viewBox="0 0 24 24"
                        aria-hidden="true">
                    <title>GST Invoice</title>
                    <!-- Document outline -->
                    <path d="M4 4h16v16H4V4z" />
                    <!-- Horizontal lines representing text -->
                    <path d="M8 8h8" />
                    <path d="M8 12h8" />
                    <path d="M8 16h5" />
                    <!-- Small check or mark to indicate “Proforma” -->
                    <path d="M15 18l2 2 4-4" />
                    </svg>

                <span class="mx-3">GST Invoices</span>
            </a>
            <transition
                enter-to-class="transition-all duration-300 ease-in-out"
                enter-from-class="opacity-25 max-h-0"
                leave-from-class="opacity-100 max-h-xl"
                leave-to-class="opacity-0 max-h-0"
            >
                <div v-show="showingGSTInvoices">
                    <ul
                        class="p-2 mx-4 mt-2 space-y-2 overflow-hidden text-sm font-medium text-white bg-gray-700 bg-opacity-50 rounded-md shadow-inner"
                        aria-label="submenu"
                    >

                        <!-- performa invoices -->
                        <li class="px-2 py-1 transition-colors duration-150">
                            <Link
                                class="text-white no-underline first-letter:w-full"
                                :href="route('gst.customer.bill')"
                                >Create Invoice</Link
                            >
                        </li>
                        <li class="px-2 py-1 transition-colors duration-150">
                            <Link
                                class="text-white no-underline first-letter:w-full"
                                :href="route('gst.invoice.list')"
                                >View Invoice List </Link
                            >
                        </li>
                    </ul>
                </div>
            </transition>

            <a
                class="flex items-center px-6 py-2 mt-4 text-gray-100 no-underline dropdown-toggle"
                href="#"
                @click="showingQuotations = !showingQuotations"
            >
                <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        viewBox="0 0 24 24"
                        aria-hidden="true">
                    <title>Quotations</title>
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="16" y1="13" x2="8" y2="13"></line>
                    <line x1="16" y1="17" x2="8" y2="17"></line>
                    <polyline points="10 9 9 9 8 9"></polyline>
                </svg>

                <span class="mx-3">Quotations</span>
            </a>
            <transition
                enter-to-class="transition-all duration-300 ease-in-out"
                enter-from-class="opacity-25 max-h-0"
                leave-from-class="opacity-100 max-h-xl"
                leave-to-class="opacity-0 max-h-0"
            >
                <div v-show="showingQuotations">
                    <ul
                        class="p-2 mx-4 mt-2 space-y-2 overflow-hidden text-sm font-medium text-white bg-gray-700 bg-opacity-50 rounded-md shadow-inner"
                        aria-label="submenu"
                    >
                        <li class="px-2 py-1 transition-colors duration-150">
                            <Link
                                class="text-white no-underline first-letter:w-full"
                                :href="route('quotation.create')"
                                >Create Quotation</Link
                            >
                        </li>
                        <li class="px-2 py-1 transition-colors duration-150">
                            <Link
                                class="text-white no-underline first-letter:w-full"
                                :href="route('quotation.list')"
                                >View Quotations</Link
                            >
                        </li>
                    </ul>
                </div>
            </transition>

            <nav-link :href="route('payment-request.index')" :active="route().current('payment-request.index')">
                <template #icon>
                   <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        viewBox="0 0 24 24"
                        aria-hidden="true">
                    <title>Payment Request</title>
                    <!-- Document outline -->
                    <path d="M4 4h16v16H4V4z" />
                    <!-- Currency symbol inside document -->
                    <path d="M12 8v8" />
                    <path d="M10 12h4a2 2 0 010 4h-4" />
                    </svg>

                </template>
                Payment Requests
            </nav-link>

        </nav>
        <nav v-else class="mt-10" x-data="{ isMultiLevelMenuOpen: false }">
            <nav-link
                :href="route('dashboard')"
                :active="route().current('dashboard')"
            >
                <template #icon>
                    <svg
                        class="w-6 h-6"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"
                        />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"
                        />
                    </svg>
                </template>
                Dashboard
            </nav-link>

            <!-- <nav-link
                href="#"
                data-bs-toggle="modal"
                data-bs-target="#exampleModal"
            >
                <template #icon>
                    <svg
                        class="w-5 h-5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"
                        ></path>
                    </svg>
                </template>
                <span class="d-flex"
                    >Users &nbsp;&nbsp;<img
                        src="itimages/icon.png"
                        style="height: 20px"
                        alt="Example Image"
                /></span>
            </nav-link> -->

            <nav-link
                href="#"
                data-bs-toggle="modal"
                data-bs-target="#exampleModal"
            >
                <template #icon>
                    <svg
                        class="w-5 h-5"
                        aria-hidden="true"
                        fill="none"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >
                        <path
                            d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"
                        ></path>
                    </svg>
                </template>
                <span class="d-flex"
                    >Subscription &nbsp;&nbsp;<img
                        src="itimages/icon.png"
                        style="height: 20px"
                        alt="Example Image"
                /></span>
            </nav-link>



            <a
                class="flex items-center px-6 py-2 mt-4 text-gray-100 no-underline"
                href="#"
                @click="showingTwoLevelMenu = !showingTwoLevelMenu"
            >
                <svg
                    class="w-6 h-6"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M17 14v6m-3-3h6M6 10h2a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v2a2 2 0 002 2zm10 0h2a2 2 0 002-2V6a2 2 0 00-2-2h-2a2 2 0 00-2 2v2a2 2 0 002 2zM6 20h2a2 2 0 002-2v-2a2 2 0 00-2-2H6a2 2 0 00-2 2v2a2 2 0 002 2z"
                    ></path>
                </svg>
                <span class="mx-3 d-flex">Companies &nbsp;&nbsp;<img
                        src="itimages/icon.png"
                        style="height: 20px"
                        alt="Example Image"
                /></span>
            </a>
            <transition
                enter-to-class="transition-all duration-300 ease-in-out"
                enter-from-class="opacity-25 max-h-0"
                leave-from-class="opacity-100 max-h-xl"
                leave-to-class="opacity-0 max-h-0"
            >
                <div v-show="showingTwoLevelMenu">
                    <ul
                        class="p-2 mx-4 mt-2 space-y-2 overflow-hidden text-sm font-medium text-white bg-gray-700 bg-opacity-50 rounded-md shadow-inner"
                        aria-label="submenu"
                    >
                        <li class="px-2 py-1 transition-colors duration-150">
                            <Link
                                class="text-white no-underline first-letter:w-full"
                                href="#"
                                data-bs-toggle="modal"
                                data-bs-target="#exampleModal"
                                >Create Company</Link
                            >
                        </li>
                    </ul>
                </div>
            </transition>
            <a
                class="flex items-center px-6 py-2 mt-4 text-gray-100 no-underline"
                href="#"
                @click="showingTwoLevelMenu2 = !showingTwoLevelMenu2"
            >
                <svg
                    class="w-6 h-6"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M17 14v6m-3-3h6M6 10h2a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v2a2 2 0 002 2zm10 0h2a2 2 0 002-2V6a2 2 0 00-2-2h-2a2 2 0 00-2 2v2a2 2 0 002 2zM6 20h2a2 2 0 002-2v-2a2 2 0 00-2-2H6a2 2 0 00-2 2v2a2 2 0 002 2z"
                    ></path>
                </svg>
                <span class="mx-3 d-flex">Companies &nbsp;&nbsp;<img
                        src="itimages/icon.png"
                        style="height: 20px"
                        alt="Example Image"
                /></span>
            </a>
            <transition
                enter-to-class="transition-all duration-300 ease-in-out"
                enter-from-class="opacity-25 max-h-0"
                leave-from-class="opacity-100 max-h-xl"
                leave-to-class="opacity-0 max-h-0"
            >
                <div v-show="showingTwoLevelMenu2">
                    <ul
                        class="p-2 mx-4 mt-2 space-y-2 overflow-hidden text-sm font-medium text-white bg-gray-700 bg-opacity-50 rounded-md shadow-inner"
                        aria-label="submenu"
                    >
                        <li class="px-2 py-1 transition-colors duration-150">
                            <Link
                                class="text-white no-underline first-letter:w-full"
                                href="#"
                                data-bs-toggle="modal"
                                data-bs-target="#exampleModal"
                                >Create Company</Link
                            >
                        </li>
                    </ul>
                </div>
            </transition>
        </nav>
    </div>
    <div
        class="modal fade"
        id="exampleModal"
        tabindex="-1"
        aria-labelledby="exampleModalLabel"
        aria-hidden="true"
    >
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body">
                    You don't have any Subscription Plans yet. Please click on Subscription Plans button to continue !
                </div>
                <div class="modal-footer">
                    <Link
                        href="/subscription"
                        class="btn btn-primary"
                        data-bs-dismiss="modal"
                        as="button"
                        type="button"
                        >Subscription Plans</Link
                    >
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import NavLink from "@/Components/NavLink.vue";
import { Link } from "@inertiajs/vue3";
import { ref } from "vue";

export default {
    components: {
        NavLink,
        Link,
    },

    setup() {
        let showingTwoLevelMenu = ref(false);
        let showingTwoLevelMenu2 = ref(false);
        let showingCustomerMenu = ref(false);
        let showingInvoices = ref(false);
        let showingProformaInvoices = ref(false);
        let showingGSTInvoices = ref(false);
        let showingQuotations = ref(false);
        let showingLedgerMenu = ref(false);
        let showingPartyMenu = ref(false);
        let showingProductMenu = ref(false);

        return {
            showingTwoLevelMenu,
            showingTwoLevelMenu2,
            showingCustomerMenu,
            showingInvoices,
            showingProformaInvoices,
            showingGSTInvoices,
            showingQuotations,
            showingLedgerMenu,
            showingPartyMenu,
            showingProductMenu
        };
    },

};
</script>

<style scoped></style>
